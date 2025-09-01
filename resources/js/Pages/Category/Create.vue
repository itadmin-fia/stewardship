<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    types: Array,
});

const form = useForm({
    name: '',
    code: '',
    type: '',
    options: {
        catering_credit: 0,
        maximum_credit: 0,
    }
});

const breadcrumbs = [
    {
        label: 'Administration',
        href: ''
    },
    {
        label: 'Categories',
        href: route('category.index')
    },
    {
        label: 'Create',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.transform(data => ({
        ...data,
        options: data.type == 'staff' ? data.options : {},
    }))
    .post(route('category.store'), {
        onSuccess: () => {
            status.value = `${form.name} successfully created as a category`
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
    <Head title="Category - Create" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create a Category</h2>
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

                            <div>
                                <InputLabel for="code" value="Code" />

                                <TextInput
                                    id="code"
                                    name="code"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.code"
                                    required
                                />

                                <InputError class="mt-2" :message="form.errors.code" />
                            </div>

                            <div class="grid" >
                                <InputLabel for="type" value="Category Type"/>
                                <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm capitalize" name="type" id="" v-model.number="form.type">
                                    <option value="">- Select -</option>
                                    <option :value="category_type" v-for="category_type in types">{{ category_type }}</option>
                                </select>
                            </div>

                            <div class="flex gap-4 flex-col md:flex-row" v-if="form.type == 'staff'">
                                <div class="flex-1">
                                    <InputLabel for="catering_credit" value="Catering Credit (Pesos/day)" />

                                    <TextInput
                                        id="catering_credit"
                                        name="catering_credit"
                                        type="number"
                                        step=".01"
                                        class="mt-1 block w-full"
                                        v-model.number="form.options.catering_credit"
                                        required
                                    />

                                    <InputError class="mt-2" :message="form.errors.options?.catering_credit" />
                                </div>

                                <div class="flex-1">
                                    <InputLabel for="maximum_credit" value="Maximum Credit" />

                                    <TextInput
                                        id="maximum_credit"
                                        name="maximum_credit"
                                        type="number"
                                        step=".01"
                                        class="mt-1 block w-full"
                                        v-model.number="form.options.maximum_credit"
                                        required
                                    />

                                    <InputError class="mt-2" :message="form.errors.options?.maximum_credit" />
                                </div>
                            </div>

                            <FormFooter 
                            :cancel_href="route('category.index')" 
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
