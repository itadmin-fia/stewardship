<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import NameInputs from '@/Components/NameInputs.vue';
import NotificationsSelectionList from '@/Components/NotificationsSelectionList.vue'
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';


const props = defineProps({
    caterer: Object,
    catering_companies: Array,
});

const form = useForm({
    id: props.caterer.id,
    first_name: props.caterer.first_name ?? '',
    last_name: props.caterer.last_name ?? '',
    catering_company_id: props.caterer.catering_company_id ?? '',
});

const breadcrumbs = [
    {
        label: 'Caterers',
        href: route('caterer.index')
    },
    {
        label: `${props.caterer.first_name} ${props.caterer.last_name}`,
        href: route('caterer.show', props.caterer.id)
    },
    {
        label: 'Edit',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.put(route('caterer.update', props.caterer.id), {
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};
</script>

<template>
    <Head title="Caterer - Edit" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit a Caterer</h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                        
                        
                        <form @submit.prevent="submit" class="grid gap-4">

                            <NameInputs 
                            :name="undefined"
                            v-model:first-name="form.first_name" 
                            v-model:last-name="form.last_name" 
                            :first-name-error="form.errors.first_name" 
                            :last-name-error="form.errors.last_name" 
                            name-error=""
                            />

                            <div class="grid">
                                <InputLabel for="catering_company_id" value="Caterer Category"/>
                                <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="catering_company_id" id="catering_company_id" v-model.number="form.catering_company_id">
                                    <option value="">- Select -</option>
                                    <option :value="catering_company.id" v-for="catering_company in catering_companies">{{ catering_company.name }}</option>
                                </select>
                            </div>


                            <FormFooter 
                            :cancel_href="route('caterer.index')" 
                            :processing="form.processing" 
                            primary_label="Update" 
                            :errors="form.errors" 
                            :status="status" 
                            />
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
