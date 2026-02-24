<template>
  <div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-3xl font-bold text-gray-800">Leads</h2>
      <button v-if="authStore.hasPermission('create-leads')" @click="openModal" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add Lead
      </button>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-lg shadow mb-6 flex gap-4">
      <input v-model="filters.search" @input="handleSearch" type="text" placeholder="Search leads..." class="border rounded px-3 py-2 w-full md:w-1/3">
      <select v-model="filters.status" @change="handleFilter" class="border rounded px-3 py-2">
        <option value="">All Statuses</option>
        <option value="new">New</option>
        <option value="contacted">Contacted</option>
        <option value="qualified">Qualified</option>
        <option value="proposal">Proposal</option>
        <option value="won">Won</option>
        <option value="lost">Lost</option>
      </select>
    </div>

    <!-- Leads Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Campaign</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned To</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="lead in leads" :key="lead.id">
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="text-sm font-medium text-gray-900">{{ lead.name }}</div>
              <div class="text-sm text-gray-500">{{ lead.company }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="text-sm text-gray-900">{{ lead.email }}</div>
              <div class="text-sm text-gray-500">{{ lead.phone }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
              <span v-if="lead.campaign" class="px-2 py-1 bg-gray-100 rounded text-gray-700">{{ lead.campaign.name }}</span>
              <span v-else class="text-gray-400 italic">None</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span :class="statusClass(lead.status)" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                {{ lead.status }}
              </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
              {{ lead.assigned_to?.name || 'Unassigned' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
              <button @click="viewLead(lead)" class="text-blue-600 hover:text-blue-900 mr-4">View</button>
              <button v-if="authStore.hasPermission('edit-leads')" @click="editLead(lead)" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</button>
              <button v-if="authStore.hasPermission('delete-leads')" @click="deleteLead(lead.id)" class="text-red-600 hover:text-red-900">Delete</button>
            </td>
          </tr>
          <tr v-if="leads.length === 0">
            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No leads found.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination Controls -->
    <div v-if="pagination.last_page > 1" class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6 mt-4 rounded-lg shadow">
      <div class="flex flex-1 justify-between sm:hidden">
        <button @click="fetchLeads(pagination.current_page - 1)" :disabled="pagination.current_page === 1" class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50">Previous</button>
        <button @click="fetchLeads(pagination.current_page + 1)" :disabled="pagination.current_page === pagination.last_page" class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50">Next</button>
      </div>
      <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
        <div>
          <p class="text-sm text-gray-700">
            Showing
            <span class="font-medium">{{ (pagination.current_page - 1) * pagination.per_page + 1 }}</span>
            to
            <span class="font-medium">{{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }}</span>
            of
            <span class="font-medium">{{ pagination.total }}</span>
            results
          </p>
        </div>
        <div>
          <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
            <button @click="fetchLeads(pagination.current_page - 1)" :disabled="pagination.current_page === 1" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0 disabled:opacity-50">
              <span class="sr-only">Previous</span>
              <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
              </svg>
            </button>
            <span class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
               Page {{ pagination.current_page }} of {{ pagination.last_page }}
            </span>
            <button @click="fetchLeads(pagination.current_page + 1)" :disabled="pagination.current_page === pagination.last_page" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0 disabled:opacity-50">
              <span class="sr-only">Next</span>
              <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
              </svg>
            </button>
          </nav>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="closeModal"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
          <form @submit.prevent="saveLead">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                {{ isViewing ? 'Lead Details' : (isEditing ? 'Edit Lead' : 'Add New Lead') }}
              </h3>
              <div class="grid grid-cols-1 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Name</label>
                  <input v-model="form.name" type="text" required :disabled="isViewing" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 disabled:bg-gray-100">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Email</label>
                  <input v-model="form.email" type="email" required :disabled="isViewing" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 disabled:bg-gray-100">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Phone</label>
                  <input v-model="form.phone" type="text" :disabled="isViewing" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 disabled:bg-gray-100">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Company</label>
                  <input v-model="form.company" type="text" :disabled="isViewing" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 disabled:bg-gray-100">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Status</label>
                  <select v-model="form.status" :disabled="isViewing" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 disabled:bg-gray-100">
                    <option value="new">New</option>
                    <option value="contacted">Contacted</option>
                    <option value="qualified">Qualified</option>
                    <option value="proposal">Proposal</option>
                    <option value="won">Won</option>
                    <option value="lost">Lost</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Campaign</label>
                  <select v-model="form.campaign_id" :disabled="isViewing" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 disabled:bg-gray-100">
                    <option :value="null">No Campaign</option>
                    <option v-for="campaign in campaigns" :key="campaign.id" :value="campaign.id">
                      {{ campaign.name }}
                    </option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Assigned To</label>
                  <select v-model="form.assigned_to" :disabled="isViewing" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 disabled:bg-gray-100">
                    <option :value="null">Unassigned</option>
                    <option v-for="user in users" :key="user.id" :value="user.id">
                      {{ user.name }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
              <button v-if="!isViewing" type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                Save
              </button>
              <button type="button" @click="closeModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                {{ isViewing ? 'Close' : 'Cancel' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '../services/api'
import { useAuthStore } from '../stores/auth'

const authStore = useAuthStore()

// State
const leads = ref([])
const pagination = ref({
  current_page: 1,
  last_page: 1,
  total: 0,
  per_page: 10
})
const users = ref([])
const campaigns = ref([])
const showModal = ref(false)
const isEditing = ref(false)
const isViewing = ref(false)
const filters = ref({ search: '', status: '' })

// Form
const form = ref({
  id: null,
  name: '',
  email: '',
  phone: '',
  company: '',
  status: 'new',
  assigned_to: null,
  campaign_id: null
})

// Lifecycle
onMounted(async () => {
  await fetchLeads()
  await fetchUsers()
  await fetchCampaigns()
})

// Debounce for search
let searchTimeout = null
function handleSearch() {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchLeads(1)
  }, 500)
}

function handleFilter() {
    fetchLeads(1)
}

// Fetch Leads
async function fetchLeads(page = 1) {
  try {
    const params = {
      page,
      search: filters.value.search,
      status: filters.value.status
    }
    const response = await api.get('/leads', { params })
    if (response.data.success) {
      const data = response.data.data
      leads.value = data.data
      pagination.value = {
        current_page: data.current_page,
        last_page: data.last_page,
        total: data.total,
        per_page: data.per_page
      }
    }
  } catch (error) {
    console.error('Error fetching leads:', error)
  }
}

// Users
async function fetchUsers() {
  try {
    const response = await api.get('/users')
    users.value = response.data.data
  } catch (error) {
    console.error('Error fetching users:', error)
  }
}

async function fetchCampaigns() {
  try {
    const response = await api.get('/campaigns')
    campaigns.value = response.data.data
  } catch (error) {
    console.error('Error fetching campaigns:', error)
  }
}

function openModal() {
  resetForm()
  showModal.value = true
  isEditing.value = false
  isViewing.value = false
}

function closeModal() {
  showModal.value = false
}

function editLead(lead) {
  form.value = { ...lead }
  showModal.value = true
  isEditing.value = true
  isViewing.value = false
}

function viewLead(lead) {
  form.value = { ...lead }
  showModal.value = true
  isEditing.value = false
  isViewing.value = true
}

function resetForm() {
  form.value = {
    id: null,
    name: '',
    email: '',
    phone: '',
    company: '',
    status: 'new',
    assigned_to: null,
    campaign_id: null
  }
}

async function saveLead() {
  try {
    if (isEditing.value) {
      await api.put(`/leads/${form.value.id}`, form.value)
    } else {
      await api.post('/leads', form.value)
    }
    await fetchLeads()
    closeModal()
  } catch (error) {
    console.error('Error saving lead:', error)
    alert('Failed to save lead. Please check your inputs.')
  }
}

async function deleteLead(id) {
  if (!confirm('Are you sure you want to delete this lead?')) return
  
  try {
    await api.delete(`/leads/${id}`)
    await fetchLeads()
  } catch (error) {
    console.error('Error deleting lead:', error)
  }
}

function statusClass(status) {
  const classes = {
    new: 'bg-blue-100 text-blue-800',
    contacted: 'bg-yellow-100 text-yellow-800',
    qualified: 'bg-indigo-100 text-indigo-800',
    proposal: 'bg-purple-100 text-purple-800',
    won: 'bg-green-100 text-green-800',
    lost: 'bg-red-100 text-red-800'
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}
</script>
