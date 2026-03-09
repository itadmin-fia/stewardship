<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import NameInputs from '@/Components/NameInputs.vue';
import NotificationsSelectionList from '@/Components/NotificationsSelectionList.vue'
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Checkbox from '@/Components/Checkbox.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm } from '@inertiajs/vue3';
import FindFamily from '@/Components/FindFamily.vue';
import { ref } from 'vue';


const props = defineProps({
    roles: Array,
    notifications: Array,
    categories: Array,
    meal_types: Array,
    meat_types: Array,
    currentPage: String,
});

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    role_id: '',
    notifications: [],
    guardian: false,
    staff: false,
    student: false,
    staff_category_id: '',
    student_category_id: '',
    student_number: '',
    guardian_relationship: '',
    password: '',
    new_family: false,
    family_id: '',
    meal_type_id: '',
    disabled_meats: [],
    admin: false,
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
        label: 'Users',
        href: route('user.index', {'page' : props.currentPage})
    },
    {
        label: 'Create',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.post(route('user.store'), {
        onSuccess: () => {
            status.value = `${form.first_name} ${form.last_name} successfully created as a user`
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
    <Head title="User - Create" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create a User</h2>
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
                                <InputLabel for="email" value="Email" />

                                <TextInput
                                    id="email"
                                    name="email"
                                    type="email"
                                    class="mt-1 block w-full"
                                    v-model="form.email"
                                    required
                                    autocomplete="username"
                                />

                                <InputError class="mt-2" :message="form.errors.email" />
                            </div>

                            <div class="flex-1">
                                <InputLabel for="password" value="Password" />

                                <TextInput
                                    id="password"
                                    name="password"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.password"
                                />

                                <InputError class="mt-2" :message="form.errors.password" />
                            </div>

                            <div class="grid">
                                <InputLabel for="role_id" value="Role"/>
                                <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="role_id" id="role_id" v-model.number="form.role_id">
                                    <option :value="null">None</option>
                                    <option :value="role.id" v-for="role in roles">{{ role.name }}</option>
                                </select>
                            </div>

                            <div class="p-4 rounded-md bg-gray-50 grid gap-4 border border-gray-100">
                                <Checkbox v-model:checked="form.new_family" label="New Family" />
                                <div v-if="!form.new_family">
                                    <FindFamily :form="form"/>
                                </div>
                            </div>

                            <div class="p-4 rounded-md bg-gray-50 grid gap-4 border border-gray-100">
                                <Checkbox v-model:checked="form.staff" label="Staff" />
                                <div v-if="form.staff" class="grid gap-4">
                                    <div class="flex gap-4 flex-col md:flex-row" >
                                        <div class="flex-1 grid">
                                            <InputLabel for="category_id" value="Staff Category"/>
                                            <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="category_id" id="category_id" v-model.number="form.staff_category_id">
                                                <option value="">- Select -</option>
                                                <option :value="category.id" v-for="category in categories.filter(c => c.type == 'staff')">{{ category.name }}</option>
                                            </select>
                                            <InputError class="mt-2" :message="form.errors.staff_category_id" />
                                        </div>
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
                                    :reduce="(c) => c" v-model="form.disabled_meats" 
                                    multiple
                                    />
                        
                                </div>
                                </div>
                            </div>

                            <div class="p-4 rounded-md bg-gray-50 grid gap-4 border border-gray-100">
                                <Checkbox v-model:checked="form.student" label="Student" />
                                <div v-if="form.student" class="grid gap-4">
                                    <div class="flex gap-4 flex-col md:flex-row" >
                                        <div class="flex-1">
                                            <InputLabel for="student_number" value="Student Number" />
    
                                            <TextInput
                                                id="student_number"
                                                name="student_number"
                                                type="text"
                                                class="mt-1 block w-full"
                                                v-model="form.student_number"
                                            />
    
                                            <InputError class="mt-2" :message="form.errors.student_number" />
                                        </div>
                                        <div class="flex-1 grid">
                                            <InputLabel for="category_id" value="Student Category"/>
                                            <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="category_id" id="category_id" v-model.number="form.student_category_id">
                                                <option value="">- Select -</option>
                                                <option :value="category.id" v-for="category in categories.filter(c => c.type == 'student')">{{ category.name }}</option>
                                            </select>
                                            <InputError class="mt-2" :message="form.errors.student_category_id" />
                                        </div>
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
                                        :reduce="(c) => c" v-model="form.disabled_meats" 
                                        multiple
                                        />
                            
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 rounded-md bg-gray-50 grid gap-4 border border-gray-100">
                                <Checkbox v-model:checked="form.guardian" label="Guardian" />
                                <div class="flex gap-4 flex-col md:flex-row" v-if="form.guardian">
                                    <div class="flex-1">
                                        <InputLabel for="guardian_relationship" value="Guardian Relationship" />

                                        <TextInput
                                            id="guardian_relationship"
                                            name="guardian_relationship"
                                            type="text"
                                            class="mt-1 block w-full"
                                            v-model="form.guardian_relationship"
                                        />

                                        <InputError class="mt-2" :message="form.errors.guardian_relationship" />
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 rounded-md bg-gray-50 grid gap-4 border border-gray-100" v-if="$page.props.auth.user.admin">
                                <Checkbox v-model:checked="form.admin" label="Super Admin" />
                            </div>

                            <NotificationsSelectionList :notifications="notifications" :form="form" v-if="notifications?.length"/>

                            <FormFooter 
                            :cancel_href="route('user.index', {'page' : props.currentPage})" 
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
