<template>
  <div class="min-h-screen bg-slate-50 flex">
    <!-- Sidebar Overlay (mobile) -->
    <div v-if="isSidebarOpen" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-30 md:hidden" @click="isSidebarOpen = false"></div>

    <!-- Sidebar - Full height, top to bottom -->
    <aside
      :class="isSidebarOpen ? 'translate-x-0' : '-translate-x-full md:-translate-x-full'"
      class="fixed top-0 left-0 bottom-0 w-64 bg-gradient-to-b from-slate-900 to-indigo-900 shadow-xl z-40 transition-transform duration-300 ease-in-out border-none flex flex-col"
    >
      <!-- Logo Area -->
      <div class="px-5 pt-6 pb-4 border-b border-white/10 flex items-center gap-3 shrink-0">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30">
          <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
        </div>
        <div>
          <p class="text-white font-extrabold text-lg leading-tight">LMS</p>
          <p class="text-indigo-300 text-[11px] font-medium tracking-wider uppercase">Premium</p>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="mt-4 px-3 space-y-1 flex-1 overflow-y-auto">
        <router-link to="/" class="nav-link group" v-if="authStore.hasPermission('view-dashboard')" @click="closeSidebarOnMobile">
          <svg class="w-5 h-5 mr-3 text-indigo-300 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
          </svg>
          Dashboard
        </router-link>
        
        <div v-if="authStore.hasPermission('view-leads')">
          <button @click="isLeadsOpen = !isLeadsOpen" class="nav-link group !justify-between" :class="{ 'bg-white/10 text-white': isLeadsOpen }">
            <div class="flex items-center">
              <svg class="w-5 h-5 mr-3 text-indigo-300 group-hover:text-white transition-colors" :class="{ 'text-white': isLeadsOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
              Leads
            </div>
            <svg :class="{ 'rotate-180 text-white': isLeadsOpen, 'text-indigo-300': !isLeadsOpen }" class="w-4 h-4 transition-transform duration-200 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          
          <transition name="accordion">
            <div v-show="isLeadsOpen" class="mt-2 mb-2 space-y-1 overflow-hidden">
              <router-link 
                to="/leads" 
                class="sub-nav-link block px-12 py-2 text-[14px] font-sans font-medium text-indigo-200 hover:text-white rounded-xl transition-all border-l-2 border-transparent whitespace-nowrap overflow-hidden text-ellipsis"
                :class="{ 'sub-active': !route.query.campaign_id && route.path === '/leads' }"
                @click="closeSidebarOnMobile"
              >
                All Leads
              </router-link>
              <router-link 
                v-for="campaign in campaigns" 
                :key="campaign.id" 
                :to="{ name: 'leads', query: { campaign_id: campaign.id } }"
                class="sub-nav-link block px-12 py-2 text-[14px] font-sans font-medium text-indigo-200 hover:text-white rounded-xl transition-all border-l-2 border-transparent whitespace-nowrap overflow-hidden text-ellipsis"
                :class="{ 'sub-active': route.query.campaign_id == campaign.id }"
                @click="closeSidebarOnMobile"
                :title="campaign.name"
              >
                {{ campaign.name }}
              </router-link>
            </div>
          </transition>
        </div>

        <router-link to="/campaigns" class="nav-link group" v-if="authStore.hasPermission('view-campaigns')" @click="closeSidebarOnMobile">
          <svg class="w-5 h-5 mr-3 text-indigo-300 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
          </svg>
          Campaigns
        </router-link>
        
        <router-link to="/users" class="nav-link group" v-if="authStore.hasPermission('view-users')" @click="closeSidebarOnMobile">
          <svg class="w-5 h-5 mr-3 text-indigo-300 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
          Users
        </router-link>
        
        <router-link to="/roles" class="nav-link group" v-if="authStore.hasPermission('manage-roles')" @click="closeSidebarOnMobile">
          <svg class="w-5 h-5 mr-3 text-indigo-300 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
          Roles
        </router-link>
      </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col transition-all duration-300" :class="isSidebarOpen ? 'md:ml-64' : 'ml-0'">
      <!-- Top Navbar -->
      <nav class="bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-100 sticky top-0 z-20">
        <div class="px-4 sm:px-6 lg:px-8">
          <div class="flex justify-between h-16">
            <div class="flex items-center gap-3">
              <!-- Hamburger Toggle -->
              <button @click="isSidebarOpen = !isSidebarOpen" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors focus:outline-none" aria-label="Toggle sidebar">
                <svg v-if="isSidebarOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                <svg v-else class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
              </button>
            </div>

            <!-- Right Side: User Dropdown -->
            <div class="flex items-center">
              <div class="relative" ref="dropdownRef">
                <button @click="isDropdownOpen = !isDropdownOpen" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-gray-100 transition-all focus:outline-none">
                  <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-indigo-500/20">
                    {{ authStore.user?.name?.charAt(0)?.toUpperCase() || 'U' }}
                  </div>
                  <span class="text-gray-700 font-medium text-sm hidden sm:block">{{ authStore.user?.name }}</span>
                  <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': isDropdownOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>

                <!-- Dropdown Menu -->
                <transition name="dropdown">
                  <div v-if="isDropdownOpen" class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl ring-1 ring-black/5 py-2 z-50">
                    <div class="px-4 py-3 border-b border-gray-100">
                      <p class="text-sm font-semibold text-gray-800">{{ authStore.user?.name }}</p>
                      <p class="text-xs text-gray-400 truncate">{{ authStore.user?.email }}</p>
                    </div>
                    <button @click="handleLogout" class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors flex items-center gap-3 font-medium">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                      Sign Out
                    </button>
                  </div>
                </transition>
              </div>
            </div>
          </div>
        </div>
      </nav>

      <!-- Page Content -->
      <main class="flex-1 px-4 py-6 md:px-4">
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
const isSidebarOpen = ref(true)
const isDropdownOpen = ref(false)
const dropdownRef = ref(null)

function closeSidebarOnMobile() {
  if (window.innerWidth < 768) {
    isSidebarOpen.value = false
  }
}

function handleClickOutside(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
    isDropdownOpen.value = false
  }
}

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
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  window.removeEventListener('campaigns-updated', fetchCampaigns)
  document.removeEventListener('click', handleClickOutside)
})

async function handleLogout() {
  isDropdownOpen.value = false
  await authStore.logout()
  router.push('/login')
}
</script>

<style scoped>
.nav-link {
  @apply flex items-center w-full px-4 py-3 my-1 text-[15px] font-sans font-medium text-indigo-100/80 hover:bg-white/10 hover:text-white rounded-xl transition-all duration-300;
}

.nav-link.router-link-active {
  @apply bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-[0_0_20px_rgba(99,102,241,0.4)];
}

.nav-link.router-link-active svg {
  @apply text-white;
}

.sub-active {
  @apply text-white font-semibold bg-white/10 border-indigo-400 !important;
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

/* Dropdown Transition */
.dropdown-enter-active {
  transition: all 0.2s ease-out;
}
.dropdown-leave-active {
  transition: all 0.15s ease-in;
}
.dropdown-enter-from,
.dropdown-leave-to {
  opacity: 0;
  transform: translateY(-8px) scale(0.95);
}
</style>
