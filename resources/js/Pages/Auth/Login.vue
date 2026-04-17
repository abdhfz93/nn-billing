<template>
  <div class="login-wrap">
    <div class="login-card">
      <div class="login-header">
        <span class="brand-dot" />
        <h1 class="brand-title">Nautilus Billing</h1>
        <p class="brand-sub">Internal MDM System</p>
      </div>

      <form @submit.prevent="submit">
        <div class="field">
          <label class="label">Email</label>
          <input
            v-model="form.email"
            type="email"
            class="input"
            :class="{ error: form.errors.email }"
            autocomplete="email"
            autofocus
          />
          <p v-if="form.errors.email" class="error-msg">{{ form.errors.email }}</p>
        </div>

        <div class="field">
          <label class="label">Password</label>
          <input
            v-model="form.password"
            type="password"
            class="input"
            :class="{ error: form.errors.password }"
            autocomplete="current-password"
          />
        </div>

        <div class="remember-row">
          <label class="check-label">
            <input v-model="form.remember" type="checkbox" class="checkbox" />
            Remember me
          </label>
        </div>

        <button type="submit" class="btn-primary" :disabled="form.processing">
          {{ form.processing ? 'Signing in…' : 'Sign in' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

function submit() {
  form.post('/login');
}
</script>

<style scoped>
.login-wrap {
  min-height: 100vh;
  background: #f3f4f6;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: system-ui, -apple-system, sans-serif;
}

.login-card {
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 4px 24px rgba(0,0,0,.08);
  padding: 40px 36px;
  width: 360px;
}

.login-header {
  text-align: center;
  margin-bottom: 28px;
}

.brand-dot {
  display: inline-block;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: #dc3545;
  margin-bottom: 10px;
}

.brand-title {
  font-size: 20px;
  font-weight: 700;
  color: #111;
  margin: 0 0 4px;
}

.brand-sub {
  font-size: 13px;
  color: #6b7280;
  margin: 0;
}

.field { margin-bottom: 16px; }

.label {
  display: block;
  font-size: 13px;
  font-weight: 500;
  color: #374151;
  margin-bottom: 5px;
}

.input {
  width: 100%;
  padding: 9px 12px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 14px;
  outline: none;
  box-sizing: border-box;
  transition: border-color 0.15s;
}

.input:focus { border-color: #dc3545; }
.input.error { border-color: #dc3545; }

.error-msg {
  font-size: 12px;
  color: #dc3545;
  margin: 4px 0 0;
}

.remember-row {
  margin-bottom: 20px;
}

.check-label {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  color: #374151;
  cursor: pointer;
}

.btn-primary {
  width: 100%;
  padding: 10px;
  background: #dc3545;
  color: #fff;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.15s;
}

.btn-primary:hover { background: #b91c2c; }
.btn-primary:disabled { opacity: 0.65; cursor: not-allowed; }
</style>
