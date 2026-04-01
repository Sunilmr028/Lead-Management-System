<template>
  <div class="max-w-7xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Dashboard</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm font-medium">Total Leads</h3>
        <p class="text-3xl font-bold text-blue-600">{{ stats.total_leads || 0 }}</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm font-medium">Active Campaigns</h3>
        <p class="text-3xl font-bold text-green-600">{{ stats.total_campaigns || 0 }}</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm font-medium">Total Users</h3>
        <p class="text-3xl font-bold text-purple-600">{{ stats.total_users || 0 }}</p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-semibold mb-4">Recent Leads</h3>
        <div v-if="stats.recent_leads && stats.recent_leads.length > 0" class="space-y-3">
          <div v-for="lead in stats.recent_leads" :key="lead.id" class="border-b pb-3">
            <p class="font-medium">{{ lead.name }}</p>
            <p class="text-sm text-gray-600">{{ lead.email }}</p>
          </div>
        </div>
        <p v-else class="text-gray-500">No leads yet</p>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-semibold mb-4">Campaign Leads</h3>
        <div v-if="stats.campaign_leads && stats.campaign_leads.length > 0" class="space-y-3">
          <div v-for="campaign in stats.campaign_leads" :key="campaign.id" class="flex justify-between items-center border-b pb-3">
            <p class="font-medium text-gray-800">{{ campaign.name }}</p>
            <span class="bg-blue-100 text-blue-800 py-1 px-3 rounded-full text-sm font-semibold">
              {{ campaign.leads_count }} Leads
            </span>
          </div>
        </div>
        <p v-else class="text-gray-500">No assigned campaigns yet</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'

const stats = ref({})

async function loadDashboard() {
  try {
    const response = await api.get('/dashboard')
    if (response.data.success) {
      stats.value = response.data.data
    }
  } catch (error) {
    console.error('Failed to load dashboard:', error)
  }
}

onMounted(() => {
  loadDashboard()
})
</script>
