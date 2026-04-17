<template>
  <AppLayout>
    <template #header>
      <div>
        <Link :href="`/customers/${customer.id}`" class="back-link">← {{ customer.org_name }}</Link>
        <h2 class="page-title">New Contract — Stage 2: Billing</h2>
      </div>
    </template>

    <div class="form-wrap">
      <form @submit.prevent="submit">
        <section class="form-section">
          <h3 class="section-title">Contract Details</h3>
          <div class="field-grid">
            <div class="field">
              <label class="label">Contract Type <span class="req">*</span></label>
              <select v-model="form.type" class="input">
                <option value="new">New</option>
                <option value="renewal">Renewal</option>
                <option value="amendment">Amendment</option>
              </select>
            </div>
            <div class="field">
              <label class="label">Start Date <span class="req">*</span></label>
              <input v-model="form.start_date" type="date" class="input" :class="{ error: form.errors.start_date }" />
              <p v-if="form.errors.start_date" class="error-msg">{{ form.errors.start_date }}</p>
            </div>
            <div class="field">
              <label class="label">End Date <span class="req">*</span></label>
              <input v-model="form.end_date" type="date" class="input" :class="{ error: form.errors.end_date }" />
              <p v-if="form.errors.end_date" class="error-msg">{{ form.errors.end_date }}</p>
            </div>
          </div>
          <div class="field" style="margin-top:16px">
            <label class="label">Notes</label>
            <textarea v-model="form.notes" class="input textarea" rows="3" />
          </div>
        </section>

        <div class="form-actions">
          <Link :href="`/customers/${customer.id}`" class="btn-secondary">Cancel</Link>
          <button type="submit" class="btn-primary" :disabled="form.processing">
            {{ form.processing ? 'Saving…' : 'Create Contract' }}
          </button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ customer: Object });

const form = useForm({ type: 'new', start_date: '', end_date: '', notes: '' });

function submit() {
  form.post(`/customers/${props.customer.id}/contracts`);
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
.input { padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13.5px; outline: none; }
.input:focus { border-color: #dc3545; }
.input.error { border-color: #dc3545; }
.textarea { resize: vertical; font-family: inherit; }
.error-msg { font-size: 12px; color: #dc3545; margin: 4px 0 0; }
.form-actions { display: flex; gap: 10px; justify-content: flex-end; }
.btn-primary { padding: 10px 24px; background: #dc3545; color: #fff; border: none; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; }
.btn-primary:hover { background: #b91c2c; }
.btn-primary:disabled { opacity: 0.65; cursor: not-allowed; }
.btn-secondary { padding: 10px 24px; background: #fff; color: #374151; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; text-decoration: none; }
</style>
