<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import FormInputs from './Partials/FormInputs.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    form_input_groups: Array,
    form_data: Object,
    breadcrumbs: Array,
    submit_route: String,
    cancel_route: String,
    record_type: String
});

const form = useForm(
    props.form_input_groups.reduce((carry, input_group) => {
        carry = input_group.inputs.reduce((ig_carry, input) => {
            ig_carry[input.name] = input.default
        return ig_carry
        }, carry)
        return carry
    }, {})
);

const breadcrumbs = [
    ...props.breadcrumbs,
    {
        label: 'Create',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.post(props.submit_route, {
        onSuccess: () => {
            status.value = `Record successfully created`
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
    <Head :title="`${record_type} - Create`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create {{ record_type }}</h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                        
                        
                        <form @submit.prevent="submit" class="grid gap-4">

                            <FormInputs 
                            :form="form"
                            :form_data="form_data"
                            :form_input_groups="form_input_groups"
                            />

                            <FormFooter 
                            :cancel_href="cancel_route" 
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
