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
    family: Object,
    types: Array,
});

const form = useForm({
    id: props.family.id,
    name: props.family.name,
    code: props.family.code,
    guardians: props.family.guardians ?? []
});

const breadcrumbs = [
    {
        label: 'Families',
        href: route('family.index')
    },
    {
        label: props.family.name,
        href: route('family.show', props.family.id)
    },
    {
        label: 'Edit',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.put(route('family.update', form.id), {
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};
</script>

<template>
    <Head title="Family - Edit" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit a Family</h2>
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
                                    autofocus
                                    autocomplete="code"
                                />

                                <InputError class="mt-2" :message="form.errors.code" />
                            </div>

                            <FormFooter 
                            :cancel_href="route('family.index')" 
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
