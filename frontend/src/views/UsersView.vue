<template>
  <div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-3xl font-bold text-gray-800">Users</h2>
      <button v-if="authStore.hasPermission('manage-users')" @click="openModal" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add User
      </button>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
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
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="closeModal"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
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
                  <label class="block text-sm font-medium text-gray-700">Role</label>
                  <select v-model="form.role" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    <option value="" disabled>Select a role</option>
                    <option v-for="role in availableRoles" :key="role.name" :value="role.name">
                      {{ role.name }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
              <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                Save
              </button>
              <button type="button" @click="closeModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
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

const authStore = useAuthStore()
const users = ref([])
const availableRoles = ref([])
const showModal = ref(false)
const isEditing = ref(false)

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
  try {
    const response = await api.get('/users')
    users.value = response.data.data
  } catch (error) {
    console.error('Error fetching users:', error)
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
    closeModal()
  } catch (error) {
    console.error('Error saving user:', error)
    alert('Failed to save user. Please check your inputs.')
  }
}

async function deleteUser(id) {
  if (!confirm('Are you sure you want to delete this user?')) return
  
  try {
    await api.delete(`/users/${id}`)
    await fetchUsers()
  } catch (error) {
    console.error('Error deleting user:', error)
  }
}
</script>
