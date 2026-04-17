<template>
  <AppLayout>
    <template #header>
      <h2 class="page-title">Dashboard</h2>
    </template>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-label">Total Customers</div>
        <div class="stat-value">{{ stats.total_customers }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Active Customers</div>
        <div class="stat-value accent">{{ stats.active_customers }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Draft / Incomplete</div>
        <div class="stat-value muted">{{ stats.draft_customers }}</div>
      </div>
      <div class="stat-card warn">
        <div class="stat-label">Expiring in 30 Days</div>
        <div class="stat-value">{{ stats.expiring_30_days }}</div>
      </div>
      <div class="stat-card danger">
        <div class="stat-label">Overdue / Expired</div>
        <div class="stat-value">{{ stats.expired_contracts }}</div>
      </div>
    </div>

    <div class="quick-actions">
      <h3 class="section-title">Quick Actions</h3>
      <div class="action-row">
        <Link href="/customers/create" class="btn-primary">+ New Customer</Link>
        <Link href="/customers" class="btn-secondary">View All Customers</Link>
        <Link href="/contracts" class="btn-secondary">View All Contracts</Link>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
  stats: Object,
});
</script>

<style scoped>
.page-title {
  font-size: 18px;
  font-weight: 600;
  color: #111;
  margin: 0;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 16px;
  margin-bottom: 32px;
}

.stat-card {
  background: #fff;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 1px 4px rgba(0,0,0,.06);
  border-left: 3px solid #e5e7eb;
}

.stat-card.warn { border-left-color: #f59e0b; }
.stat-card.danger { border-left-color: #dc3545; }

.stat-label {
  font-size: 12px;
  color: #6b7280;
  margin-bottom: 8px;
  text-transform: uppercase;
  letter-spacing: 0.04em;
}

.stat-value {
  font-size: 28px;
  font-weight: 700;
  color: #111;
}

.stat-value.accent { color: #dc3545; }
.stat-value.muted  { color: #9ca3af; }

.section-title {
  font-size: 14px;
  font-weight: 600;
  color: #374151;
  margin: 0 0 12px;
}

.action-row {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.btn-primary {
  padding: 9px 18px;
  background: #dc3545;
  color: #fff;
  border-radius: 6px;
  font-size: 13.5px;
  font-weight: 600;
  text-decoration: none;
  transition: background 0.15s;
}

.btn-primary:hover { background: #b91c2c; }

.btn-secondary {
  padding: 9px 18px;
  background: #fff;
  color: #374151;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 13.5px;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.15s;
}

.btn-secondary:hover { border-color: #9ca3af; }
</style>
