<template>
  <div class="w-full mx-auto">
    <div class="flex justify-between items-center mb-8">
      <h2 class="text-3xl font-extrabold bg-gradient-to-r from-slate-800 to-indigo-600 bg-clip-text text-transparent">Users</h2>
      <button v-if="authStore.hasPermission('manage-users')" @click="openModal" class="bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-5 py-2.5 rounded-lg hover:shadow-[0_0_20px_rgba(79,70,229,0.4)] transition-all font-medium flex items-center gap-2 shadow-lg shadow-indigo-500/20">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
        Add User
      </button>
    </div>

    <AppLoader :loading="loading" text="Syncing users..." />

    <div v-if="!loading" class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-black/5 overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="user in users" :key="user.id">
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="text-sm text-gray-500">{{ user.email }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span v-for="role in user.roles" :key="role.id" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 mr-1">
                {{ role.name }}
              </span>
              <span v-if="!user.roles || user.roles.length === 0" class="text-gray-400 text-sm">No Role</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
              <button v-if="authStore.hasPermission('manage-users')" @click="editUser(user)" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</button>
              <button v-if="authStore.hasPermission('manage-users') && user.id !== authStore.user?.id" @click="deleteUser(user.id)" class="text-red-600 hover:text-red-900">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900 bg-opacity-60 backdrop-blur-sm transition-opacity" aria-hidden="true" @click="closeModal"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
          <form @submit.prevent="saveUser">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                {{ isEditing ? 'Edit User' : 'Create User' }}
              </h3>
              <div class="grid grid-cols-1 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Name</label>
                  <input v-model="form.name" type="text" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Email</label>
                  <input v-model="form.email" type="email" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Password</label>
                  <input v-model="form.password" type="password" :required="!isEditing" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" :placeholder="isEditing ? 'Leave blank to keep current' : ''">
                </div>
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Role</label>
                  <select v-model="form.role" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg pr-10 py-2.5 transition-all bg-white text-sm">
                    <option value="" disabled>Select a role</option>
                    <option v-for="role in availableRoles" :key="role.name" :value="role.name">
                      {{ role.name }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <div class="bg-slate-50 px-6 py-4 sm:flex sm:flex-row-reverse rounded-b-2xl border-t border-gray-100">
              <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-base font-semibold text-white hover:shadow-[0_0_20px_rgba(79,70,229,0.4)] transition-all focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                Save User
              </button>
              <button type="button" @click="closeModal" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-200 px-5 py-2.5 bg-white text-base font-semibold text-gray-700 hover:bg-gray-50 transition-all focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                Cancel
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import api from '../services/api'
import { showAlert, showConfirm } from '../utils/alerts'
import AppLoader from '../components/AppLoader.vue'

const authStore = useAuthStore()
const users = ref([])
const availableRoles = ref([])
const showModal = ref(false)
const isEditing = ref(false)
const loading = ref(false)

const form = ref({
  id: null,
  name: '',
  email: '',
  password: '',
  role: ''
})

onMounted(async () => {
  await fetchUsers()
  await fetchRoles()
})

async function fetchUsers() {
  loading.value = true
  try {
    const response = await api.get('/users')
    users.value = response.data.data
  } catch (error) {
    console.error('Error fetching users:', error)
  } finally {
    loading.value = false
  }
}

async function fetchRoles() {
  try {
    const response = await api.get('/roles')
    availableRoles.value = response.data.data
  } catch (error) {
    console.error('Error fetching roles:', error)
    if (availableRoles.value.length === 0) {
      availableRoles.value = [
        { name: 'Super Admin' },
        { name: 'Admin' },
        { name: 'Sales Manager' },
        { name: 'Sales Rep' }
      ]
    }
  }
}

function openModal() {
  resetForm()
  showModal.value = true
  isEditing.value = false
}

function closeModal() {
  showModal.value = false
}

function editUser(user) {
  form.value = { 
    ...user,
    password: '',
    role: user.roles && user.roles.length > 0 ? user.roles[0].name : ''
  }
  showModal.value = true
  isEditing.value = true
}

function resetForm() {
  form.value = {
    id: null,
    name: '',
    email: '',
    password: '',
    role: ''
  }
}

async function saveUser() {
  try {
    const userData = { ...form.value }
    if (!userData.password) delete userData.password
    
    if (isEditing.value) {
      await api.put(`/users/${form.value.id}`, userData)
    } else {
      await api.post('/users', userData)
    }
    
    await fetchUsers()
    showAlert(`User ${isEditing.value ? 'updated' : 'created'} successfully`)
    closeModal()
  } catch (error) {
    console.error('Error saving user:', error)
    showAlert(error.response?.data?.message || 'Failed to save user', 'error')
  }
}

async function deleteUser(id) {
  const result = await showConfirm(
    'Are you sure?',
    'This user will lose all access. Their lead assignments will remain but they won\'t be able to log in.',
    'Yes, delete user'
  )
  
  if (result.isConfirmed) {
    try {
      await api.delete(`/users/${id}`)
      showAlert('User deleted successfully')
      await fetchUsers()
    } catch (error) {
      console.error('Error deleting user:', error)
      showAlert('Failed to delete user', 'error')
    }
  }
}
</script>
