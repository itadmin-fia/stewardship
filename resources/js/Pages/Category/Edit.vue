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
    category: Object,
    types: Array,
});

const form = useForm({
    name: props.category.name,
    code: props.category.code,
    type: props.category.type,
    options: props.category.options ?? (props.category.type == 'staff' ? {
        catering_credit: 0,
        maximum_credit: 0,
    } : {})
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
        label: props.category.name,
        href: route('category.show', props.category.id)
    },
    {
        label: 'Edit',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.put(route('category.update', props.category.id), {
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};
</script>

<template>
    <Head title="Category - Edit" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit a Category</h2>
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
