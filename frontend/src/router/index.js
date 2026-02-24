import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import LoginView from '../views/LoginView.vue'
import DashboardView from '../views/DashboardView.vue'
import LeadsView from '../views/LeadsView.vue'
import CampaignsView from '../views/CampaignsView.vue'
import UsersView from '../views/UsersView.vue'
import RolesView from '../views/RolesView.vue'
import MainLayout from '../layouts/MainLayout.vue'

const routes = [
    {
        path: '/login',
        name: 'login',
        component: LoginView,
        meta: { requiresGuest: true }
    },
    {
        path: '/',
        component: MainLayout,
        meta: { requiresAuth: true },
        children: [
            {
                path: '',
                name: 'dashboard',
                component: DashboardView,
                meta: { permission: 'view-dashboard' }
            },
            {
                path: 'leads',
                name: 'leads',
                component: LeadsView,
                meta: { permission: 'view-leads' }
            },
            {
                path: 'campaigns',
                name: 'campaigns',
                component: CampaignsView,
                meta: { permission: 'view-campaigns' }
            },
            {
                path: 'users',
                name: 'users',
                component: UsersView,
                meta: { permission: 'view-users' }
            },
            {
                path: 'roles',
                name: 'roles',
                component: RolesView,
                meta: { permission: 'manage-roles' }
            }
        ]
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

router.beforeEach((to, from, next) => {
    const authStore = useAuthStore()

    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        next('/login')
    } else if (to.meta.requiresGuest && authStore.isAuthenticated) {
        next('/')
    } else if (to.meta.permission && !authStore.hasPermission(to.meta.permission)) {
        next('/') // Redirect to dashboard if unauthorized
    } else {
        next()
    }
})

export default router
