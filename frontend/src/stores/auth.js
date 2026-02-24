import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../services/api'

export const useAuthStore = defineStore('auth', () => {
    const user = ref(JSON.parse(localStorage.getItem('user') || 'null'))
    const token = ref(localStorage.getItem('token') || null)

    const isAuthenticated = computed(() => !!token.value)

    async function login(credentials) {
        try {
            const response = await api.post('/login', credentials)
            if (response.data.success) {
                user.value = response.data.data.user
                token.value = response.data.data.token
                localStorage.setItem('user', JSON.stringify(user.value))
                localStorage.setItem('token', token.value)
                return { success: true }
            }
        } catch (error) {
            return {
                success: false,
                message: error.response?.data?.message || 'Login failed'
            }
        }
    }

    async function logout() {
        try {
            await api.post('/logout')
        } catch (error) {
            console.error('Logout error:', error)
        } finally {
            user.value = null
            token.value = null
            localStorage.removeItem('user')
            localStorage.removeItem('token')
        }
    }

    function hasPermission(permission) {
        if (!user.value) return false
        const permissions = user.value.roles?.flatMap(role =>
            role.permissions?.map(p => p.name) || []
        ) || []
        return permissions.includes(permission)
    }

    return {
        user,
        token,
        isAuthenticated,
        login,
        logout,
        hasPermission
    }
})
