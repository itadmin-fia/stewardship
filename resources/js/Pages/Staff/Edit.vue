<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import NameInputs from '@/Components/NameInputs.vue';
import NotificationsSelectionList from '@/Components/NotificationsSelectionList.vue'
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import FindFamily from '@/Components/FindFamily.vue';
import Checkbox from '@/Components/Checkbox.vue';
import TextInput from '@/Components/TextInput.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';


const props = defineProps({
    staff: Object,
    categories: Array,
    meal_types: Array,
    notifications: Array,
    meat_types: Array,
});

const form = useForm({
    id: props.staff.id,
    first_name: props.staff.first_name ?? '',
    last_name: props.staff.last_name ?? '',
    category_id: props.staff.category_id ?? '',
    meal_type_id: props.staff.meal_type_id ?? '',
    user: false,
    email: '',
    notifications: [],
    new_family: true,
    family_id: props.staff.family_id ?? '',
    disabled_meats: props.staff.disabled_meats ?? [],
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
        label: 'Staff',
        href: route('staff.index')
    },
    {
        label: `${props.staff.first_name} ${props.staff.last_name}`,
        href: route('staff.show', props.staff.id)
    },
    {
        label: 'Edit',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.put(route('staff.update', props.staff.id), {
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};
</script>

<template>
    <Head title="Staff - Edit" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Staff</h2>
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
                                <InputLabel for="category_id" value="Staff Category"/>
                                <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="category_id" id="category_id" v-model.number="form.category_id">
                                    <option value="">- Select -</option>
                                    <option :value="category.id" v-for="category in categories">{{ category.name }}</option>
                                </select>
                            </div>

                            <div class="grid">
                                <InputLabel for="meal_type_id" value="Default Meal Type"/>
                                <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="meal_type_id" id="meal_type_id" v-model.number="form.meal_type_id">
                                    <option value="">- Select -</option>
                                    <option :value="meal_type.id" v-for="meal_type in meal_types">{{ meal_type.name }} | {{ meal_type.code }}</option>
                                </select>
                            </div>

                            <div>
                                <InputLabel for="disabled_meats" value="Disabled Meats" />
                                
                                <VueSelect class="bg-white" 
                                :options="meat_types" 
                                append-to-body
                                :reduce="(c) => c" v-model="form.disabled_meats" 
                                multiple
                                />
                                     
                            </div>

                            <div class="p-4 rounded-md bg-gray-50 grid gap-4 border border-gray-100" v-if="!staff.family_id">
                                <Checkbox v-model:checked="form.new_family" label="New Family" />
                                <div v-if="!form.new_family">
                                    <FindFamily :form="form"/>
                                </div>
                            </div>

                            <div class="p-4 rounded-md bg-gray-50 grid gap-4 border border-gray-100" v-if="!staff.user">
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
                            :cancel_href="route('staff.index')" 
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
