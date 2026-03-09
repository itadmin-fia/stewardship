<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

const loading = ref(false);

const breadcrumbs = [
    {
        label: 'School Calendar',
        href: ''
    },
];

const page = usePage();
const staff = page.props.auth.user.role?.permissions?.['staff'] ?? 0 > 0;

const calendars = [
    "https://calendar.google.com/calendar/embed?wkst=1&ctz=Asia%2FManila&src=Y2FsZW5kYXJAZmlhLmVkdS5waA&src=ZmlhLmVkdS5waF91NGRtNmdyZjc0bHJtOWFjaG12NW5uaWplOEBncm91cC5jYWxlbmRhci5nb29nbGUuY29t&src=ZW4ucGhpbGlwcGluZXMjaG9saWRheUBncm91cC52LmNhbGVuZGFyLmdvb2dsZS5jb20&color=%23795548&color=%239e69af&color=%230b8043" ,
    "https://calendar.google.com/calendar/embed?wkst=1&ctz=Asia%2FManila&src=Y2FsZW5kYXJAZmlhLmVkdS5waA&src=ZW4ucGhpbGlwcGluZXMjaG9saWRheUBncm91cC52LmNhbGVuZGFyLmdvb2dsZS5jb20&color=%23795548&color=%230b8043"
]



</script>
<template>
    <Head title="School Calendar" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                School Calendar
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="container">
                <div class="py-4">
                    <iframe 
                        :src="(staff ? calendars[0] : calendars[1])"
                        style="border:0; width: 100%; height: 100%; min-height: 800px;" 
                        frameborder="0" 
                        scrolling="no">
                    </iframe>
                </div>
                <div id="loader-wrapper" v-if="loading">
                    <div id="loader"></div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
