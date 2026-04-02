<template>
  <div class="w-full mx-auto">
    <div class="flex justify-between items-center mb-8">
      <h2 class="text-3xl font-extrabold bg-gradient-to-r from-slate-800 to-indigo-600 bg-clip-text text-transparent">Campaigns</h2>
      <button v-if="authStore.hasPermission('create-campaigns')" @click="openModal" class="bg-gradient-to-r from-indigo-600 to-violet-600 text-white px-5 py-2.5 rounded-lg hover:shadow-[0_0_20px_rgba(79,70,229,0.4)] transition-all font-medium flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
        Add Campaign
      </button>
    </div>

    <AppLoader :loading="loading" text="Loading campaigns..." />

    <div v-if="!loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="campaign in campaigns" :key="campaign.id" class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-black/5 overflow-hidden">
        <div class="p-6">
          <div class="flex justify-between items-start">
            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ campaign.name }}</h3>
            <!-- Toggle Switch -->
            <button
              v-if="authStore.hasPermission('edit-campaigns')"
              @click="toggleCampaignStatus(campaign)"
              class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
              :class="campaign.status === 'active' ? 'bg-emerald-500' : 'bg-gray-300'"
              :title="campaign.status === 'active' ? 'Click to pause' : 'Click to activate'"
            >
              <span
                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                :class="campaign.status === 'active' ? 'translate-x-5' : 'translate-x-0'"
              ></span>
            </button>
            <span v-else :class="statusClass(campaign.status)" class="px-2 py-1 text-xs font-semibold rounded-full">
              {{ campaign.status }}
            </span>
          </div>
          <div class="flex items-center gap-2 mb-3">
            <span :class="statusClass(campaign.status)" class="px-2 py-0.5 text-[11px] font-semibold rounded-full uppercase tracking-wide">{{ campaign.status }}</span>
          </div>
          <p class="text-gray-600 mb-4 text-sm">{{ campaign.description }}</p>
          <div class="text-sm text-gray-500 mb-2">
            <span class="font-medium">Start:</span> {{ formatDate(campaign.start_date) }}
          </div>
          <div class="text-sm text-gray-500 mb-4">
            <span class="font-medium">End:</span> {{ formatDate(campaign.end_date) }}
          </div>
          
          <div class="mt-4 pt-4 border-t border-gray-100">
            <h4 class="text-sm font-medium text-gray-700 mb-2">Assigned Users</h4>
            <div class="flex -space-x-2 overflow-hidden">
              <div v-for="user in campaign.users" :key="user.id" class="inline-block h-8 w-8 rounded-full ring-2 ring-white bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-xs font-bold text-white" :title="user.name">
                {{ user.name.charAt(0) }}
              </div>
              <div v-if="campaign.users && campaign.users.length === 0" class="text-xs text-gray-400 italic">
                No users assigned
              </div>
            </div>
          </div>
        </div>
        <div class="bg-slate-50 px-6 py-3 flex justify-end space-x-3 border-t border-gray-100">
          <button v-if="authStore.hasPermission('edit-campaigns')" @click="editCampaign(campaign)" class="text-indigo-600 hover:text-indigo-900 text-sm font-semibold">Edit</button>
          <button v-if="authStore.hasPermission('delete-campaigns')" @click="deleteCampaign(campaign.id)" class="text-red-600 hover:text-red-900 text-sm font-semibold">Delete</button>
        </div>
      </div>
    </div>
    
    <div v-if="!loading && campaigns.length === 0" class="text-center text-gray-500 mt-10">
      No campaigns found. Create one to get started!
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900 bg-opacity-60 backdrop-blur-sm transition-opacity" aria-hidden="true" @click="closeModal"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
          <form @submit.prevent="saveCampaign">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                {{ isEditing ? 'Edit Campaign' : 'Create Campaign' }}
              </h3>
              <div class="grid grid-cols-1 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Name</label>
                  <input v-model="form.name" type="text" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Description</label>
                  <textarea v-model="form.description" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Start Date</label>
                    <input v-model="form.start_date" type="date" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700">End Date</label>
                    <input v-model="form.end_date" type="date" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                  </div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Status</label>
                  <select v-model="form.status" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    <option value="active">Active</option>
                    <option value="paused">Paused</option>
                    <option value="completed">Completed</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Assign Users (Hold Ctrl to select multiple)</label>
                  <select v-model="form.users" multiple class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 h-32">
                    <option v-for="user in users" :key="user.id" :value="user.id">
                      {{ user.name }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <div class="bg-slate-50 px-6 py-4 sm:flex sm:flex-row-reverse rounded-b-2xl border-t border-gray-100">
              <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-base font-semibold text-white hover:shadow-[0_0_20px_rgba(79,70,229,0.4)] transition-all focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                Save Changes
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
import api from '../services/api'
import { useAuthStore } from '../stores/auth'
import { showAlert, showConfirm } from '../utils/alerts'
import AppLoader from '../components/AppLoader.vue'

const authStore = useAuthStore()

const campaigns = ref([])
const users = ref([])
const showModal = ref(false)
const isEditing = ref(false)
const loading = ref(false)

const form = ref({
  id: null,
  name: '',
  description: '',
  start_date: '',
  end_date: '',
  status: 'active',
  users: []
})

onMounted(async () => {
  await fetchCampaigns()
  await fetchUsers()
})

async function fetchCampaigns() {
  loading.value = true
  try {
    const response = await api.get('/campaigns')
    campaigns.value = response.data.data
  } catch (error) {
    console.error('Error fetching campaigns:', error)
  } finally {
    loading.value = false
  }
}

async function fetchUsers() {
  try {
    const response = await api.get('/users')
    users.value = response.data.data
  } catch (error) {
    console.error('Error fetching users:', error)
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

function editCampaign(campaign) {
  form.value = { 
    ...campaign,
    start_date: campaign.start_date ? campaign.start_date.split('T')[0] : '',
    end_date: campaign.end_date ? campaign.end_date.split('T')[0] : '',
    users: campaign.users ? campaign.users.map(u => u.id) : []
  }
  showModal.value = true
  isEditing.value = true
}

function resetForm() {
  form.value = {
    id: null,
    name: '',
    description: '',
    start_date: '',
    end_date: '',
    status: 'active',
    users: []
  }
}

async function saveCampaign() {
  try {
    if (isEditing.value) {
      await api.put(`/campaigns/${form.value.id}`, form.value)
    } else {
      await api.post('/campaigns', form.value)
    }
    await fetchCampaigns()
    showAlert(`Campaign ${isEditing.value ? 'updated' : 'created'} successfully`)
    window.dispatchEvent(new CustomEvent('campaigns-updated'))
    closeModal()
  } catch (error) {
    console.error('Error saving campaign:', error)
    showAlert(error.response?.data?.message || 'Failed to save campaign', 'error')
  }
}

async function deleteCampaign(id) {
  const result = await showConfirm(
    'Are you sure?',
    'This will delete the campaign and its assignments. Leads will be preserved but unassociated.',
    'Yes, delete it!'
  )
  
  if (result.isConfirmed) {
    try {
      await api.delete(`/campaigns/${id}`)
      showAlert('Campaign deleted successfully')
      await fetchCampaigns()
      window.dispatchEvent(new CustomEvent('campaigns-updated'))
    } catch (error) {
      console.error('Error deleting campaign:', error)
      showAlert('Failed to delete campaign', 'error')
    }
  }
}

async function toggleCampaignStatus(campaign) {
  const newStatus = campaign.status === 'active' ? 'paused' : 'active'
  try {
    await api.put(`/campaigns/${campaign.id}`, { status: newStatus })
    campaign.status = newStatus
    showAlert(`Campaign ${newStatus === 'active' ? 'activated' : 'paused'}`)
    window.dispatchEvent(new CustomEvent('campaigns-updated'))
  } catch (error) {
    console.error('Error toggling campaign status:', error)
    showAlert('Failed to update status', 'error')
  }
}

function formatDate(dateString) {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString()
}

function statusClass(status) {
  const classes = {
    active: 'bg-green-100 text-green-800',
    paused: 'bg-yellow-100 text-yellow-800',
    completed: 'bg-blue-100 text-blue-800'
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}
</script>
