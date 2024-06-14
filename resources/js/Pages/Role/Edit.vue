<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';


const props = defineProps({
    role: Object
});

const form = useForm({
    id: props.role.id,
    name: props.role.name,
    permissions: {
        student: props.role.permissions.student ?? 0,
        caterer: props.role.permissions.caterer ?? 0,
        catering_company: props.role.permissions.catering_company ?? 0,
        staff: props.role.permissions.staff ?? 0,
        role: props.role.permissions.role ?? 0,
        user: props.role.permissions.user ?? 0,
    },
});

const breadcrumbs = [
    {
        label: 'Roles',
        href: route('role.index')
    },
    {
        label: props.role.name,
        href: route('role.show', props.role.id)
    },
    {
        label: 'Edit',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.put(route('role.update', form.id), {
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};
</script>

<template>
    <Head title="Role - Edit" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit a Role</h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                        
                        
                        <form @submit.prevent="submit" class="grid gap-4">
                            
                            <div>
                                <InputLabel for="name" value="Name" />

                                <TextInput
                                    id="name"
                                    name="name"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.name"
                                    required
                                    autofocus
                                    autocomplete="name"
                                />

                                <InputError class="mt-2" :message="form.errors.name" />
                            </div>

                            <div class="grid gap-4 grid-cols-2 sm:grid-cols-3 md:grid-cols-4">
                                <div class="grid" v-for="(permission, key) in form.permissions">
                                    <InputLabel for="key" :value="key.replaceAll('_', ' ')" class="capitalize"/>
                                    <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="key" id="" v-model.number="form.permissions[key]">
                                        <option value="0">None</option>
                                        <option value="1">View</option>
                                        <option value="2">Edit</option>
                                        <option value="3">Create</option>
                                        <option value="4">Delete</option>
                                    </select>
                                </div>

                            </div>

                            <FormFooter 
                            :cancel_href="route('role.index')" 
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
