<script setup>
import { ref, computed } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import AdminNav from '@/Components/AdminNav.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import ResponsiveNavExpandable from '@/Components/ResponsiveNavExpandable.vue';
import Footer from './Partials/Footer.vue';
import Toast from '@/Components/Toast.vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import { PhoneIcon, AtSymbolIcon } from '@heroicons/vue/24/outline'
   import { formatDateForUrlParameter } from '@/helpers/dates'

const showingNavigationDropdown = ref(false);

const page = usePage()
const today = new Date()

const user = computed(() => page.props.auth.user)
const admin = computed(() => page.props.auth.user?.admin ?? false)
const permissions = computed(() => page.props.auth.user?.role?.permissions ?? null)

const canView = (permission) => {
    return admin.value ? true : (permission ?? 0) >= 1
}
    const logout = () => {
    router.post(route('logout'));
};
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100">
            <nav class="bg-primary-950 border-b border-gray-100 text-white">
                <!-- Primary Navigation Menu -->
                <div class="px-4 sm:px-6 lg:px-8 flex" :class="{'max-w-7xl mx-auto': !permissions && !admin}">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <Link 
                        :href="route('home')">
                            <ApplicationLogo
                                class="my-2 block h-20 w-auto fill-current text-gray-800"
                            />
                        </Link>
                    </div>
                    
                    <div class="grid flex-1">
                        <div class="hidden md:flex items-center justify-end space-x-6">
                            <a href="mailto:office.assistant@fia.edu.ph." class="flex items-center gap-1 text-sm text-white"><AtSymbolIcon class="h-5 w-5 text-primary-200" /> office.assistant@fia.edu.ph.</a>
                            <a href="tel:+63822263103" class="flex items-center gap-1 text-sm"><PhoneIcon class="h-5 w-5 text-primary-200" />(+ 63 82) 226-3103</a>
                            
                        </div>
                        <div class="flex justify-between">
                            <!-- Navigation Links -->
                            <div class="hidden space-x-8 md:-my-px md:ml-6 md:flex">

                            </div>
                            <div class="hidden md:flex md:ml-6">
                    
                                <!-- Settings Dropdown -->
                                <div class="ml-3 relative" 
                                v-if="user">
                                    <Dropdown align="right" width="48">
                                        <template #trigger>
                                            <span class="inline-flex rounded-md">
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150"
                                                >
                                                    {{ user.first_name }}<span class="hidden lg:block ml-1">{{ user.last_name }}</span>

                                                    <svg
                                                        class="ml-2 -mr-0.5 h-4 w-4"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        viewBox="0 0 20 20"
                                                        fill="currentColor"
                                                    >
                                                        <path
                                                            fill-rule="evenodd"
                                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                            clip-rule="evenodd"
                                                        />
                                                    </svg>
                                                </button>
                                            </span>
                                        </template>

                                        <template #content>
                                            <DropdownLink 
                                            :href="route('user.meal_order.index', [formatDateForUrlParameter(today)])" 
                                            v-if="$page.props.auth?.user.family_id">
                                                View My Orders
                                            </DropdownLink>
                                            <DropdownLink 
                                            :href="route('user.menu_order.index')" 
                                            v-if="$page.props.auth?.user.family_id">
                                                Place/Amend Orders
                                            </DropdownLink>
                                            <DropdownLink 
                                            :href="route('profile.show')"> Profile </DropdownLink>
                                            <form method="POST" @submit.prevent="logout">
                                                <DropdownLink
                                                  as="button">
                                                    Log Out
                                                </DropdownLink>
                                            </form>
                                        </template>
                                    </Dropdown>
                                </div>
                                <div class="flex justify-end" v-else>
                                    <NavLink 
                                    :href="route('login')" 
                                    :active="route().current('login')"
                                        >Log in</NavLink
                                    >
                                </div>
                            </div>
                        </div>
                        <!-- Hamburger -->
                    </div>
                    <div class="-mr-2 flex items-center md:hidden">
                        <button
                            @click="showingNavigationDropdown = !showingNavigationDropdown"
                            class="inline-flex items-center justify-center p-2 rounded-md text-secondary-200 hover:text-secondary-300  focus:outline-none focus:text-secondary-300 transition duration-150 ease-in-out"
                        >
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path
                                    :class="{
                                        hidden: showingNavigationDropdown,
                                        'inline-flex': !showingNavigationDropdown,
                                    }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />  
                                <path
                                    :class="{
                                        hidden: !showingNavigationDropdown,
                                        'inline-flex': showingNavigationDropdown,
                                    }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
                <!-- Responsive Navigation Menu -->
                <div
                    :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }"
                    class="md:hidden"
                >
                    <div class="pt-2 pb-3 space-y-1">
                        <ResponsiveNavLink 
                        :href="route('dashboard')" 
                        :active="route().current('dashboard')">
                            Dashboard
                        </ResponsiveNavLink>
                    </div>
                    <ResponsiveNavExpandable 
                        heading="Catering" 
                        :active="route().current('menu.*') || route().current('menu_item.*') || route().current('meal_type.*') || route().current('caterer.*') || route().current('catering_company.*')"
                        v-if="permissions || admin || canView(($page.props.auth?.user.caterer_id ? 1 : 0))">
                        <ResponsiveNavLink 
                        :href="route('today.meal_order.index')" 
                        :active="route().current('today.meal_order.*')" 
                        v-if="canView(permissions?.todays_meal_order ?? ($page.props.auth?.user.caterer_id ? 1 : 0))">
                            Today's Meal Orders
                        </ResponsiveNavLink>
                        <ResponsiveNavLink 
                        :href="route('daily.meal_order.index', [formatDateForUrlParameter(today)])" 
                        :active="route().current('daily.meal_order.*')" 
                        v-if="canView(permissions?.meal_order ?? ($page.props.auth?.user.caterer_id ? 1 : 0))">
                            Daily Meal Orders
                        </ResponsiveNavLink>
                        
                        <ResponsiveNavLink 
                        :href="route('menu.index')" 
                        :active="route().current('menu.*')" 
                        v-if="canView(permissions?.menu)">
                            Menus
                        </ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('menu_order.index')" :active="route().current('menu_order.*')" v-if="canView(permissions?.menu_order)">
                            Menu Orders
                        </ResponsiveNavLink>
                        <ResponsiveNavLink 
                        :href="route('menu_item.index')" 
                        :active="route().current('menu_item.*')" 
                        v-if="canView(permissions?.menu_item)">
                            Menu Items
                        </ResponsiveNavLink>
                        <ResponsiveNavLink 
                        :href="route('meal_type.index')" 
                        :active="route().current('meal_type.*')" 
                        v-if="canView(permissions?.meal_type)">
                            Meal Types
                        </ResponsiveNavLink>
                        <ResponsiveNavLink 
                        :href="route('caterer.index')" 
                        :active="route().current('caterer.*')" 
                        v-if="canView(permissions?.caterer)">
                        Caterers
                        </ResponsiveNavLink>
                        <ResponsiveNavLink 
                        :href="route('catering_company.index')" 
                        :active="route().current('catering_company.*')" 
                        v-if="canView(permissions?.catering_company)">
                            Catering Companies
                        </ResponsiveNavLink>
                    </ResponsiveNavExpandable>
                        <ResponsiveNavExpandable 
                        heading="Authentication" 
                        
                        :active="route().current('user.*') || route().current('role.*')"
                        
                        v-if="permissions || admin">
                        <ResponsiveNavLink 
                        :href="route('user.index')" 
                        :active="route().current('user.*')" 
                        v-if="canView(permissions?.user)">
                            Users
                        </ResponsiveNavLink>
                        <ResponsiveNavLink 
                        :href="route('role.index')" 
                        :active="route().current('role.*')" 
                        v-if="canView(permissions?.role)">
                            Roles
                        </ResponsiveNavLink>
                    </ResponsiveNavExpandable>
                    <ResponsiveNavExpandable 
                        heading="People" 
                        
                        :active="route().current('family.*') || route().current('guardian.*') || route().current('student.*') || route().current('staff.*') || route().current('category.*')"
                        
                        v-if="permissions || admin">
                        <ResponsiveNavLink 
                        :href="route('family.index')" 
                        :active="route().current('family.*')" 
                        v-if="canView(permissions?.family)">
                            Families
                        </ResponsiveNavLink>
                        <ResponsiveNavLink 
                        :href="route('guardian.index')" 
                        :active="route().current('guardian.*')" 
                        v-if="canView(permissions?.guardian)">
                            Guardians
                        </ResponsiveNavLink>
                        <ResponsiveNavLink 
                        :href="route('staff.index')" 
                        :active="route().current('staff.*')" 
                        v-if="canView(permissions?.staff)">
                            Staff
                        </ResponsiveNavLink>
                        <ResponsiveNavLink 
                        :href="route('student.index')" 
                        :active="route().current('student.*')" 
                        v-if="canView(permissions?.student)">
                            Students
                        </ResponsiveNavLink>
                        <ResponsiveNavLink 
                        :href="route('category.index')" 
                        :active="route().current('category.*')" 
                        v-if="canView(permissions?.category)">
                            Cateogies
                        </ResponsiveNavLink>
                    </ResponsiveNavExpandable>
                    <ResponsiveNavExpandable heading="Admin" :active="route().current('job.*') || route().current('failed_job.*') || route().current('log.*')" v-if="canView(0)">
                        <ResponsiveNavLink :href="route('job.index')" :active="route().current('job.*')" v-if="canView(0)">
                            Queued Jobs
                        </ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('failed_job.index')" :active="route().current('failed_job.*')" v-if="canView(0)">
                            Failed Queued Jobs
                        </ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('log.index')" :active="route().current('log.*')" v-if="canView(0)">
                            Logs
                        </ResponsiveNavLink>
                    
                    </ResponsiveNavExpandable>
                    <!-- Responsive Settings Options -->
                    <div class="pt-4 pb-1 border-t border-primary-900" 
                    v-if="user">
                        <div class="px-4">
                            <div class="font-medium text-base text-secondary-100">
                                {{ user.first_name }}
                            </div>
                            <div class="font-medium text-sm text-secondary-400">{{ user.email }}</div>
                        </div>

                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink 
                            :href="route('user.meal_order.index', [formatDateForUrlParameter(today)])"  
                            :active="route().current('user.meal_order.*')" 
                            v-if="user.family_id">
                                View My Orders
                            </ResponsiveNavLink>
                            <ResponsiveNavLink 
                            :href="route('user.menu_order.index')" 
                            :active="route().current('user.menu_order.*')" 
                            v-if="user.family_id">
                                Place/Amend Orders
                            </ResponsiveNavLink>
                            <ResponsiveNavLink 
                            :href="route('profile.show')"> Profile </ResponsiveNavLink>
                            <form method="POST" @submit.prevent="logout">
                                <ResponsiveNavLink as="button">
                                    Log Out
                                </ResponsiveNavLink>
                            </form>
                        </div>
                    </div>
                    <div class="pt-4 pb-4 border-t border-primary-900" v-else="">
                        <div class="">
                            <ResponsiveNavLink 
                            :href="route('login')"> Login </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="grid" >
                <!-- Page Heading -->
                <header class="bg-white shadow" 
                v-if="$slots.header">
                    <div class="py-6 px-4 sm:px-6 lg:px-8">
                        <slot name="header" />
                    </div>
                </header>
                <div class="flex min-h-screen">
                    <AdminNav :admin="admin" :permissions="permissions" />
                    <div class="flex-1">
                        <slot />
                    </div>
                </div>
            </main>

            <Toast :success="$page.props.flash.success" :error="$page.props.flash.error" :status="$page.props.flash.status" />
        </div>
        <Footer></Footer>
    </div>
</template>
