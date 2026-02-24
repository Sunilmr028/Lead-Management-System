<template>
  <div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-3xl font-bold text-gray-800">Roles & Permissions</h2>
      <button @click="openModal" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add Role
      </button>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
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
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="closeModal"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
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
import api from '../services/api'

const roles = ref([])
const availablePermissions = ref([])
const showModal = ref(false)
const isEditing = ref(false)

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
  try {
    const response = await api.get('/roles')
    roles.value = response.data.data
  } catch (error) {
    console.error('Error fetching roles:', error)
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
    closeModal()
  } catch (error) {
    console.error('Error saving role:', error)
    alert('Failed to save role. Please check your inputs.')
  }
}

async function deleteRole(id) {
  if (!confirm('Are you sure you want to delete this role?')) return
  
  try {
    await api.delete(`/roles/${id}`)
    await fetchRoles()
  } catch (error) {
    console.error('Error deleting role:', error)
    alert('Failed to delete role. It might be assigned to users.')
  }
}
</script>
