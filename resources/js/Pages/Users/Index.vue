<template>
  <AppLayout>
    <template #header>
      <h2 class="page-title">Users</h2>
      <button class="btn-primary" @click="showModal = true">+ Add User</button>
    </template>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="u in users.data" :key="u.id">
            <td class="bold">
              <div class="user-cell">
                <span class="avatar">{{ u.name.charAt(0) }}</span>
                {{ u.name }}
              </div>
            </td>
            <td class="muted">{{ u.email }}</td>
            <td><span class="role-tag">{{ u.role }}</span></td>
            <td><StatusBadge :status="u.status" small /></td>
            <td>
              <button class="action-btn" @click="deactivate(u)" v-if="u.status === 'active' && u.id !== currentUserId">Deactivate</button>
            </td>
          </tr>
          <tr v-if="users.data.length === 0">
            <td colspan="5" class="empty">No users found.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Add user modal -->
    <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
      <div class="modal">
        <h3 class="modal-title">Add User</h3>
        <form @submit.prevent="addUser">
          <div class="field">
            <label class="label">Name</label>
            <input v-model="form.name" type="text" class="input" />
          </div>
          <div class="field">
            <label class="label">Email</label>
            <input v-model="form.email" type="email" class="input" />
            <p v-if="form.errors.email" class="error-msg">{{ form.errors.email }}</p>
          </div>
          <div class="field">
            <label class="label">Role</label>
            <select v-model="form.role" class="input">
              <option value="admin">Admin</option>
              <option value="billing">Billing</option>
              <option value="sales">Sales</option>
              <option value="project">Project</option>
              <option value="support">Support</option>
            </select>
          </div>
          <div class="field">
            <label class="label">Password</label>
            <input v-model="form.password" type="password" class="input" />
          </div>
          <div class="modal-actions">
            <button type="button" class="btn-secondary" @click="showModal = false">Cancel</button>
            <button type="submit" class="btn-primary" :disabled="form.processing">
              {{ form.processing ? 'Creating…' : 'Create User' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

defineProps({ users: Object });

const page = usePage();
const currentUserId = computed(() => page.props.auth.user?.id);
const showModal = ref(false);

const form = useForm({ name: '', email: '', role: 'support', password: '' });

function addUser() {
  form.post('/users', {
    onSuccess: () => { showModal.value = false; form.reset(); },
  });
}

function deactivate(user) {
  if (confirm(`Deactivate ${user.name}?`)) {
    router.delete(`/users/${user.id}`);
  }
}
</script>

<style scoped>
.page-title { font-size: 18px; font-weight: 600; color: #111; margin: 0; }
.btn-primary { padding: 9px 18px; background: #dc3545; color: #fff; border: none; border-radius: 6px; font-size: 13.5px; font-weight: 600; cursor: pointer; }
.btn-primary:hover { background: #b91c2c; }
.btn-primary:disabled { opacity: 0.65; }
.btn-secondary { padding: 9px 18px; background: #fff; color: #374151; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13.5px; cursor: pointer; }

.table-wrap { background: #fff; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.06); overflow: hidden; }
.table { width: 100%; border-collapse: collapse; }
.table th { padding: 11px 16px; text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 0.04em; color: #6b7280; border-bottom: 1px solid #e5e7eb; background: #fafafa; }
.table td { padding: 12px 16px; font-size: 13.5px; color: #374151; border-bottom: 1px solid #f3f4f6; }
.table tr:last-child td { border-bottom: none; }
.bold { font-weight: 500; color: #111; }
.muted { color: #6b7280; }
.empty { text-align: center; color: #9ca3af; padding: 32px; }

.user-cell { display: flex; align-items: center; gap: 10px; }
.avatar { width: 28px; height: 28px; border-radius: 50%; background: #dc3545; color: #fff; font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

.role-tag { display: inline-block; font-size: 11px; padding: 2px 8px; border-radius: 4px; background: #f3f4f6; color: #374151; font-weight: 600; text-transform: capitalize; }
.action-btn { background: none; border: 1px solid #d1d5db; padding: 4px 10px; border-radius: 4px; font-size: 12px; color: #6b7280; cursor: pointer; }
.action-btn:hover { border-color: #dc3545; color: #dc3545; }

/* Modal */
.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); display: flex; align-items: center; justify-content: center; z-index: 100; }
.modal { background: #fff; border-radius: 10px; padding: 28px; width: 420px; }
.modal-title { font-size: 16px; font-weight: 600; color: #111; margin: 0 0 20px; }
.field { margin-bottom: 14px; }
.label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 5px; }
.input { width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13.5px; outline: none; box-sizing: border-box; }
.input:focus { border-color: #dc3545; }
.error-msg { font-size: 12px; color: #dc3545; margin: 4px 0 0; }
.modal-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
</style>
