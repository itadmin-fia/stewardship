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
    google_api: Object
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
    service: 0,
    endpoint: 'Accounts',
    options: ''
});

const endpoints = [
    {api: 'Calendar', service: 0, name: 'Accounts', options: ''} , 
    {api: 'Drive', service: 1, name: 'Budgets', options: ''},
    {api: 'Sheets', service: 2, name: 'Contacts', options: ''},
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
    axios.get(route('google_api.get', props.google_api), { params: {  endpoint: form.endpoint, options: form.options } }).then((response) => {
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
    var entry = endpoints.find(e => e.name === form.endpoint)
    form.service = entry.service;
    form.options = entry.options;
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
                                            <option :value="endpoint.name" v-for="endpoint in endpoints">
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