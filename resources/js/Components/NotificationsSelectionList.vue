<script setup>
import InputLabel from './InputLabel.vue';

const props = defineProps({
    notifications: Array,
    form: Object,
});

const generalNotifications = props.notifications

const toggleNotification = (notification_id) => {
    if(props.form.notifications.includes(notification_id)) {
        props.form.notifications.splice(props.form.notifications.indexOf(notification_id), 1)
    } else {
        props.form.notifications.push(notification_id)
    }
}
</script>

<template>
    <div>
        <InputLabel value="General Email Notifications"/>
        <div class="grid gap-4 notifications-input-list mt-2">
            <label class="relative inline-flex items-center cursor-pointer mb-4" v-for="notification in generalNotifications" :key="notification.id" @click.prevent="toggleNotification(notification.id)">
                <input type="checkbox" name="notification" value="" class="sr-only peer" :checked="form.notifications.includes(notification.id)">
                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                <span class="ml-3 text-sm font-medium text-gray-900 dark:text-gray-300">{{ notification.name }}</span>
            </label>
        </div>
    </div>
</template>
<style>
.notifications-input-list {
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
 }
 .max-w-64 {
    max-width: 16rem;
 }
</style>