<script setup>
import {formatCentsToPesos} from '@/helpers/currency'

const props = defineProps({
    total_price: Array
});

</script>


<template>
    <div class="fixed bottom-2 left-2 bg-white p-4 rounded-md shadow-lg z-50 text-xs">
        <div class="menu_order_summary items-end mb-2 border-b border-primary-100">
            <span class="font-bold">Name</span>
            <span class="font-bold text-right">Meal Count</span>
            <span class="font-bold text-right">Credits</span>
            <span class="font-bold text-right">Price</span>
        </div>
        <div v-for="(item, name) in total_price" class="menu_order_summary" :class="{'border-t-2 border-primary-900 pt-1': name == 'total'}">
            <span class="capitalize">{{ name.replaceAll('_', ' ') }}</span>
            <span class="text-right">{{ item.meal_count }}</span>
            <span class="text-right">{{ item.credits ? formatCentsToPesos(item.credits) : '' }}</span>
            <span class="font-bold text-primary-600 text-right" v-if="item.credits">
                <span class="line-through text-red-600">{{ formatCentsToPesos(item.price) }}</span>
                <span class="ml-1">{{ formatCentsToPesos(Math.max((item.price - item.credits), 0)) }}</span>
            </span>
            <span class="font-bold text-primary-600 text-right" v-else>
                {{ formatCentsToPesos(item.price) }}
            </span>
        </div>
    </div>
</template>
<style>
.menu_order_summary {
    display: grid;
    gap: 1rem;
    grid-template-columns: 6rem 2rem 2rem 8.5rem;
}
</style>