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
      <aside class="w-64 bg-white shadow-lg min-h-screen hidden md:block">
        <nav class="mt-5 px-2">
          <router-link to="/" class="nav-link" v-if="authStore.hasPermission('view-dashboard')">📊 Dashboard</router-link>
          <router-link to="/leads" class="nav-link" v-if="authStore.hasPermission('view-leads')">👥 Leads</router-link>
          <router-link to="/campaigns" class="nav-link" v-if="authStore.hasPermission('view-campaigns')">📢 Campaigns</router-link>
          <router-link to="/users" class="nav-link" v-if="authStore.hasPermission('view-users')">👤 Users</router-link>
          <router-link to="/roles" class="nav-link" v-if="authStore.hasPermission('manage-roles')">🔐 Roles</router-link>
        </nav>
      </aside>

      <main class="flex-1 p-8">
        <router-view></router-view>
      </main>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const authStore = useAuthStore()

async function handleLogout() {
  await authStore.logout()
  router.push('/login')
}
</script>

<style scoped>
.nav-link {
  @apply block px-4 py-2 mt-2 text-gray-700 rounded-lg hover:bg-blue-100 hover:text-blue-700;
}
.router-link-active {
  @apply bg-blue-500 text-white;
}
</style>
