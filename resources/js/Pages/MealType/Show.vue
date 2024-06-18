<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import {formatCentsToPesos} from '@/helpers/currency'

const props = defineProps({
    meal_type: Object,
});

const breadcrumbs = [
    {
        label: 'Meal Types',
        href: route('meal_type.index')
    },
    {
        label: `${props.meal_type.name}`,
        href: ''
    }
]

</script>

<template>
    <Head title="Meal Type - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ meal_type.name }}
                <Link :href="route('meal_type.edit', meal_type.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Name</h3>
                            <p>{{ meal_type.name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Code</h3>
                            <p>{{ meal_type.code }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Price</h3>
                            <p> {{ formatCentsToPesos(meal_type.price)  }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Cost</h3>
                            <p> {{ formatCentsToPesos(meal_type.cost)  }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </AuthenticatedLayout>
</template>
