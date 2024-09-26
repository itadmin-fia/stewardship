<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3'
import throttle from 'lodash/throttle'
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import SortableTH from '@/Components/SortableTH.vue';
import TH from '@/Components/TH.vue';

defineProps({
    jobs: Object,
});

let sort = ref(route().params.sort ?? 'id')
let sort_direction = ref(route().params.sort_direction ?? 'desc')
const loading = ref(false)

const setSort = (newSort) => {
    if(sort.value == newSort)
    {
        sort_direction.value = sort_direction.value == 'asc' ? 'desc' : 'asc'
    } else {
        sort.value = newSort
        sort_direction.value = 'asc'
    }
    refreshList()
}

const refreshList = () => {
    loading.value = true
    router.get(route('failed_job.index'), { 
        only: ['jobs'],
        sort: sort.value, 
        sort_direction: sort_direction.value 
    }, {
        preserveState: true,
        onSuccess: () => {
            loading.value = false
        },
        onError: () => {
            loading.value = false
        }
    })
}

const retry = (uuid) => {
    router.post(route('failed_job.update', uuid), { 
    }, {
        preserveState: false,
    })
}

const breadcrumbs = [
    {
        label: 'Failed Queued Jobs',
        href: ''
    },
]


</script>

<template>
    <Head title="Failed Queued Jobs" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Failed Queued Jobs
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white grid shadow-sm sm:rounded-lg p-4 sm:p-8">
                        <Table  :loading="loading" :columns="8" :items_length="jobs.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="ID" sort_label="id" @setSort="setSort" width="w-28">
                                        
                                    </SortableTH>
                                    <TH heading="UUID" width="w-44"></TH>
                                    <TH heading="Connection" width="w-28"></TH>
                                    <TH heading="Queue" width="w-28"></TH>
                                    <TH heading="Payload" width="w-96"></TH>
                                    <TH heading="Exception" width="w-96"></TH>
                                    <TH heading="Failed At" justify="justify-end" width="w-44"></TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                                
                            </template>

                                <tr class="border-b border-gray-200" v-for="job in jobs.data" :key="job.id">
                                    <td class="p-2 text-left">
                                            {{ job.id }}
                                    </td>
                                    <td class="p-2 text-left">
                                            {{ job.uuid }}
                                    </td>
                                    <td class="p-2 text-left">
                                            {{ job.connection }}
                                    </td>
                                    <td class="p-2 text-left">
                                            {{ job.queue }}
                                    </td>
                                    <td class="p-2 text-left">
                                        <p class="max-h-48 overflow-y-auto w-96 break-words">
                                            {{ job.payload }}
                                        </p>
                                    </td>
                                    <td class="p-2 text-left">
                                        <p class="max-h-48 overflow-y-auto w-96 break-words">
                                            {{ job.exception }}
                                        </p>    
                                    </td>
                                    <td class="p-2 text-right">
                                            {{ job.failed_at }}
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <button class="button button-primary" @click.prevent="retry(job.uuid)">Retry</button>
                                            <DeleteButton heading="Delete Failed Job" :admin="$page.props.auth.user.admin" :permission="0" :href="route('failed_job.destroy', job.id)" /> 
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="jobs" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
