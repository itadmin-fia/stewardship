<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import NameInputs from '@/Components/NameInputs.vue';
import NotificationsSelectionList from '@/Components/NotificationsSelectionList.vue'
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import FindFamily from '@/Components/FindFamily.vue';
import TextInput from '@/Components/TextInput.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';


defineProps({
    departments: Array,
    priorities: Array,
    statuses: Array,
});

const form = useForm({
    department_id: '',
    description: '',
    date: new Date(),
    supplier: ''
});

const breadcrumbs = [
    {
        label: 'Purchase Order',
        href: route('purchase_order.index')
    },
    {
        label: 'Create',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.post(route('purchase_order.store'), {
        onSuccess: () => {
            status.value = `Purchase Order ${form.description} for ${form.department.name} successfully created`
            form.reset()
            setTimeout(() => status.value = '', 2000)
        },
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};
</script>

<template>
    <Head title="Purchase Order - Create" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Purchase Order</h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                        
                        
                        <form @submit.prevent="submit" class="grid gap-4">

                            <div class="grid">
                                <InputLabel for="department_id" value="Department"/>
                                <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="department_id" id="department_id" v-model.number="form.department_id">
                                    <option value="">- Select -</option>
                                    <option :value="department.id" v-for="department in departments">{{ department.name }}</option>
                                </select>
                            </div>

                            <div>
                                <InputLabel for="description" value="Project Description" />

                                <TextInput
                                    id="description"
                                    name="description"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.description"
                                    required
                                    autofocus
                                />

                                <InputError class="mt-2" :message="form.errors.description" />
                            </div>

                            <FormFooter 
                            :cancel_href="route('purchase_order.index')" 
                            :processing="form.processing" 
                            primary_label="Create" 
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
