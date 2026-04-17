<template>
  <AppLayout>
    <template #header>
      <div>
        <Link :href="`/customers/${contract.customer.id}`" class="back-link">← {{ contract.customer.org_name }}</Link>
        <h2 class="page-title">{{ contract.contract_no }}</h2>
      </div>
      <div class="header-actions">
        <StatusBadge :status="contract.status" large />
        <button v-if="contract.status === 'draft' && canManage" class="btn-accent" @click="activate">Activate Contract</button>
        <Link :href="`/contracts/${contract.id}/subscriptions/create`" v-if="canManage" class="btn-accent">+ Add Subscription</Link>
      </div>
    </template>

    <div class="content-grid">
      <div class="left-col">
        <section class="card">
          <h3>Contract Details</h3>
          <dl class="info-list">
            <dt>Contract No.</dt><dd class="mono">{{ contract.contract_no }}</dd>
            <dt>Type</dt><dd class="capitalize">{{ contract.type }}</dd>
            <dt>Start Date</dt><dd>{{ formatDate(contract.start_date) }}</dd>
            <dt>End Date</dt><dd :class="isExpiringSoon(contract.end_date) && 'warn'">{{ formatDate(contract.end_date) }}</dd>
            <dt>Renewal Date</dt><dd>{{ formatDate(contract.renewal_date) }}</dd>
          </dl>
          <div v-if="contract.notes" class="notes-box">{{ contract.notes }}</div>
        </section>
      </div>

      <div class="right-col">
        <section class="card">
          <h3>Subscriptions</h3>
          <div v-if="contract.subscriptions.length" class="sub-list">
            <div v-for="s in contract.subscriptions" :key="s.id" class="sub-item">
              <div class="sub-header">
                <span class="sub-name">{{ s.price_item?.name }}</span>
                <StatusBadge :status="s.status" small />
              </div>
              <div class="sub-detail">
                <span class="sub-code">{{ s.price_item?.code }}</span>
                <span class="sub-price accent">SGD {{ s.unit_price }} / {{ s.price_item?.unit }} × {{ s.qty }}</span>
              </div>
              <div class="sub-total muted">Monthly total: <strong class="accent">SGD {{ (s.unit_price * s.qty).toFixed(2) }}</strong></div>
            </div>

            <div class="mrr-total">
              <span>Total MRR</span>
              <span class="mrr-val accent">SGD {{ totalMRR }}</span>
            </div>
          </div>
          <p v-else class="empty-state">No subscriptions. <Link v-if="canManage" :href="`/contracts/${contract.id}/subscriptions/create`" class="link">Add one →</Link></p>
        </section>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ contract: Object });
const page = usePage();
const canManage = computed(() => ['admin', 'billing'].includes(page.props.auth.user?.role));

const totalMRR = computed(() =>
  props.contract.subscriptions.reduce((s, sub) => s + sub.unit_price * sub.qty, 0).toFixed(2)
);

function activate() {
  router.post(`/contracts/${props.contract.id}/activate`);
}

function formatDate(d) {
  if (!d) return '—';
  return new Date(d).toLocaleDateString('en-SG', { day: '2-digit', month: 'short', year: 'numeric' });
}

function isExpiringSoon(endDate) {
  if (!endDate) return false;
  const diff = (new Date(endDate) - new Date()) / 86400000;
  return diff >= 0 && diff <= 30;
}
</script>

<style scoped>
.back-link { font-size: 13px; color: #6b7280; text-decoration: none; display: block; margin-bottom: 4px; }
.back-link:hover { color: #dc3545; }
.page-title { font-size: 18px; font-weight: 600; color: #111; margin: 0; }
.header-actions { display: flex; align-items: center; gap: 10px; }

.content-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.left-col, .right-col { display: flex; flex-direction: column; gap: 20px; }

.card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
h3 { font-size: 14px; font-weight: 600; color: #374151; margin: 0 0 16px; }

.info-list { display: grid; grid-template-columns: 130px 1fr; gap: 8px 12px; font-size: 13.5px; margin: 0; }
dt { color: #6b7280; font-weight: 500; }
dd { color: #111; margin: 0; }
.mono { font-family: monospace; }
.capitalize { text-transform: capitalize; }
.warn { color: #d97706; font-weight: 600; }

.notes-box { margin-top: 16px; padding: 12px; background: #fafafa; border-radius: 6px; font-size: 13px; color: #374151; }

.sub-list { display: flex; flex-direction: column; gap: 12px; }
.sub-item { border: 1px solid #f3f4f6; border-radius: 6px; padding: 12px; }
.sub-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
.sub-name { font-size: 13.5px; font-weight: 500; color: #111; }
.sub-detail { display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 4px; }
.sub-code { color: #9ca3af; font-family: monospace; }
.accent { color: #dc3545; font-weight: 600; }
.sub-total { font-size: 12.5px; }
.muted { color: #6b7280; }

.mrr-total { display: flex; justify-content: space-between; align-items: center; padding: 12px 0 4px; border-top: 2px solid #e5e7eb; font-weight: 600; font-size: 14px; }
.mrr-val { font-size: 18px; }

.empty-state { font-size: 13px; color: #9ca3af; margin: 0; }
.link { color: #dc3545; }

.btn-accent { padding: 8px 16px; background: #dc3545; color: #fff; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; }
.btn-accent:hover { background: #b91c2c; }
</style>
