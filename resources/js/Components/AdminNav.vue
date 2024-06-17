<script setup>
    import { computed, ref, watch } from 'vue';
    import AdminNavLink from '@/Components/AdminNavLink.vue';
    import AdminNavExpandable from './AdminNavExpandable.vue';
    
    const props = defineProps({
        permissions: Object,
        admin: Boolean,
    });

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
      
      <AdminNavLink :href="route('menu.index')" :active="route().current('menu.*')" v-if="canView(permissions?.menu)">
          Menus
      </AdminNavLink>
      <AdminNavLink :href="route('menu_item.index')" :active="route().current('menu_item.*')" v-if="canView(permissions?.menu_item)">
          Menu Items
      </AdminNavLink>
      <AdminNavLink :href="route('user.index')" :active="route().current('user.*')" v-if="canView(permissions?.user)">
          Users
      </AdminNavLink>
      <AdminNavLink :href="route('family.index')" :active="route().current('family.*')" v-if="canView(permissions?.family)">
          Families
      </AdminNavLink>
      <AdminNavLink :href="route('guardian.index')" :active="route().current('guardian.*')" v-if="canView(permissions?.guardian)">
          Guardians
      </AdminNavLink>
      <AdminNavLink :href="route('student.index')" :active="route().current('student.*')" v-if="canView(permissions?.student)">
          Students
      </AdminNavLink>
      <AdminNavLink :href="route('staff.index')" :active="route().current('staff.*')" v-if="canView(permissions?.staff)">
          Staff
      </AdminNavLink>
      <AdminNavLink :href="route('caterer.index')" :active="route().current('caterer.*')" v-if="canView(permissions?.caterer)">
          Caterers
      </AdminNavLink>
      <AdminNavLink :href="route('catering_company.index')" :active="route().current('catering_company.*')" v-if="canView(permissions?.catering_company)">
          Catering Companies
      </AdminNavLink>
      <AdminNavLink :href="route('role.index')" :active="route().current('role.*')" v-if="canView(permissions?.role)">
          Roles
      </AdminNavLink>
      <AdminNavLink :href="route('category.index')" :active="route().current('category.*')" v-if="canView(permissions?.category)">
          Categories
      </AdminNavLink>
      <span class="absolute bottom-0 top-0 -right-6 bg-transparent p-3 md:hidden" v-if="!isOpen"
      @touchstart="touchStartHandler"
      @touchend="touchEndHandler"
      ></span>
  </nav>
</template>
<style>

</style>