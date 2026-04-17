<template>
  <AppLayout>
    <template #header>
      <div>
        <Link :href="`/contracts/${contract.id}`" class="back-link">← {{ contract.contract_no }}</Link>
        <h2 class="page-title">Add Subscription</h2>
      </div>
    </template>

    <div class="form-wrap">
      <form @submit.prevent="submit">
        <section class="form-section">
          <h3 class="section-title">Select Product</h3>
          <div class="field">
            <label class="label">Product / Price Item <span class="req">*</span></label>
            <select v-model="form.price_item_id" class="input" @change="onProductChange">
              <option value="">— Select product —</option>
              <option v-for="p in price_items" :key="p.id" :value="p.id">
                {{ p.code }} — {{ p.name }} (SGD {{ p.unit_price }} / {{ p.unit }})
              </option>
            </select>
          </div>

          <div class="field-grid" style="margin-top:16px">
            <div class="field">
              <label class="label">Unit Price (SGD) <span class="req">*</span></label>
              <input v-model="form.unit_price" type="number" step="0.01" min="0" class="input" />
              <p class="hint">Override the catalogue price if needed.</p>
            </div>
            <div class="field">
              <label class="label">Quantity <span class="req">*</span></label>
              <input v-model="form.qty" type="number" min="1" class="input" />
            </div>
          </div>

          <div class="mrr-preview" v-if="form.unit_price && form.qty">
            Monthly total: <strong class="accent">SGD {{ (form.unit_price * form.qty).toFixed(2) }}</strong>
          </div>

          <div class="field" style="margin-top:16px">
            <label class="label">Notes</label>
            <textarea v-model="form.notes" class="input textarea" rows="2" />
          </div>
        </section>

        <div class="form-actions">
          <Link :href="`/contracts/${contract.id}`" class="btn-secondary">Cancel</Link>
          <button type="submit" class="btn-primary" :disabled="form.processing">
            {{ form.processing ? 'Saving…' : 'Add Subscription' }}
          </button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ contract: Object, price_items: Array });

const form = useForm({ price_item_id: '', unit_price: '', qty: 1, notes: '' });

function onProductChange() {
  const item = props.price_items.find(p => p.id == form.price_item_id);
  if (item) form.unit_price = item.unit_price;
}

function submit() {
  form.post(`/contracts/${props.contract.id}/subscriptions`);
}
</script>

<style scoped>
.back-link { font-size: 13px; color: #6b7280; text-decoration: none; display: block; margin-bottom: 4px; }
.back-link:hover { color: #dc3545; }
.page-title { font-size: 18px; font-weight: 600; color: #111; margin: 0; }
.form-wrap { max-width: 640px; }
.form-section { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,.06); margin-bottom: 20px; }
.section-title { font-size: 14px; font-weight: 600; color: #374151; margin: 0 0 16px; }
.field-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
.field { display: flex; flex-direction: column; }
.label { font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 5px; }
.req { color: #dc3545; }
.hint { font-size: 11.5px; color: #9ca3af; margin: 4px 0 0; }
.input { padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13.5px; outline: none; }
.input:focus { border-color: #dc3545; }
.textarea { resize: vertical; font-family: inherit; }
.mrr-preview { margin-top: 12px; padding: 10px 14px; background: #fff9f9; border: 1px solid #fecdd3; border-radius: 6px; font-size: 13.5px; color: #374151; }
.accent { color: #dc3545; }
.form-actions { display: flex; gap: 10px; justify-content: flex-end; }
.btn-primary { padding: 10px 24px; background: #dc3545; color: #fff; border: none; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; }
.btn-primary:hover { background: #b91c2c; }
.btn-primary:disabled { opacity: 0.65; cursor: not-allowed; }
.btn-secondary { padding: 10px 24px; background: #fff; color: #374151; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; text-decoration: none; }
</style>
