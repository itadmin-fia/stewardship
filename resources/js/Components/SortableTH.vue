<script setup>
    import { computed } from 'vue';
    import { ChevronUpDownIcon } from '@heroicons/vue/24/outline';

    const props = defineProps({
        sort_direction: String,
        sort: String,
        heading: String,
        sort_label: String,
        width: String,
    });

    let show_sort = computed(() => props.sort == props.sort_label)
    let rotate = computed(() => props.sort_direction == 'asc')
</script>

<template>
    <th :class="`p-2 text-left ${width}`">
        <div class="flex items-center gap-4">
            <button class="inline-flex items-center border border-transparent bg-white focus:outline-none" @click.prevent="$emit('setSort', sort_label)">
                {{ heading }}
                <span class="w-4">
                    <svg
                        class="ml-2 -mr-0.5 h-4 w-4 "
                        :class="{'rotate-180': rotate}"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 20 20"
                        fill="currentColor"
                        v-if="show_sort"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <ChevronUpDownIcon class="ml-2 -mr-0.5 h-4 w-4 text-gray-400" v-else/>
                </span>
            </button>
            <slot></slot>
        </div>
    </th>
</template>
