<template>
  <AppLayout>
    <template #header>
      <div>
        <Link href="/customers" class="back-link">← Customers</Link>
        <h2 class="page-title">{{ customer.org_name }}</h2>
      </div>
      <div class="header-actions">
        <StatusBadge :status="customer.status" large />
      </div>
    </template>

    <!-- Stage progress -->
    <div class="stage-bar">
      <div v-for="(stage, i) in stages" :key="i" :class="['stage-step', stage.done && 'done', stage.current && 'current']">
        <div class="step-num">{{ i + 1 }}</div>
        <div class="step-info">
          <div class="step-name">{{ stage.name }}</div>
          <div class="step-dept">{{ stage.dept }}</div>
        </div>
        <div :class="['step-status', stage.done && 'complete']">{{ stage.done ? 'Complete' : 'Draft' }}</div>
      </div>
    </div>

    <div class="content-grid">
      <!-- Left: Details -->
      <div class="left-col">
        <!-- Stage 1 -->
        <section class="card">
          <div class="card-head">
            <h3>Organisation Details</h3>
            <span class="stage-tag" :class="customer.stage1_status">Stage 1 – {{ customer.stage1_status }}</span>
          </div>
          <dl class="info-list">
            <dt>Customer No.</dt><dd>{{ customer.customer_no ?? '—' }}</dd>
            <dt>Org Name</dt><dd>{{ customer.org_name }}</dd>
            <dt>Billing Entity</dt><dd>{{ customer.billing_entity ?? '—' }}</dd>
            <dt>Industry</dt><dd>{{ customer.industry ?? '—' }}</dd>
            <dt>Currency</dt><dd>{{ customer.currency }}</dd>
          </dl>
          <button
            v-if="customer.stage1_status === 'draft' && canStage1"
            class="btn-accent"
            @click="completeStage1"
          >Mark Stage 1 Complete</button>
        </section>

        <!-- Contacts -->
        <section class="card">
          <h3>Contacts</h3>
          <div v-if="customer.contacts.length" class="contact-list">
            <div v-for="c in customer.contacts" :key="c.id" class="contact-item">
              <div class="contact-type-badge">{{ c.type }}</div>
              <div class="contact-name">{{ c.name }}</div>
              <div class="contact-detail">{{ c.email ?? '' }}{{ c.phone ? ' · ' + c.phone : '' }}</div>
              <div v-if="c.designation" class="contact-detail muted">{{ c.designation }}</div>
            </div>
          </div>
          <p v-else class="empty-state">No contacts added.</p>
        </section>
      </div>

      <!-- Right: Contracts -->
      <div class="right-col">
        <section class="card">
          <div class="card-head">
            <h3>Contracts</h3>
            <Link
              v-if="canCreateContract"
              :href="`/customers/${customer.id}/contracts/create`"
              class="btn-accent-sm"
            >+ Add Contract</Link>
          </div>

          <div v-if="customer.contracts.length" class="contract-list">
            <div v-for="ct in customer.contracts" :key="ct.id" class="contract-item">
              <div class="contract-header">
                <span class="contract-no">{{ ct.contract_no }}</span>
                <StatusBadge :status="ct.status" />
              </div>
              <div class="contract-dates">
                {{ formatDate(ct.start_date) }} → {{ formatDate(ct.end_date) }}
              </div>
              <div class="contract-subs" v-if="ct.subscriptions?.length">
                <div v-for="s in ct.subscriptions" :key="s.id" class="sub-row">
                  <span class="sub-name">{{ s.price_item?.name }}</span>
                  <span class="sub-price accent">SGD {{ s.unit_price }} × {{ s.qty }}</span>
                </div>
              </div>
              <Link :href="`/contracts/${ct.id}`" class="row-link">View contract →</Link>
            </div>
          </div>
          <p v-else class="empty-state">No contracts yet.</p>
        </section>

        <!-- DIDs -->
        <section class="card">
          <h3>DIDs</h3>
          <div v-if="customer.dids.length" class="did-list">
            <div v-for="d in customer.dids" :key="d.id" class="did-item">
              <span class="did-country">{{ d.country }}</span>
              <span class="did-number">{{ d.number }}</span>
              <StatusBadge :status="d.status" small />
            </div>
          </div>
          <p v-else class="empty-state">No DIDs assigned.</p>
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

const props = defineProps({ customer: Object });
const page = usePage();
const role = computed(() => page.props.auth.user?.role);

const canStage1 = computed(() => ['admin', 'billing', 'sales'].includes(role.value));
const canCreateContract = computed(() => ['admin', 'billing'].includes(role.value));

const stages = computed(() => [
  { name: 'Organisation', dept: 'Sales', done: props.customer.stage1_status === 'complete', current: props.customer.stage1_status === 'draft' },
  { name: 'Contract & Billing', dept: 'Billing', done: props.customer.stage2_status === 'complete', current: props.customer.stage2_status === 'draft' && props.customer.stage1_status === 'complete' },
  { name: 'DIDs & Extensions', dept: 'Project', done: props.customer.stage3_status === 'complete', current: props.customer.stage3_status === 'draft' && props.customer.stage2_status === 'complete' },
]);

function completeStage1() {
  router.post(`/customers/${props.customer.id}/stage1/complete`, {
    org_name: props.customer.org_name,
    billing_entity: props.customer.billing_entity,
    industry: props.customer.industry,
  });
}

function formatDate(d) {
  if (!d) return '—';
  return new Date(d).toLocaleDateString('en-SG', { day: '2-digit', month: 'short', year: 'numeric' });
}
</script>

<style scoped>
.back-link { font-size: 13px; color: #6b7280; text-decoration: none; display: block; margin-bottom: 4px; }
.back-link:hover { color: #dc3545; }
.page-title { font-size: 18px; font-weight: 600; color: #111; margin: 0; }
.header-actions { display: flex; align-items: center; gap: 10px; }

/* Stage bar */
.stage-bar {
  display: flex; gap: 0; background: #fff; border-radius: 8px;
  box-shadow: 0 1px 4px rgba(0,0,0,.06); margin-bottom: 24px; overflow: hidden;
}
.stage-step {
  flex: 1; display: flex; align-items: center; gap: 12px; padding: 14px 20px;
  border-right: 1px solid #e5e7eb; position: relative;
}
.stage-step:last-child { border-right: none; }
.stage-step.done { background: #f0fdf4; }
.stage-step.current { background: #fff9f9; }

.step-num {
  width: 28px; height: 28px; border-radius: 50%; background: #e5e7eb;
  color: #6b7280; font-size: 13px; font-weight: 700;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.stage-step.done .step-num { background: #16a34a; color: #fff; }
.stage-step.current .step-num { background: #dc3545; color: #fff; }

.step-name { font-size: 13px; font-weight: 600; color: #111; }
.step-dept { font-size: 11px; color: #9ca3af; }
.step-status { font-size: 11px; margin-left: auto; color: #9ca3af; }
.step-status.complete { color: #16a34a; font-weight: 600; }

/* Content grid */
.content-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.left-col, .right-col { display: flex; flex-direction: column; gap: 20px; }

.card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
.card-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
.card-head h3 { margin: 0; font-size: 14px; font-weight: 600; color: #374151; }
h3 { font-size: 14px; font-weight: 600; color: #374151; margin: 0 0 16px; }

.stage-tag { font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 4px; text-transform: capitalize; }
.stage-tag.complete { background: #f0fdf4; color: #16a34a; }
.stage-tag.draft { background: #fef9ee; color: #d97706; }

.info-list { display: grid; grid-template-columns: 140px 1fr; gap: 8px 12px; font-size: 13.5px; margin: 0 0 16px; }
dt { color: #6b7280; font-weight: 500; }
dd { color: #111; margin: 0; }

.btn-accent {
  padding: 8px 16px; background: #dc3545; color: #fff; border: none; border-radius: 6px;
  font-size: 13px; font-weight: 600; cursor: pointer;
}
.btn-accent:hover { background: #b91c2c; }

.btn-accent-sm {
  padding: 6px 12px; background: #dc3545; color: #fff; border-radius: 6px;
  font-size: 12.5px; font-weight: 600; text-decoration: none;
}

.contact-list { display: flex; flex-direction: column; gap: 12px; }
.contact-item { border: 1px solid #f3f4f6; border-radius: 6px; padding: 12px; }
.contact-type-badge { display: inline-block; font-size: 10px; font-weight: 600; text-transform: uppercase; padding: 2px 6px; border-radius: 3px; background: #f3f4f6; color: #6b7280; margin-bottom: 6px; }
.contact-name { font-size: 13.5px; font-weight: 500; color: #111; }
.contact-detail { font-size: 12.5px; color: #6b7280; }
.muted { color: #9ca3af; }

.contract-list { display: flex; flex-direction: column; gap: 12px; }
.contract-item { border: 1px solid #f3f4f6; border-radius: 6px; padding: 12px; }
.contract-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
.contract-no { font-size: 13px; font-weight: 600; font-family: monospace; }
.contract-dates { font-size: 12.5px; color: #6b7280; margin-bottom: 8px; }

.sub-row { display: flex; justify-content: space-between; font-size: 13px; padding: 4px 0; border-top: 1px solid #f9fafb; }
.sub-name { color: #374151; }
.accent { color: #dc3545; font-weight: 600; }

.row-link { font-size: 12.5px; color: #dc3545; text-decoration: none; display: inline-block; margin-top: 8px; }

.did-list { display: flex; flex-direction: column; gap: 8px; }
.did-item { display: flex; align-items: center; gap: 10px; font-size: 13.5px; padding: 8px 0; border-bottom: 1px solid #f9fafb; }
.did-country { font-size: 11px; font-weight: 700; color: #6b7280; }
.did-number { font-family: monospace; flex: 1; }

.empty-state { font-size: 13px; color: #9ca3af; margin: 0; }
</style>
