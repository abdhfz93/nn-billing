<template>
  <span :class="['badge', `badge-${status}`, large && 'large', small && 'small']">
    {{ label }}
  </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  status: String,
  large: Boolean,
  small: Boolean,
});

const label = computed(() => {
  const labels = {
    draft: 'Draft', active: 'Active', inactive: 'Inactive', churned: 'Churned',
    expired: 'Expired', cancelled: 'Cancelled', complete: 'Complete',
    ported: 'Ported', released: 'Released', suspended: 'Suspended',
    new: 'New', renewal: 'Renewal', amendment: 'Amendment',
  };
  return labels[props.status] ?? props.status;
});
</script>

<style scoped>
.badge {
  display: inline-block;
  padding: 3px 9px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  text-transform: capitalize;
}

.badge.large { font-size: 13px; padding: 5px 12px; }
.badge.small { font-size: 11px; padding: 2px 7px; }

.badge-active   { background: #dcfce7; color: #16a34a; }
.badge-draft    { background: #fef9c3; color: #a16207; }
.badge-inactive { background: #f3f4f6; color: #6b7280; }
.badge-churned  { background: #fee2e2; color: #b91c1c; }
.badge-expired  { background: #fee2e2; color: #b91c1c; }
.badge-cancelled{ background: #fee2e2; color: #b91c1c; }
.badge-complete { background: #dcfce7; color: #16a34a; }
.badge-suspended{ background: #fef3c7; color: #d97706; }
.badge-ported   { background: #e0f2fe; color: #0369a1; }
.badge-released { background: #f3f4f6; color: #6b7280; }
</style>
