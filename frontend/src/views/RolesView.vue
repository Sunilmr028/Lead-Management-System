<template>
  <div class="w-full mx-auto">
    <div class="flex justify-between items-center mb-8">
      <h2 class="text-3xl font-extrabold bg-gradient-to-r from-slate-800 to-indigo-600 bg-clip-text text-transparent">Roles & Permissions</h2>
      <button @click="openModal" class="bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-5 py-2.5 rounded-lg hover:shadow-[0_0_20px_rgba(79,70,229,0.4)] transition-all font-medium flex items-center gap-2 shadow-lg shadow-indigo-500/20">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
        Add Role
      </button>
    </div>

    <AppLoader :loading="loading" text="Fetching roles..." />

    <div v-if="!loading" class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-black/5 overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Permissions</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="role in roles" :key="role.id">
            <td class="px-6 py-4 whitespace-nowrap align-top">
              <div class="text-sm font-medium text-gray-900">{{ role.name }}</div>
            </td>
            <td class="px-6 py-4">
              <div class="flex flex-wrap gap-1">
                <span v-for="permission in role.permissions" :key="permission.id" class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                  {{ permission.name }}
                </span>
                <span v-if="role.permissions && role.permissions.length === 0" class="text-gray-400 text-xs">No permissions</span>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium align-top">
              <button @click="editRole(role)" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</button>
              <button @click="deleteRole(role.id)" class="text-red-600 hover:text-red-900">Delete</button>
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
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-gray-100">
          <form @submit.prevent="saveRole">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                {{ isEditing ? 'Edit Role' : 'Create Role' }}
              </h3>
              <div class="grid grid-cols-1 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Role Name</label>
                  <input v-model="form.name" type="text" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Permissions</label>
                  <div class="grid grid-cols-2 md:grid-cols-3 gap-2 max-h-60 overflow-y-auto border p-2 rounded">
                    <div v-for="permission in availablePermissions" :key="permission.id" class="flex items-center">
                      <input type="checkbox" :id="'perm-' + permission.id" :value="permission.name" v-model="form.permissions" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                      <label :for="'perm-' + permission.id" class="ml-2 block text-sm text-gray-900 break-all">
                        {{ permission.name }}
                      </label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="bg-slate-50 px-6 py-4 sm:flex sm:flex-row-reverse rounded-b-2xl border-t border-gray-100">
              <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-base font-semibold text-white hover:shadow-[0_0_20px_rgba(79,70,229,0.4)] transition-all focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                Save Role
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
import api from '../services/api'
import { showAlert, showConfirm } from '../utils/alerts'
import AppLoader from '../components/AppLoader.vue'

const roles = ref([])
const availablePermissions = ref([])
const showModal = ref(false)
const isEditing = ref(false)
const loading = ref(false)

const form = ref({
  id: null,
  name: '',
  permissions: []
})

onMounted(async () => {
  await fetchRoles()
  await fetchPermissions()
})

async function fetchRoles() {
  loading.value = true
  try {
    const response = await api.get('/roles')
    roles.value = response.data.data
  } catch (error) {
    console.error('Error fetching roles:', error)
  } finally {
    loading.value = false
  }
}

async function fetchPermissions() {
  try {
    const response = await api.get('/permissions')
    availablePermissions.value = response.data.data
  } catch (error) {
    console.error('Error fetching permissions:', error)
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

function editRole(role) {
  form.value = { 
    id: role.id,
    name: role.name,
    permissions: role.permissions ? role.permissions.map(p => p.name) : []
  }
  showModal.value = true
  isEditing.value = true
}

function resetForm() {
  form.value = {
    id: null,
    name: '',
    permissions: []
  }
}

async function saveRole() {
  try {
    if (isEditing.value) {
      await api.put(`/roles/${form.value.id}`, form.value)
    } else {
      await api.post('/roles', form.value)
    }
    await fetchRoles()
    showAlert(`Role ${isEditing.value ? 'updated' : 'created'} successfully`)
    closeModal()
  } catch (error) {
    console.error('Error saving role:', error)
    showAlert(error.response?.data?.message || 'Failed to save role', 'error')
  }
}

async function deleteRole(id) {
  const result = await showConfirm(
    'Are you sure?',
    'Deleting a role may affect users assigned to it.',
    'Yes, delete role'
  )
  
  if (result.isConfirmed) {
    try {
      await api.delete(`/roles/${id}`)
      showAlert('Role deleted successfully')
      await fetchRoles()
    } catch (error) {
      console.error('Error deleting role:', error)
      showAlert(error.response?.data?.message || 'Failed to delete role. It might be assigned to users.', 'error')
    }
  }
}
</script>
