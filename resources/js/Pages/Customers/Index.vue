<template>
  <AppLayout>
    <template #header>
      <div class="header-left">
        <h2 class="page-title">Customers</h2>
        <span class="count-badge">{{ customers.total }}</span>
      </div>
      <Link v-if="canCreate" href="/customers/create" class="btn-primary">+ New Customer</Link>
    </template>

    <!-- Filters -->
    <div class="filter-bar">
      <input
        v-model="search"
        type="text"
        placeholder="Search by organisation name…"
        class="search-input"
        @input="onSearch"
      />
      <div class="filter-pills">
        <button
          v-for="s in statuses"
          :key="s.value"
          :class="['pill', filters.status === s.value && 'active']"
          @click="filterStatus(s.value)"
        >{{ s.label }}</button>
      </div>
    </div>

    <!-- Table -->
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Customer No.</th>
            <th>Organisation</th>
            <th>Billing Entity</th>
            <th>Stages</th>
            <th>Status</th>
            <th>Created</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="c in customers.data" :key="c.id">
            <td class="mono">{{ c.customer_no ?? '—' }}</td>
            <td class="bold">{{ c.org_name }}</td>
            <td>{{ c.billing_entity ?? '—' }}</td>
            <td>
              <div class="stage-dots">
                <span :class="['dot', c.stage1_status === 'complete' ? 'done' : 'pending']" title="Stage 1 – Sales" />
                <span :class="['dot', c.stage2_status === 'complete' ? 'done' : 'pending']" title="Stage 2 – Billing" />
                <span :class="['dot', c.stage3_status === 'complete' ? 'done' : 'pending']" title="Stage 3 – Project" />
              </div>
            </td>
            <td><StatusBadge :status="c.status" /></td>
            <td class="muted">{{ formatDate(c.created_at) }}</td>
            <td><Link :href="`/customers/${c.id}`" class="row-link">View →</Link></td>
          </tr>
          <tr v-if="customers.data.length === 0">
            <td colspan="7" class="empty">No customers found.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="pagination" v-if="customers.last_page > 1">
      <Link
        v-for="link in customers.links"
        :key="link.label"
        :href="link.url ?? '#'"
        v-html="link.label"
        :class="['page-btn', link.active && 'active', !link.url && 'disabled']"
      />
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
  customers: Object,
  filters: Object,
});

const page = usePage();
const canCreate = computed(() => ['admin', 'billing', 'sales'].includes(page.props.auth.user?.role));

const search = ref(props.filters?.search ?? '');

const statuses = [
  { value: '', label: 'All' },
  { value: 'draft', label: 'Draft' },
  { value: 'active', label: 'Active' },
  { value: 'inactive', label: 'Inactive' },
  { value: 'churned', label: 'Churned' },
];

let searchTimer;
function onSearch() {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => {
    router.get('/customers', { search: search.value, status: props.filters?.status }, { preserveState: true, replace: true });
  }, 350);
}

function filterStatus(value) {
  router.get('/customers', { search: search.value, status: value || undefined }, { preserveState: true, replace: true });
}

function formatDate(dateStr) {
  if (!dateStr) return '—';
  return new Date(dateStr).toLocaleDateString('en-SG', { day: '2-digit', month: 'short', year: 'numeric' });
}
</script>

<style scoped>
.header-left { display: flex; align-items: center; gap: 10px; }
.page-title { font-size: 18px; font-weight: 600; color: #111; margin: 0; }
.count-badge { background: #f3f4f6; color: #6b7280; font-size: 12px; padding: 2px 8px; border-radius: 10px; }

.btn-primary {
  padding: 9px 18px; background: #dc3545; color: #fff; border-radius: 6px;
  font-size: 13.5px; font-weight: 600; text-decoration: none;
}
.btn-primary:hover { background: #b91c2c; }

.filter-bar { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }

.search-input {
  padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px;
  font-size: 13.5px; outline: none; width: 260px;
}
.search-input:focus { border-color: #dc3545; }

.filter-pills { display: flex; gap: 6px; }

.pill {
  padding: 5px 12px; border: 1px solid #d1d5db; border-radius: 20px;
  background: #fff; color: #374151; font-size: 12.5px; cursor: pointer;
}
.pill.active { background: #dc3545; color: #fff; border-color: #dc3545; }

.table-wrap { background: #fff; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.06); overflow: hidden; }

.table { width: 100%; border-collapse: collapse; }
.table th { padding: 11px 16px; text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 0.04em; color: #6b7280; border-bottom: 1px solid #e5e7eb; background: #fafafa; }
.table td { padding: 12px 16px; font-size: 13.5px; color: #374151; border-bottom: 1px solid #f3f4f6; }
.table tr:last-child td { border-bottom: none; }
.table tr:hover td { background: #fef2f2; }

.mono { font-family: monospace; font-size: 12.5px; }
.bold { font-weight: 500; color: #111; }
.muted { color: #9ca3af; font-size: 12.5px; }
.empty { text-align: center; color: #9ca3af; padding: 32px; }

.stage-dots { display: flex; gap: 4px; }
.dot { width: 10px; height: 10px; border-radius: 50%; }
.dot.done { background: #16a34a; }
.dot.pending { background: #d1d5db; }

.row-link { color: #dc3545; font-size: 13px; text-decoration: none; font-weight: 500; }
.row-link:hover { text-decoration: underline; }

.pagination { display: flex; gap: 4px; margin-top: 16px; justify-content: flex-end; }
.page-btn { padding: 6px 11px; border: 1px solid #d1d5db; border-radius: 4px; background: #fff; color: #374151; font-size: 13px; text-decoration: none; }
.page-btn.active { background: #dc3545; color: #fff; border-color: #dc3545; }
.page-btn.disabled { opacity: 0.4; pointer-events: none; }
</style>
