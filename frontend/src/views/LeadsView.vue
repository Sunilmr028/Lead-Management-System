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
        <option value="pending">Pending</option>
        <option value="on process">On Process</option>
        <option value="approved">Approved</option>
        <option value="rejected">Rejected</option>
      </select>
      <select v-model="filters.assigned_to" @change="handleFilter" class="border rounded px-3 py-2">
        <option value="">All Agents</option>
        <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }}</option>
      </select>
      <div class="flex items-center gap-2">
        <input v-model="filters.date" @change="handleFilter" type="date" class="border rounded px-3 py-2">
        <button @click="setToday" class="bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded text-sm font-medium transition-colors">Today</button>
      </div>
    </div>

    <!-- Leads Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Campaign</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned To</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="lead in leads" :key="lead.id">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
              #{{ lead.id }}
            </td>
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
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
              {{ formatDate(lead.created_at) }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
              <div class="flex justify-end space-x-1">
                <button @click="viewLead(lead)" class="text-blue-600 hover:text-blue-900 p-0.5" title="View Details" aria-label="View Details">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                  </svg>
                </button>
                <button v-if="authStore.hasPermission('edit-leads')" @click="editLead(lead)" class="text-indigo-600 hover:text-indigo-900 p-0.5" title="Edit Lead" aria-label="Edit Lead">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                  </svg>
                </button>
                <button v-if="authStore.hasPermission('delete-leads')" @click="deleteLead(lead.id)" class="text-red-600 hover:text-red-900 p-0.5" title="Delete Lead" aria-label="Delete Lead">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="leads.length === 0">
            <td colspan="8" class="px-6 py-4 text-center text-gray-500">No leads found.</td>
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
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
          <form @submit.prevent="saveLead">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                {{ isViewing ? 'Lead Details' : (isEditing ? 'Edit Lead' : 'Add New Lead') }}
              </h3>

              <!-- View Details Mode -->
              <div v-if="isViewing" class="space-y-4">
                <div class="grid grid-cols-2 gap-x-6 gap-y-3">
                  <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Name</p>
                    <p class="text-sm text-gray-900 font-semibold">{{ form.name }}</p>
                  </div>
                  <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Email</p>
                    <p class="text-sm text-gray-900">{{ form.email }}</p>
                  </div>
                  <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Phone</p>
                    <p class="text-sm text-gray-900">{{ form.phone || '—' }}</p>
                  </div>
                  <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Status</p>
                    <span :class="statusClass(form.status)" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">{{ form.status }}</span>
                  </div>
                </div>

                <!-- Extra detail fields from custom_fields -->
                <div v-if="form.custom_fields" class="border-t pt-4 mt-2">
                  <h4 class="text-sm font-semibold text-gray-700 mb-3">Mortgage Details</h4>
                  <div class="grid grid-cols-2 gap-x-6 gap-y-3">
                    <div>
                      <p class="text-xs font-medium text-gray-500 uppercase">Address</p>
                      <p class="text-sm text-gray-900">{{ form.custom_fields.address || '—' }}</p>
                    </div>
                    <div>
                      <p class="text-xs font-medium text-gray-500 uppercase">City</p>
                      <p class="text-sm text-gray-900">{{ form.custom_fields.city || '—' }}</p>
                    </div>
                    <div>
                      <p class="text-xs font-medium text-gray-500 uppercase">State</p>
                      <p class="text-sm text-gray-900">{{ form.custom_fields.state || '—' }}</p>
                    </div>
                    <div>
                      <p class="text-xs font-medium text-gray-500 uppercase">Zip Code</p>
                      <p class="text-sm text-gray-900">{{ form.custom_fields.zipcode || '—' }}</p>
                    </div>
                    <div>
                      <p class="text-xs font-medium text-gray-500 uppercase">Mortgage Balance</p>
                      <p class="text-sm text-gray-900 font-semibold">${{ Number(form.custom_fields.mortage_balance || 0).toLocaleString() }}</p>
                    </div>
                    <div>
                      <p class="text-xs font-medium text-gray-500 uppercase">Property Value</p>
                      <p class="text-sm text-gray-900 font-semibold">${{ Number(form.custom_fields.property_value || 0).toLocaleString() }}</p>
                    </div>
                    <div>
                      <p class="text-xs font-medium text-gray-500 uppercase">Loan Amount</p>
                      <p class="text-sm text-gray-900 font-semibold">${{ Number(form.custom_fields.loan_amount || 0).toLocaleString() }}</p>
                    </div>
                    <div>
                      <p class="text-xs font-medium text-gray-500 uppercase">Interest Rate</p>
                      <p class="text-sm text-gray-900">{{ form.custom_fields.interest_rate || '—' }}%</p>
                    </div>
                    <div>
                      <p class="text-xs font-medium text-gray-500 uppercase">Credit Score</p>
                      <p class="text-sm text-gray-900">{{ form.custom_fields.credit || '—' }}</p>
                    </div>
                    <div>
                      <p class="text-xs font-medium text-gray-500 uppercase">U Lead ID</p>
                      <p class="text-sm text-gray-900 break-all">{{ form.custom_fields.u_lead_id || '—' }}</p>
                    </div>
                    <div>
                      <p class="text-xs font-medium text-gray-500 uppercase">Loan Type</p>
                      <p class="text-sm text-gray-900">{{ form.custom_fields.loan_type || '—' }}</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Create / Edit Mode -->
              <div v-else class="grid grid-cols-1 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Name</label>
                  <input v-model="form.name" type="text" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Email</label>
                  <input v-model="form.email" type="email" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Phone</label>
                  <input v-model="form.phone" type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Company</label>
                  <input v-model="form.company" type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Status</label>
                  <select v-model="form.status" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    <option value="pending">Pending</option>
                    <option value="on process">On Process</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Campaign</label>
                  <select v-model="form.campaign_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    <option :value="null">No Campaign</option>
                    <option v-for="campaign in campaigns" :key="campaign.id" :value="campaign.id">
                      {{ campaign.name }}
                    </option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Assigned To</label>
                  <select v-model="form.assigned_to" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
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
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '../services/api'
import { useAuthStore } from '../stores/auth'

const route = useRoute()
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
const filters = ref({ search: '', status: '', assigned_to: '', date: '', campaign_id: route.query.campaign_id || '' })

// Form
const form = ref({
  id: null,
  name: '',
  email: '',
  phone: '',
  company: '',
  status: 'pending',
  assigned_to: null,
  campaign_id: null
})

// Lifecycle
onMounted(async () => {
  await fetchLeads()
  await fetchUsers()
  await fetchCampaigns()
})

// Watch for route changes (campaign filtering from sidebar)
watch(() => route.query.campaign_id, (newCampaignId) => {
  filters.value.campaign_id = newCampaignId || ''
  fetchLeads(1)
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
      status: filters.value.status,
      assigned_to: filters.value.assigned_to,
      date: filters.value.date,
      campaign_id: filters.value.campaign_id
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
  form.value = { 
    ...lead,
    assigned_to: lead.assigned_to ? lead.assigned_to.id : lead.assigned_to,
    campaign_id: lead.campaign ? lead.campaign.id : lead.campaign_id
  }
  showModal.value = true
  isEditing.value = true
  isViewing.value = true // Reset viewing state as well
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
    status: 'pending',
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

function setToday() {
  filters.value.date = new Date().toISOString().split('T')[0]
  handleFilter()
}

function statusClass(status) {
  const classes = {
    pending: 'bg-blue-100 text-blue-800',
    'on process': 'bg-amber-100 text-amber-800',
    approved: 'bg-green-100 text-green-800',
    rejected: 'bg-red-100 text-red-800'
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}

function formatDate(dateString) {
  if (!dateString) return 'N/A'
  const safeDateString = typeof dateString === 'string' ? dateString.replace(' ', 'T') : dateString;
  const date = new Date(safeDateString)
  if (isNaN(date.getTime())) return String(dateString)
  
  try {
    return new Intl.DateTimeFormat('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      hour12: false,
      timeZone: 'America/New_York'
    }).format(date) + ' EST'
  } catch (e) {
    console.error('Date formatting error:', e)
    return String(dateString)
  }
}
</script>
