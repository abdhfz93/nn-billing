<template>
  <AppLayout>
    <template #header>
      <h2 class="page-title">Contracts</h2>
    </template>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Contract No.</th>
            <th>Customer</th>
            <th>Type</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="ct in contracts.data" :key="ct.id">
            <td class="mono">{{ ct.contract_no }}</td>
            <td class="bold">{{ ct.customer?.org_name }}</td>
            <td><span class="type-tag">{{ ct.type }}</span></td>
            <td>{{ formatDate(ct.start_date) }}</td>
            <td :class="isExpiringSoon(ct.end_date) && 'warn'">{{ formatDate(ct.end_date) }}</td>
            <td><StatusBadge :status="ct.status" /></td>
            <td><Link :href="`/contracts/${ct.id}`" class="row-link">View →</Link></td>
          </tr>
          <tr v-if="contracts.data.length === 0">
            <td colspan="7" class="empty">No contracts found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { Link } from '@inertiajs/vue3';

defineProps({ contracts: Object });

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
.page-title { font-size: 18px; font-weight: 600; color: #111; margin: 0; }
.table-wrap { background: #fff; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.06); overflow: hidden; }
.table { width: 100%; border-collapse: collapse; }
.table th { padding: 11px 16px; text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 0.04em; color: #6b7280; border-bottom: 1px solid #e5e7eb; background: #fafafa; }
.table td { padding: 12px 16px; font-size: 13.5px; color: #374151; border-bottom: 1px solid #f3f4f6; }
.table tr:last-child td { border-bottom: none; }
.table tr:hover td { background: #fef2f2; }
.mono { font-family: monospace; font-size: 12.5px; }
.bold { font-weight: 500; color: #111; }
.warn { color: #d97706; font-weight: 600; }
.empty { text-align: center; color: #9ca3af; padding: 32px; }
.type-tag { font-size: 11px; padding: 2px 7px; background: #f3f4f6; border-radius: 4px; text-transform: capitalize; }
.row-link { color: #dc3545; font-size: 13px; text-decoration: none; font-weight: 500; }
</style>
