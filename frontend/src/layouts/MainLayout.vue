<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <h1 class="text-2xl font-bold text-gray-800">Lead Management System</h1>
          </div>
          <div class="flex items-center space-x-4">
            <span class="text-gray-700">{{ authStore.user?.name }}</span>
            <button @click="handleLogout" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
              Logout
            </button>
          </div>
        </div>
      </div>
    </nav>

    <div class="flex">
      <aside class="w-64 bg-white shadow-sm border-r border-gray-200 min-h-screen hidden md:block">
        <nav class="mt-4 px-3 space-y-1">
          <p class="px-4 text-xs font-bold tracking-wider text-gray-400 uppercase mt-4 mb-2">Main</p>
          <router-link to="/" class="nav-link" v-if="authStore.hasPermission('view-dashboard')">
            <svg class="w-5 h-5 mr-3 text-gray-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            Dashboard
          </router-link>

          <p class="px-4 text-xs font-bold tracking-wider text-gray-400 uppercase mt-8 mb-2">Pages</p>
          
          <div v-if="authStore.hasPermission('view-leads')">
            <button @click="isLeadsOpen = !isLeadsOpen" class="nav-link !justify-between" :class="{ 'bg-indigo-50 text-indigo-700': isLeadsOpen }">
              <div class="flex items-center">
                <svg class="w-5 h-5 mr-3 text-gray-400 transition-colors" :class="{ 'text-indigo-700': isLeadsOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Leads
              </div>
              <svg :class="{ 'rotate-180': isLeadsOpen }" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            
            <transition name="accordion">
              <div v-show="isLeadsOpen" class="mt-1 mb-2 space-y-1 overflow-hidden">
                <router-link 
                  to="/leads" 
                  class="sub-nav-link block px-12 py-2 text-[14px] font-sans font-medium text-gray-500 rounded-xl transition-colors border-l-2 border-transparent"
                  :class="{ 'sub-active': !route.query.campaign_id && route.path === '/leads' }"
                >
                  All Leads
                </router-link>
                <router-link 
                  v-for="campaign in campaigns" 
                  :key="campaign.id" 
                  :to="{ name: 'leads', query: { campaign_id: campaign.id } }"
                  class="sub-nav-link block px-12 py-2 text-[14px] font-sans font-medium text-gray-500 rounded-xl transition-colors border-l-2 border-transparent"
                  :class="{ 'sub-active': route.query.campaign_id == campaign.id }"
                >
                  {{ campaign.name }}
                </router-link>
              </div>
            </transition>
          </div>

          <router-link to="/campaigns" class="nav-link" v-if="authStore.hasPermission('view-campaigns')">
            <svg class="w-5 h-5 mr-3 text-gray-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
            </svg>
            Campaigns
          </router-link>
          
          <router-link to="/users" class="nav-link" v-if="authStore.hasPermission('view-users')">
            <svg class="w-5 h-5 mr-3 text-gray-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            Users
          </router-link>
          
          <router-link to="/roles" class="nav-link" v-if="authStore.hasPermission('manage-roles')">
            <svg class="w-5 h-5 mr-3 text-gray-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            Roles
          </router-link>
        </nav>
      </aside>

      <main class="flex-1 p-8">
        <router-view></router-view>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import api from '../services/api'

const router = useRouter()
const authStore = useAuthStore()
const route = useRoute()
const campaigns = ref([])
const isLeadsOpen = ref(route.path.startsWith('/leads'))

async function fetchCampaigns() {
  try {
    const response = await api.get('/campaigns')
    campaigns.value = response.data.data
  } catch (error) {
    console.error('Error fetching campaigns for sidebar:', error)
  }
}

onMounted(() => {
  if (authStore.hasPermission('view-leads')) {
    fetchCampaigns()
  }
  window.addEventListener('campaigns-updated', fetchCampaigns)
})

onUnmounted(() => {
  window.removeEventListener('campaigns-updated', fetchCampaigns)
})

async function handleLogout() {
  await authStore.logout()
  router.push('/login')
}
</script>

<style scoped>
.nav-link {
  @apply flex items-center w-full px-4 py-3 my-1 text-[15px] font-sans font-medium text-gray-600 rounded-xl transition-colors duration-200;
}

/* Base router-link-active for top level only */
.nav-link.router-link-active {
  @apply bg-indigo-50 text-indigo-700 font-semibold;
  box-shadow: inset 2px 0 0 0 #4f46e5;
}

.nav-link.router-link-active svg {
  @apply text-indigo-700;
}

/* Need to handle exact sub active correctly */
.sub-active {
  @apply text-indigo-700 font-semibold bg-indigo-50 border-indigo-500 !important;
}

/* Accordion Transition */
.accordion-enter-active,
.accordion-leave-active {
  transition: max-height 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
  max-height: 500px;
}
.accordion-enter-from,
.accordion-leave-to {
  max-height: 0;
  opacity: 0;
}
</style>
