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
    student: Object,
    categories: Array,
});

const form = useForm({
    id: props.student.id,
    first_name: props.student.first_name ?? '',
    last_name: props.student.last_name ?? '',
    student_number: props.student.student_number ?? '',
    category_id: props.student.category_id ?? '',
});

const breadcrumbs = [
    {
        label: 'Students',
        href: route('student.index')
    },
    {
        label: `${props.student.first_name} ${props.student.last_name}`,
        href: route('student.show', props.student.id)
    },
    {
        label: 'Edit',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.put(route('student.update', props.student.id), {
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};
</script>

<template>
    <Head title="Student - Edit" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit a Student</h2>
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
                                <InputLabel for="student_number" value="Student Number" />

                                <TextInput
                                    id="student_number"
                                    name="student_number"
                                    class="mt-1 block w-full"
                                    v-model="form.student_number"
                                    required
                                />

                                <InputError class="mt-2" :message="form.errors.student_number" />
                            </div>

                            <div class="grid">
                                <InputLabel for="category_id" value="Student Category"/>
                                <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="category_id" id="category_id" v-model.number="form.category_id">
                                    <option value="">- Select -</option>
                                    <option :value="category.id" v-for="category in categories">{{ category.name }}</option>
                                </select>
                            </div>


                            <FormFooter 
                            :cancel_href="route('student.index')" 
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
