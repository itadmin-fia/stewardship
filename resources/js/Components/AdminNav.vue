<script setup>
    import { ref } from 'vue';
    import AdminNavLink from '@/Components/AdminNavLink.vue';
    import AdminNavExpandable from './AdminNavExpandable.vue';
    
    const props = defineProps({
        admin_navigation: Array
    });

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
      <template v-for="navigation in admin_navigation" >
          <template v-if="navigation.show">
              <AdminNavExpandable :heading="navigation.heading" :active="navigation.active" v-if="navigation.type == 'expandable'">
                <template v-for="child in navigation.children">
                    <AdminNavExpandable :heading="child.heading" :active="child.active" v-if="child.type == 'expandable'" :indent="true">
                    <template v-for="subchild in child.children">
                        <AdminNavLink :href="subchild.href" :active="subchild.active" v-if="subchild.show" :indent="true">
                        {{ subchild.heading }}
                        </AdminNavLink>
                    </template>
                  </AdminNavExpandable>
                  <AdminNavLink :href="child.href" :active="child.active" v-else-if="child.show">
                      {{ child.heading }}
                  </AdminNavLink>
                </template>
              </AdminNavExpandable>
              <AdminNavLink :href="navigation.href" :active="navigation.active" v-else-if="navigation.show">
                  {{ navigation.heading }}
              </AdminNavLink>
          </template>
      </template>
      
      <span class="absolute bottom-0 top-0 -right-6 bg-transparent p-3 md:hidden" v-if="!isOpen"
      @touchstart="touchStartHandler"
      @touchend="touchEndHandler"
      ></span>
  </nav>
</template>
<style>

</style>