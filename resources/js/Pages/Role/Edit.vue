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
import CommentDialog from '@/Components/CommentDialog.vue';


const props = defineProps({
    role: Object,
    permissions: Object,
});

const form = useForm({
    id: props.role.id,
    name: props.role.name,
    permissions: Object.keys(props.permissions).reduce((carry, permission_category) => {
        props.permissions[permission_category].reduce((pc_carry, permission) => {
            pc_carry[permission] = props.role.permissions[permission] ?? 0
            return pc_carry
        }, carry)
        return carry
    }, {})
});

const breadcrumbs = [
    {
        label: 'Administration',
        href: ''
    },
    {
        label: 'Authentication',
        href: ''
    },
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
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Edit Role
                <CommentDialog :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['role'] ?? 0" :object_id="props.role.id" :object_type="'role'"></CommentDialog>
            </h2>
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

                            <div class="grid gap-4">
                                <div v-for="(permission_category, category_name) in permissions" class="rounded bg-gray-50 border border-gray-100 p-4 grid gap-2">
                                    <h3 class="uppercase text-xs font-bold text-primary-500">{{ category_name.replaceAll('_', ' ') }}</h3>
                                    <div class="grid gap-4 grid-cols-2 sm:grid-cols-3 md:grid-cols-4">
                                        <div class="grid" v-for="(permission) in permissions[category_name]">
                                            <InputLabel :for="permission.replaceAll('_', ' ')" :value="permission.replaceAll('_', ' ')" class="capitalize"/>
                                            <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" :id="permission.replaceAll('_', ' ')" v-model.number="form.permissions[permission]">
                                                <option value="0">None</option>
                                                <option value="1">View</option>
                                                <option value="2">Edit</option>
                                                <option value="3">Create</option>
                                                <option value="4">Delete</option>
                                                <option v-if="permission == 'leave_request'" value="5">Approve</option>
                                                <option v-if="permission == 'leave_request'" value="6">View All</option>
                                                <option v-if="permission == 'purchase_order'" value="5">View All</option>
                                                <option v-if="permission == 'purchase_order'" value="6">Complete</option>
                                            </select>
                                        </div>
                                    </div>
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
