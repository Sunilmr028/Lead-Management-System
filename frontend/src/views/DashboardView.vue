<template>
  <div class="w-full mx-auto">
    <h2 class="text-3xl font-extrabold bg-gradient-to-r from-slate-800 to-indigo-600 bg-clip-text text-transparent mb-8">Dashboard</h2>
    
    <AppLoader :loading="loading" text="Analyzing dashboard data..." />

    <!-- Stats Cards -->
    <div v-if="!loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-10">
      <!-- Total Leads -->
      <div class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-black/5 p-6 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wide">Total Leads</h3>
          <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
          </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-800">{{ stats.total_leads || 0 }}</p>
      </div>

      <!-- Active Campaigns -->
      <div class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-black/5 p-6 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wide">Active</h3>
          <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center shadow-lg shadow-emerald-500/30">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
          </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-800">{{ stats.active_campaigns_count || 0 }}</p>
        <p class="text-xs text-gray-400">Campaigns</p>
      </div>

      <!-- Inactive Campaigns -->
      <div class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-black/5 p-6 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wide">Inactive</h3>
          <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-lg shadow-amber-500/30">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
          </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-800">{{ stats.inactive_campaigns_count || 0 }}</p>
        <p class="text-xs text-gray-400">Campaigns</p>
      </div>

      <!-- Total Users -->
      <div class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-black/5 p-6 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wide">Total Users</h3>
          <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center shadow-lg shadow-violet-500/30">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
          </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-800">{{ stats.total_users || 0 }}</p>
      </div>

      <!-- Online Users (Admin/Manager only) -->
      <div v-if="authStore.hasPermission('manage-users') || authStore.hasPermission('assign-leads')" class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-black/5 p-6 flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wide">Online Now</h3>
          <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-500 to-teal-600 flex items-center justify-center shadow-lg shadow-cyan-500/30">
            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.636 18.364a9 9 0 010-12.728m12.728 0a9 9 0 010 12.728M9.172 15.828a4 4 0 010-5.656m5.656 0a4 4 0 010 5.656M12 12h.008v.008H12V12z" /></svg>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <p class="text-3xl font-extrabold text-gray-800">{{ stats.online_users || 0 }}</p>
          <span class="relative flex h-3 w-3">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
          </span>
        </div>
        <p class="text-xs text-gray-400">Users active in last 15 min</p>
      </div>
    </div>

    <!-- Bottom Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Recent Leads -->
      <div class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-black/5 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-5">Recent Leads</h3>
        <div v-if="stats.recent_leads && stats.recent_leads.length > 0" class="space-y-4">
          <div v-for="lead in stats.recent_leads" :key="lead.id" class="flex items-center gap-4 border-b border-gray-100 pb-4 last:border-0 last:pb-0">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
              {{ lead.name?.charAt(0)?.toUpperCase() || '?' }}
            </div>
            <div class="flex-1 min-w-0">
              <p class="font-semibold text-gray-800 truncate">{{ lead.name }}</p>
              <p class="text-sm text-gray-500 truncate">{{ lead.email }}</p>
            </div>
            <span v-if="lead.campaign" class="text-xs bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-full font-medium whitespace-nowrap">{{ lead.campaign.name }}</span>
          </div>
        </div>
        <p v-else class="text-gray-400 text-sm">No leads yet</p>
      </div>

      <!-- Campaign Leads -->
      <div class="bg-white rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] ring-1 ring-black/5 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-5">Campaign Leads</h3>
        <div v-if="stats.campaign_leads && stats.campaign_leads.length > 0" class="space-y-4">
          <div v-for="campaign in stats.campaign_leads" :key="campaign.id" class="flex justify-between items-center border-b border-gray-100 pb-4 last:border-0 last:pb-0">
            <div class="flex items-center gap-3">
              <div class="w-2.5 h-2.5 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500"></div>
              <p class="font-semibold text-gray-800">{{ campaign.name }}</p>
            </div>
            <span class="bg-gradient-to-r from-indigo-50 to-violet-50 text-indigo-700 py-1 px-4 rounded-full text-sm font-bold">
              {{ campaign.leads_count }}
            </span>
          </div>
        </div>
        <p v-else class="text-gray-400 text-sm">No assigned campaigns yet</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'
import { useAuthStore } from '../stores/auth'
import AppLoader from '../components/AppLoader.vue'

const authStore = useAuthStore()
const stats = ref({})
const loading = ref(false)

async function loadDashboard() {
  loading.value = true
  try {
    const response = await api.get('/dashboard')
    if (response.data.success) {
      stats.value = response.data.data
    }
  } catch (error) {
    console.error('Failed to load dashboard:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  loadDashboard()
})
</script>
