<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { formatDateTimeTZ } from '@/helpers/dates';
import { ArrowPathIcon } from '@heroicons/vue/24/outline';
import axios from 'axios';
import { ref, onBeforeMount } from 'vue';
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import ObjectVisualizer from '@/Components/ObjectVisualizer.vue';

const page = usePage();
const admin = page.props.auth.user.admin;
const permission = page.props.auth.user.role?.permissions?.['google_services'] ?? 0;
const canTest = admin ? true : permission >= 4;

const props = defineProps({
    google_api: Object,
    root_folder_id: String,
});

const breadcrumbs = [
    {
        label: 'Administration',
        href: ''
    },
    {
        label: 'Google Authentication',
        href: ''
    },
];

const status = ref('');
const loading = ref(false);
const test = ref(false);
var form = useForm({
    service: 1,
    endpoint: 'files',
    options: ''
});

const endpoints = [
    {api: 'Calendar', name: 'Events', service: 0, url: 'calendars/fia.edu.ph_u4dm6grf74lrm9achmv5nnije8@group.calendar.google.com/events', options: `?timeMin=${new Date().toISOString()}&singleEvents=true&orderBy=startTime&maxResults=10`} , 
    {api: 'Drive', name: 'List Files', service: 1, url: 'files', options: `?q='${props.root_folder_id}'+in+parents+and+trashed=false&fields=files(id,name,mimeType)`},
    {api: 'Sheets', name: 'Get Drive Link', service: 2, url: '10fi60vdKk09jQOGL3A8-RV9wcLUt3ppokXlrt4AdzD4', options: ''},
];
var api_data = {};

const refresh = () => {
    if(!props.google_api) {
        return
    }
    loading.value = true
    axios.get(route('google_api.auth_refresh')).then((response) => {
        loading.value = false
        props.google_api = response.data;
    })
    .catch(error => {
        console.error(error)
        loading.value = false
    })
}

const submit = () => {
    loading.value = true;
    axios.get(route('google_api.get', props.google_api), { params: { service: form.service, endpoint: form.endpoint, options: form.options } }).then((response) => {
        api_data = response.data.api_data;
        loading.value = false;
        status.value = 'SUCCESS - Fetched ' + form.endpoint + ' data from Google!';
        setTimeout(() => status.value = '', 2000)
    })
    .catch(error => {
        debugger;
        status.value = error.message;
        loading.value = false;
    })
}

const set_options = () =>
{
    var entry = endpoints.find(e => e.url === form.endpoint);
    if(entry !== null)
    {
        form.service = entry.service;
        form.options = entry.options;
    }
}

onBeforeMount(() => {
    set_options();
});

</script>
<template>
    <Head title="Google Authentication" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Google Authentication
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="container">
                <div class="py-4">
                    <div class="sm:px-6 lg:px-8">
                        <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">                        
                            <div v-if="props.google_api.valid">
                                Authenticated to Google until {{ formatDateTimeTZ(props.google_api.refresh_expires) }}<br/>
                                API Token Valid until {{ formatDateTimeTZ(props.google_api.expires) }}<br/>
                                <br/>
                                <button :type="type" class="inline-flex items-center px-4 py-2 bg-primary-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:bg-primary-700 active:bg-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                @click="refresh()">
                                    <ArrowPathIcon class="h-4 w-4 text-white mr-1"/> Refresh
                                </button><br/>
                                <br/>
                                <Checkbox v-if="canTest" v-model:checked="test" :label="'Test API'"></Checkbox>
                            </div>
                            <div v-else>Authentication Needed -> Redirecting...</div>
                        </div>
                    </div>
                    <div class="sm:px-6 lg:px-8" v-if="test && canTest">
                        <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                            <form @submit.prevent="submit" class="gap-4 grid">     
                                <div class="flex flex-col md:flex-row gap-4">
                                    <div class="flex-1">               
                                        <InputLabel for="endpoint" value="API Endpoint" />
                                        <select
                                            class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                            :id="'endpoint'" :name="'endpoint'" v-model="form.endpoint" v-on:change="set_options">
                                            <option value="">- Select -</option>
                                            <option :value="endpoint.url" v-for="endpoint in endpoints">
                                                {{endpoint.api}} - {{endpoint.name }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="flex-1">              
                                        <InputLabel for="options" value="Options" />

                                        <TextInput id="options" name="options" type="text" class="mt-1 block w-full"
                                            v-model="form.options" autofocus />

                                        <InputError class="mt-2" :message="form.errors.options" />                                 
                                    </div>
                                </div>
                                <div class="flex flex-col md:flex-row gap-4">
                                    <div class="flex-1">
                                        <button :type="submit" class="inline-flex items-center px-4 py-2 bg-primary-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:bg-primary-700 active:bg-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                            <ArrowPathIcon class="h-4 w-4 text-white mr-1"/> GET
                                        </button>
                                    </div>
                                    <div class="flex-1">{{ status }}</div>
                                </div>                                
                            </form>
                            <br/>
                            <ObjectVisualizer :obj="api_data"></ObjectVisualizer>
                        </div>
                    </div>
                </div>
                <div id="loader-wrapper" v-if="loading">
                    <div id="loader"></div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>