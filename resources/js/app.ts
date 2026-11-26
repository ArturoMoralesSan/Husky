import { createInertiaApp } from '@inertiajs/vue3'
import { initializeTheme } from '@/composables/useAppearance'
import AppLayout from '@/layouts/AppLayout.vue'
import AuthLayout from '@/layouts/AuthLayout.vue'
import SettingsLayout from '@/layouts/settings/Layout.vue'
import { initializeFlashToast } from '@/lib/flashToast'

const appName = import.meta.env.VITE_APP_NAME || 'Laravel'

createInertiaApp({
    // No repetir el nombre si el título SEO de la página ya lo incluye.
    title: (title) => {
        if (!title) return appName

        return title.includes(appName) ? title : `${title} - ${appName}`
    },

    layout: (name) => {
        switch (true) {
            case name === 'Welcome':
            case name === 'About':
            case name === 'Products':
            case name === 'ProductShow':
            case name === 'Services':
            case name === 'ServiceShow':
            case name === 'Projects':
            case name === 'ProjectShow':
            case name === 'Faqs':
                return null

            case name.startsWith('auth/'):
                return AuthLayout

            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout]

            default:
                return AppLayout
        }
    },

    progress: {
        color: '#4B5563',
    },
})

// This will set light / dark mode on page load
initializeTheme()

// This will listen for flash toast data from the server
initializeFlashToast()