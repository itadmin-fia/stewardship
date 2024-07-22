<script setup>
    import { computed, ref, watch } from 'vue';
    import AdminNavLink from '@/Components/AdminNavLink.vue';
    import AdminNavExpandable from './AdminNavExpandable.vue';
    import { formatDate, formatDateForUrlParameter } from '@/helpers/dates'
    
    const props = defineProps({
        permissions: Object,
        admin: Boolean,
    });

    const today = new Date()

    const canView = (permission) => {
      return props.admin ? true : (permission ?? 0) >= 1
    }

    const isOpen = ref(false)
    const close = () => {
        isOpen.value = false
    };
    const open = () => {
        isOpen.value = true
    };
    const startX = ref()
    const touchStartHandler = (e) => {
      console.log("started", e);
      startX.value = e.changedTouches[0].pageX;
    }
    const touchEndHandler = (e) => {
      console.log("Ended", e);
      const endX = e.changedTouches[0].pageX;
      if(startX.value && Math.abs(startX.value - endX) > 50) {
        e.preventDefault()
      }
      if (startX.value && Math.abs(startX.value - endX) > 50) {
        if (startX.value > endX) {
          close();
        } else {
          open();
        }
      } else {
        // window.location = this.link
      }


      startX.value = null;
    }
</script>

<template>
  <nav class="transition-transform duration-300 ease-in-out drop-shadow-lg  fixed -translate-x-full md:border-r-0 md:translate-x-0 top-0 bottom-0 z-10  pt-4 md:relative md:grid content-start bg-secondary-300"
  :class="{'translate-x-0': isOpen}"
  @touchstart="touchStartHandler"
  @touchend="touchEndHandler"
  >
      <AdminNavLink :href="route('dashboard')" :active="route().current('dashboard')">


          Dashboard
      </AdminNavLink>

      <AdminNavLink :href="route('user.meal_order.index', [formatDateForUrlParameter(today)])" :active="route().current('user.meal_order.*')" v-if="$page.props.auth?.user.family_id">
          View My Orders
      </AdminNavLink>
      <AdminNavLink :href="route('user.menu_order.index')" :active="route().current('user.menu_order.*')" v-if="$page.props.auth?.user.family_id">
          Place/Amend Orders
      </AdminNavLink>

  
      
      
      <AdminNavExpandable heading="Catering" :active="route().current('menu.*') || route().current('menu_item.*') || route().current('meal_type.*') || route().current('caterer.*') || route().current('catering_company.*')"
      v-if="canView(permissions?.menu) || canView(permissions?.menu_item) || canView(permissions?.meal_type) || canView(permissions?.caterer) || canView(permissions?.catering_company) || canView(($page.props.auth?.user.caterer_id ? 1 : 0))"
      >
      <AdminNavLink :href="route('today.meal_order.index')" :active="route().current('today.meal_order.*')" v-if="canView(permissions?.todays_meal_order ?? ($page.props.auth?.user.caterer_id ? 1 : 0))">
          Today's Meal Orders
      </AdminNavLink>
      <AdminNavLink :href="route('daily.meal_order.index', [formatDateForUrlParameter(today)])" :active="route().current('daily.meal_order.*')" v-if="canView(permissions?.meal_order ?? ($page.props.auth?.user.caterer_id ? 1 : 0))">
          Daily Meal Orders
      </AdminNavLink>
        <AdminNavLink :href="route('menu.index')" :active="route().current('menu.*')" v-if="canView(permissions?.menu)">
            Menus
        </AdminNavLink>
        <AdminNavLink :href="route('menu_order.index')" :active="route().current('menu_order.*')" v-if="canView(permissions?.menu_order)">
          Menu Orders
      </AdminNavLink>
        <AdminNavLink :href="route('menu_item.index')" :active="route().current('menu_item.*')" v-if="canView(permissions?.menu_item)">
            Menu Items
        </AdminNavLink>
        <AdminNavLink :href="route('meal_type.index')" :active="route().current('meal_type.*')" v-if="canView(permissions?.meal_type)">
            Meal Types
        </AdminNavLink>
        <AdminNavLink :href="route('caterer.index')" :active="route().current('caterer.*')" v-if="canView(permissions?.caterer)">
          Caterers
        </AdminNavLink>
        <AdminNavLink :href="route('catering_company.index')" :active="route().current('catering_company.*')" v-if="canView(permissions?.catering_company)">
            Catering Companies
        </AdminNavLink>
      </AdminNavExpandable>

      <AdminNavExpandable heading="Authentication" :active="route().current('user.*') || route().current('role.*')" v-if="canView(permissions?.user) || canView(permissions?.role)">
        <AdminNavLink :href="route('user.index')" :active="route().current('user.*')" v-if="canView(permissions?.user)">
          Users
        </AdminNavLink>
        <AdminNavLink :href="route('role.index')" :active="route().current('role.*')" v-if="canView(permissions?.role)">
          Roles
        </AdminNavLink>
      </AdminNavExpandable>

      <AdminNavExpandable heading="People" :active="route().current('family.*') || route().current('guardian.*') || route().current('student.*') || route().current('staff.*') || route().current('category.*')" v-if="canView(permissions?.family) || canView(permissions?.guardian) || canView(permissions?.staff) || canView(permissions?.student) || canView(permissions?.category)">
        <AdminNavLink :href="route('family.index')" :active="route().current('family.*')" v-if="canView(permissions?.family)">
          Families
      </AdminNavLink>
      <AdminNavLink :href="route('guardian.index')" :active="route().current('guardian.*')" v-if="canView(permissions?.guardian)">
          Guardians
      </AdminNavLink>
      <AdminNavLink :href="route('staff.index')" :active="route().current('staff.*')" v-if="canView(permissions?.staff)">
          Staff
      </AdminNavLink>
      <AdminNavLink :href="route('student.index')" :active="route().current('student.*')" v-if="canView(permissions?.student)">
          Students
      </AdminNavLink>
      <AdminNavLink :href="route('category.index')" :active="route().current('category.*')" v-if="canView(permissions?.category)">
          Categories
      </AdminNavLink>
    </AdminNavExpandable>
    <AdminNavExpandable heading="Admin" :active="route().current('job.*') || route().current('failed_job.*') || route().current('log.*')" v-if="canView(0)">
        <AdminNavLink :href="route('job.index')" :active="route().current('job.*')" v-if="canView(0)">
            Queued Jobs
        </AdminNavLink>
        <AdminNavLink :href="route('failed_job.index')" :active="route().current('failed_job.*')" v-if="canView(0)">
            Failed Queued Jobs
        </AdminNavLink>
        <AdminNavLink :href="route('log.index')" :active="route().current('log.*')" v-if="canView(0)">
            Logs
        </AdminNavLink>
      
      </AdminNavExpandable>
      
      <span class="absolute bottom-0 top-0 -right-6 bg-transparent p-3 md:hidden" v-if="!isOpen"
      @touchstart="touchStartHandler"
      @touchend="touchEndHandler"
      ></span>
  </nav>
</template>
<style>

</style>