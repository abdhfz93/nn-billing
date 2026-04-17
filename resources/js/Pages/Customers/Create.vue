<template>
  <AppLayout>
    <template #header>
      <div>
        <Link href="/customers" class="back-link">← Customers</Link>
        <h2 class="page-title">New Customer — Stage 1: Sales</h2>
      </div>
    </template>

    <div class="form-wrap">
      <form @submit.prevent="submit">
        <section class="form-section">
          <h3 class="section-title">Organisation</h3>
          <div class="field-grid">
            <div class="field">
              <label class="label">Organisation Name <span class="req">*</span></label>
              <input v-model="form.org_name" type="text" class="input" :class="{ error: form.errors.org_name }" />
              <p v-if="form.errors.org_name" class="error-msg">{{ form.errors.org_name }}</p>
            </div>
            <div class="field">
              <label class="label">Billing Entity</label>
              <input v-model="form.billing_entity" type="text" class="input" />
            </div>
            <div class="field">
              <label class="label">Industry</label>
              <input v-model="form.industry" type="text" class="input" />
            </div>
            <div class="field">
              <label class="label">Currency</label>
              <select v-model="form.currency" class="input">
                <option value="SGD">SGD</option>
                <option value="USD">USD</option>
                <option value="AUD">AUD</option>
              </select>
            </div>
          </div>
        </section>

        <section class="form-section">
          <div class="contacts-header">
            <h3 class="section-title">Contacts</h3>
            <button type="button" class="btn-ghost" @click="addContact">+ Add Contact</button>
          </div>

          <div v-for="(c, i) in form.contacts" :key="i" class="contact-row">
            <div class="field-grid contact-grid">
              <div class="field">
                <label class="label">Type</label>
                <select v-model="c.type" class="input">
                  <option value="org">Org Contact</option>
                  <option value="billing">Billing Contact</option>
                  <option value="additional">Additional</option>
                </select>
              </div>
              <div class="field">
                <label class="label">Name <span class="req">*</span></label>
                <input v-model="c.name" type="text" class="input" />
              </div>
              <div class="field">
                <label class="label">Email</label>
                <input v-model="c.email" type="email" class="input" />
              </div>
              <div class="field">
                <label class="label">Phone</label>
                <input v-model="c.phone" type="text" class="input" />
              </div>
              <div class="field">
                <label class="label">Designation</label>
                <input v-model="c.designation" type="text" class="input" />
              </div>
            </div>
            <button type="button" class="remove-btn" @click="removeContact(i)">✕ Remove</button>
          </div>
        </section>

        <div class="form-actions">
          <Link href="/customers" class="btn-secondary">Cancel</Link>
          <button type="submit" class="btn-primary" :disabled="form.processing">
            {{ form.processing ? 'Saving…' : 'Save as Draft' }}
          </button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
  org_name: '',
  billing_entity: '',
  industry: '',
  currency: 'SGD',
  contacts: [],
});

function addContact() {
  form.contacts.push({ type: 'org', name: '', email: '', phone: '', designation: '' });
}

function removeContact(i) {
  form.contacts.splice(i, 1);
}

function submit() {
  form.post('/customers');
}
</script>

<style scoped>
.back-link { font-size: 13px; color: #6b7280; text-decoration: none; display: block; margin-bottom: 4px; }
.back-link:hover { color: #dc3545; }
.page-title { font-size: 18px; font-weight: 600; color: #111; margin: 0; }

.form-wrap { max-width: 860px; }

.form-section {
  background: #fff; border-radius: 8px; padding: 24px;
  box-shadow: 0 1px 4px rgba(0,0,0,.06); margin-bottom: 20px;
}

.section-title { font-size: 14px; font-weight: 600; color: #374151; margin: 0 0 16px; }

.field-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
.contact-grid { grid-template-columns: repeat(3, 1fr); }

.field { display: flex; flex-direction: column; }
.label { font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 5px; }
.req { color: #dc3545; }

.input {
  padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px;
  font-size: 13.5px; outline: none;
}
.input:focus { border-color: #dc3545; }
.input.error { border-color: #dc3545; }

.error-msg { font-size: 12px; color: #dc3545; margin: 4px 0 0; }

.contacts-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
.btn-ghost { background: none; border: 1px solid #dc3545; color: #dc3545; padding: 6px 12px; border-radius: 6px; font-size: 13px; cursor: pointer; }

.contact-row { border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin-bottom: 12px; position: relative; }
.remove-btn { background: none; border: none; color: #9ca3af; font-size: 12px; cursor: pointer; margin-top: 8px; }
.remove-btn:hover { color: #dc3545; }

.form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 8px; }

.btn-primary { padding: 10px 24px; background: #dc3545; color: #fff; border: none; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; }
.btn-primary:hover { background: #b91c2c; }
.btn-primary:disabled { opacity: 0.65; cursor: not-allowed; }

.btn-secondary { padding: 10px 24px; background: #fff; color: #374151; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; text-decoration: none; }
</style>
