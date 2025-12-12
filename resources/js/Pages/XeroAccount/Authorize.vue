<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatDateTimeTZ } from '@/helpers/dates';
import { ArrowPathIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    xero_creds: Object
});

const breadcrumbs = [
    {
        label: 'Administration',
        href: ''
    },
    {
        label: 'Xero Authentication',
        href: ''
    },
]

const refresh = () => {

}

</script>
<template>
    <Head title="Xero Authentication" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Xero Authentication
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <div v-if="props.xero_creds.valid">
                            Authenticated to Xero until {{ formatDateTimeTZ(props.xero_creds.refresh_expires) }}<br/>
                            API Token Valid until {{ formatDateTimeTZ(props.xero_creds.expires) }}<br/>
                            <br/>
                            <button :type="type" class="inline-flex items-center px-4 py-2 bg-primary-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:bg-primary-700 active:bg-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            @click.prevent="refresh()">
                                <ArrowPathIcon class="h-4 w-4 text-white mr-1"/> Refresh
                            </button>
                        </div>
                        <div v-else>Authentication Needed -> Redirecting...</div>
                    </div>
                </div> 
            </div>
        </div>
    </AuthenticatedLayout>
</template>