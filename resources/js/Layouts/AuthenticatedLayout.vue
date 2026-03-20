<script setup>app.php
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
import ModalListener from '@/Components/ModalListener.vue';
import Loader from '@/Components/Loader.vue';

const showingNavigationDropdown = ref(false);

const page = usePage()
const today = new Date()
const version = page.props.version;

const user = computed(() => page.props.auth.user)
const admin = computed(() => page.props.auth.user?.admin ?? false)
const permissions = computed(() => page.props.auth.user?.role?.permissions ?? null)

const canView = (permission) => {
    return admin.value ? true : (permission ?? 0) >= 1
}

const canDelete = (permission) => {
    return admin.value ? true : (permission ?? 0) >= 4
}

const canComplete = (permission) => {
    return admin.value ? true : (permission ?? 0) >= 5
}

const logout = () => {
    router.post(route('logout'));
};

const adminNavigation = [
    {
        type: 'link',
        heading: 'School Calendar',
        href: route('google_api.school_calendar'),
        active: route().current('google_api.school_calendar'),
        show: page.props.auth?.user,
    },  
    {
        type: 'expandable',
        heading: 'Hot Lunch',
        active: route().current('dashboard') || route().current('user_meal_order.*') || route().current('user_menu_order.*') || route().current('today.meal_order.*') || route().current('daily.meal_order.*') || route().current('menu_order.*') || route().current('menu.*') || route().current('menu_item.*') || route().current('meal_type.*') || route().current('caterer.*') || route().current('catering_company.*'),
        show: page.props.auth?.user,
        children: [
            {
                type: 'link',
                heading: 'Dashboard',
                href: route('dashboard'),
                active: route().current('dashboard'),
                show: page.props.auth?.user,
            },    
            {
                type: 'link',
                heading: 'View My Orders',
                href: route('user_meal_order.index', [formatDateForUrlParameter(today)]),
                active: route().current('user_meal_order.*'),
                show: page.props.auth?.user.family_id,
            },
            {
                type: 'link',
                heading: 'Place/Amend Orders',
                href: route('user_menu_order.index'),
                active: route().current('user_menu_order.*'),
                show: page.props.auth?.user.family_id,
            },
            {
                type: 'expandable',
                heading: 'Catering',
                active: route().current('today.meal_order.*') || route().current('daily.meal_order.*') || route().current('menu_order.*') || route().current('menu.*') || route().current('menu_item.*') || route().current('meal_type.*') || route().current('caterer.*') || route().current('catering_company.*'),
                show: canView(permissions.value?.menu) || canView(permissions.value?.menu_item) || canView(permissions.value?.meal_type) || canView(permissions.value?.caterer) || canView(permissions.value?.catering_company) || canView((page.props.auth?.user.caterer_id ? 1 : 0)),
                children: [
                    {
                        type: 'link',
                        heading: 'Today\'s Meal Orders',
                        href: route('today.meal_order.index'),
                        active: route().current('today.meal_order.*'),
                        show: canView(permissions.value?.todays_meal_order ?? (page.props.auth?.user.caterer_id ? 1 : 0)),
                    },
                    {
                        type: 'link',
                        heading: 'Daily Meal Orders',
                        href: route('daily.meal_order.index', [formatDateForUrlParameter(today)]),
                        active: route().current('daily.meal_order.*'),
                        show: canView(permissions.value?.meal_order ?? (page.props.auth?.user.caterer_id ? 1 : 0)),
                    },
                    {
                        type: 'link',
                        heading: 'Menus',
                        href: route('menu.index'),
                        active: route().current('menu.*'),
                        show: canView(permissions.value?.menu),
                    },
                    {
                        type: 'link',
                        heading: 'Menu Orders',
                        href: route('menu_order.index'),
                        active: route().current('menu_order.*'),
                        show: canView(permissions.value?.menu_order),
                    },
                    {
                        type: 'link',
                        heading: 'Menu Items',
                        href: route('menu_item.index'),
                        active: route().current('menu_item.*'),
                        show: canView(permissions.value?.menu_item),
                    },
                    {
                        type: 'link',
                        heading: 'Meal Types',
                        href: route('meal_type.index'),
                        active: route().current('meal_type.*'),
                        show: canView(permissions.value?.meal_type),
                    },
                    {
                        type: 'link',
                        heading: 'Caterers',
                        href: route('caterer.index'),
                        active: route().current('caterer.*'),
                        show: canView(permissions.value?.caterer),
                    },
                    {
                        type: 'link',
                        heading: 'Catering Companies',
                        href: route('catering_company.index'),
                        active: route().current('catering_company.*'),
                        show: canView(permissions.value?.catering_company),
                    },
                ]
            },              
        ]
    },     
    {
        type: 'expandable',
        heading: 'Purchase Orders',
        active: route().current('purchase_order.*') || route().current('purchase_order_approval.*'),
        show: canView(permissions.value?.purchase_order),
        children: [
            {
                type: 'link',
                heading: 'Create Order',
                href: route('purchase_order.create'),
                active: route().current('purchase_order.create'),
                show: canView(permissions.value?.purchase_order),
            },
            {
                type: 'link',
                heading: 'View Orders',
                href: route('purchase_order.index', {'approved': 'false'}),
                active: route().current('purchase_order.index', {'approved': 'false'}) || (route().current('purchase_order.index') && Object.keys(route().params).length === 0),
                show: canView(permissions.value?.purchase_order),
            },
            {
                type: 'link',
                heading: 'Approvals',
                href: route('purchase_order_approval.index', {'approved': 'false'}),
                active: route().current('purchase_order_approval.index', {'approved': 'false'}) || (route().current('purchase_order_approval.index') && Object.keys(route().params).length === 0),
                show: canView(permissions.value?.purchase_order),
            },
            {
                type: 'link',
                heading: 'Approved Orders',
                href: route('purchase_order.index', {'approved': 'true'}),
                active: route().current('purchase_order.index', {'approved': 'true'}),
                show: canView(permissions.value?.purchase_order),
            },
            {
                type: 'link',
                heading: 'Completed Orders',
                href: route('purchase_order.index', {'complete': 'true'}),
                active: route().current('purchase_order.index', {'complete': 'true'}),
                show: canComplete(permissions.value?.purchase_order),
            },
        ]
    },
    {
        type: 'expandable',
        heading: 'Leave Management',
        active: route().current('holiday.*') || route().current('leave_request.*') || route().current('leave_type.*'),
        show: canView(permissions.value?.holiday) || canView(permissions.value?.leave_type) || canView(permissions.value?.leave_request),
        children: [
            {
                type: 'expandable',
                heading: 'Admin',
                active: route().current('holiday.*') || route().current('leave_type.*'),
                show: canView(permissions.value?.holiday) || canView(permissions.value?.leave_type),
                children: [
                {
                    type: 'link',
                    heading: 'Holiday Calendar',
                    href: route('holiday.index'),
                    active: route().current('holiday.index'),
                    show: canView(permissions.value?.holiday),
                },
                {
                    type: 'link',
                    heading: 'Leave Types',
                    href: route('leave_type.index'),
                    active: route().current('leave_type.index'),
                    show: canView(permissions.value?.leave_type),
                }],
            },
            {
                type: 'link',
                heading: 'Leave Requests',
                href: route('leave_request.index', {'calendar': 'true'}),
                active: route().current('leave_request.index') && route().params.approved === undefined,
                show: canView(permissions.value?.leave_request),
            },
            {
                type: 'link',
                heading: 'Leave Approvals',
                href: route('leave_request.index', {'approved': 'false', 'calendar': 'false'}),
                active: route().current('leave_request.index', {'approved': 'false', 'calendar': 'false'}),
                show: canComplete(permissions.value?.leave_request),
            },
            {
                type: 'link',
                heading: 'Approved Leave',
                href: route('leave_request.index', {'approved': 'true', 'calendar': 'false'}),
                active: route().current('leave_request.index', {'approved': 'true', 'calendar': 'false'}),
                show: canComplete(permissions.value?.leave_request),
            },
        ]
    },
    {
        type: 'expandable',
        heading: 'Administration',
        active: route().current('family.*') || route().current('guardian.*') || route().current('student.*') || route().current('staff.*') || route().current('guest.*') || 
            route().current('user.*') || route().current('role.*') || route().current('category.*') || route().current('department.*') || route().current('xero_account.*') ||
            route().current('xero_api.auth') || route().current('google_api.auth'),
        show: canView(permissions.value?.family) || canView(permissions.value?.guardian) || canView(permissions.value?.staff) || canView(permissions.value?.student) || 
            canView(permissions.value?.guest) || canView(permissions.value?.user) || canView(permissions.value?.role) || canView(permissions.value?.category) || 
            canView(permissions.value?.department) || canView(permissions.value?.xero_account) || canDelete(permissions.value?.google_services),
        children: [
            {
                type: 'expandable',
                heading: 'Authentication',
                active: route().current('user.*') || route().current('role.*'),
                show: canView(permissions.value?.user) || canView(permissions.value?.role),
                children: [
                    {
                        type: 'link',
                        heading: 'Users',
                        href: route('user.index'),
                        active: route().current('user.*'),
                        show: canView(permissions.value?.user),
                    },
                    {
                        type: 'link',
                        heading: 'Roles',
                        href: route('role.index'),
                        active: route().current('role.*'),
                        show: canView(permissions.value?.role),
                    },
                ]
            },  
            {
                type: 'expandable',
                heading: 'APIs',
                active: route().current('xero_api.auth') || route().current('google_api.auth'),
                show: canDelete(permissions.value?.xero_account) || canDelete(permissions.value?.google_services),
                children: [
                    {
                        type: 'link',
                        heading: 'Xero API',
                        href: route('xero_api.auth'),
                        active: route().current('xero_api.auth'),
                        show: canDelete(permissions.value?.xero_account),
                    },
                    {
                        type: 'link',
                        heading: 'Google API',
                        href: route('google_api.auth'),
                        active: route().current('google_api.auth'),
                        show: canDelete(permissions.value?.google_services),
                    },
                ]
            },
            {
                type: 'expandable',
                heading: 'People',
                active: route().current('family.*') || route().current('guardian.*') || route().current('student.*') || route().current('staff.*') || route().current('guest.*'),
                show: canView(permissions.value?.family) || canView(permissions.value?.guardian) || canView(permissions.value?.staff) || canView(permissions.value?.student) || canView(permissions.value?.guest),
                children: [
                    {
                        type: 'link',
                        heading: 'Families',
                        href: route('family.index'),
                        active: route().current('family.*'),
                        show: canView(permissions.value?.family),
                    },
                    {
                        type: 'link',
                        heading: 'Guardians',
                        href: route('guardian.index'),
                        active: route().current('guardian.*'),
                        show: canView(permissions.value?.guardian),
                    },
                    {
                        type: 'link',
                        heading: 'Staff',
                        href: route('staff.index'),
                        active: route().current('staff.*'),
                        show: canView(permissions.value?.staff),
                    },
                    {
                        type: 'link',
                        heading: 'Students',
                        href: route('student.index'),
                        active: route().current('student.*'),
                        show: canView(permissions.value?.student),
                    },
                    {
                        type: 'link',
                        heading: 'Guests',
                        href: route('guest.index'),
                        active: route().current('guest.*'),
                        show: canView(permissions.value?.guest),
                    },            
                ]
            }, 
            {
                type: 'link',
                heading: 'Categories',
                href: route('category.index'),
                active: route().current('category.*'),
                show: canView(permissions.value?.category),
            },
            {
                type: 'link',
                heading: 'Departments',
                href: route('department.index'),
                active: route().current('department.*'),
                show: canView(permissions.value?.department),
            },
            {
                type: 'link',
                heading: 'Xero Accounts',
                href: route('xero_account.index'),
                active: route().current('xero_account.*'),
                show: canView(permissions.value?.xero_account),
            },
        ]
    },  
    {
        type: 'expandable',
        heading: 'App Admin',
        active: route().current('job.*') || route().current('failed_job.*') || route().current('log.*'),
        show: canView(0),
        children: [
            {
                type: 'link',
                heading: 'Queued Jobs',
                href: route('job.index'),
                active: route().current('job.*'),
                show: canView(0),
            },
            {
                type: 'link',
                heading: 'Failed Queued Jobs',
                href: route('failed_job.index'),
                active: route().current('failed_job.*'),
                show: canView(0),
            },
            {
                type: 'link',
                heading: 'Logs',
                href: route('log.index'),
                active: route().current('log.*'),
                show: canView(0),
            },
        ]
    },
]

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
                                            :href="route('user_meal_order.index', [formatDateForUrlParameter(today)])" 
                                            v-if="$page.props.auth?.user.family_id">
                                                View My Orders
                                            </DropdownLink>
                                            <DropdownLink 
                                            :href="route('user_menu_order.index')" 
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
                    <template v-for="navigation in adminNavigation" >
                        <ResponsiveNavExpandable :heading="navigation.heading" :active="navigation.active" v-if="navigation.type == 'expandable' && navigation.show">
                            <template v-for="child in navigation.children">
                                <ResponsiveNavExpandable :heading="child.heading" :active="child.active" v-if="child.type == 'expandable' && child.show" :indent="true">
                                    <template v-for="subchild in child.children">
                                        <ResponsiveNavLink :href="subchild.href" :active="subchild.active" v-if="subchild.show" :indent="true">
                                        {{ subchild.heading }}
                                        </ResponsiveNavLink>
                                    </template>
                                </ResponsiveNavExpandable>
                                <ResponsiveNavLink :href="child.href" :active="child.active" v-else-if="child.show">
                                    {{ child.heading }}
                                </ResponsiveNavLink>
                            </template>
                        </ResponsiveNavExpandable>
                        <ResponsiveNavLink :href="navigation.href" :active="navigation.active" v-else-if="navigation.show">
                            {{ navigation.heading }}
                        </ResponsiveNavLink>
                    </template>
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
                            :href="route('user_meal_order.index', [formatDateForUrlParameter(today)])"  
                            :active="route().current('user_meal_order.*')" 
                            v-if="user.family_id">
                                View My Orders
                            </ResponsiveNavLink>
                            <ResponsiveNavLink 
                            :href="route('user_menu_order.index')" 
                            :active="route().current('user_menu_order.*')" 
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
                <header class="bg-white shadow overflow-x-auto grid" 
                v-if="$slots.header">
                    <div class="py-6 px-4 sm:px-6 lg:px-8">
                        <slot name="header" />
                    </div>
                </header>
                <div class="flex min-h-screen">
                    <AdminNav :admin_navigation="adminNavigation" />
                    <div class="flex-1">
                        <slot />
                    </div>
                </div>
            </main>
            <Toast :success="$page.props.flash.success" :error="$page.props.flash.error" :status="$page.props.flash.status" />
        </div>
        <Footer :version="version"></Footer>
    </div>
    <ModalListener />
    <Loader />
</template>
