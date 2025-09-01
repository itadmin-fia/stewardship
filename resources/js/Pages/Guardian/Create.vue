<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import NameInputs from '@/Components/NameInputs.vue';
import NotificationsSelectionList from '@/Components/NotificationsSelectionList.vue'
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import FindFamily from '@/Components/FindFamily.vue'
import Checkbox from '@/Components/Checkbox.vue';
import TextInput from '@/Components/TextInput.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    notifications: Array,
});

const form = useForm({
    first_name: '',
    last_name: '',
    relationship: '',
    user: false,
    email: '',
    new_family: true,
    family_id: '',
    notifications: [],
});

const breadcrumbs = [
    {
        label: 'Administration',
        href: ''
    },
    {
        label: 'People',
        href: ''
    },
    {
        label: 'Guardians',
        href: route('guardian.index')
    },
    {
        label: 'Create',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.post(route('guardian.store'), {
        onSuccess: () => {
            status.value = `${form.first_name} ${form.last_name} successfully created as a guardian`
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
    <Head title="Guardian - Create" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create a Guardian</h2>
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

                            <div>
                                <InputLabel for="relationship" value="Relationship to Student" />

                                <TextInput
                                    id="relationship"
                                    name="relationship"
                                    class="mt-1 block w-full"
                                    v-model="form.relationship"
                                    required
                                />

                                <InputError class="mt-2" :message="form.errors.relationship" />
                            </div>

                            
                            <div class="p-4 rounded-md bg-gray-50 grid gap-4 border border-gray-100">
                                <Checkbox v-model:checked="form.new_family" label="New Family" />
                                <div v-if="!form.new_family">
                                    <FindFamily :form="form"/>
                                </div>
                            </div>

                            <div class="p-4 rounded-md bg-gray-50 grid gap-4 border border-gray-100">
                                <Checkbox v-model:checked="form.user" label="User" />
                                <div class="flex gap-4 flex-col" v-if="form.user">
                                    <div class="flex-1">
                                        <InputLabel for="email" value="Email" />

                                        <TextInput
                                            id="email"
                                            name="email"
                                            type="email"
                                            class="mt-1 block w-full"
                                            v-model="form.email"
                                        />

                                        <InputError class="mt-2" :message="form.errors.email" />
                                    </div>
                                    <NotificationsSelectionList :notifications="notifications" :form="form" v-if="notifications?.length"/>
                                </div>
                            </div>

                            <FormFooter 
                            :cancel_href="route('guardian.index')" 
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
