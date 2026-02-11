<script setup>
import { onMounted, ref } from 'vue';

const props = defineProps({
    modelValue: String,
    buildDbMethod: {
        type: Function,
        default: null
    }
});

const emit = defineEmits(['update:modelValue']);

const input = ref(null);
const suggestions = ref([]);
const searchDB = ref([]);
const showSuggestions = ref(false);
const highlightedIndex = ref(-1); // Tracks which item is highlighted via keyboard
let debounceTimeout = null;

onMounted(async() => {
    if(searchDB.value.length === 0)
        searchDB.value = await props.buildDbMethod();
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

const fetchSuggestions = async (query) => {
    if(searchDB.value.length === 0)
        searchDB.value = await props.buildDbMethod();
    
    return searchDB.value.filter(item => item.toLowerCase().includes(query.toLowerCase()));
};

const handleInput = (event) => {
    const value = event.target.value;

    if (!props.buildDBMethod) return;

    clearTimeout(debounceTimeout);
    highlightedIndex.value = -1; // Reset highlight on new input

    if (value.length < 1) {
        suggestions.value = [];
        showSuggestions.value = false;
        return;
    }

    debounceTimeout = setTimeout(async () => {
        const results = await fetchSuggestions(value);
        suggestions.value = results.slice(0, 5);
        showSuggestions.value = suggestions.value.length > 0;
    }, 500);
};

const selectSuggestion = (suggestion) => {
    if (!suggestion) return;
    emit('update:modelValue', suggestion);
    showSuggestions.value = false;
    suggestions.value = [];
    highlightedIndex.value = -1;
};

// Keyboard Navigation Logic
const onKeyDown = (e) => {
    if (!showSuggestions.value) return;

    switch (e.key) {
        case 'ArrowDown':
            e.preventDefault();
            highlightedIndex.value = (highlightedIndex.value + 1) % suggestions.value.length;
            break;
        case 'ArrowUp':
            e.preventDefault();
            highlightedIndex.value = (highlightedIndex.value - 1 + suggestions.value.length) % suggestions.value.length;
            break;
        case 'Enter':
            if (highlightedIndex.value >= 0) {
                e.preventDefault();
                selectSuggestion(suggestions.value[highlightedIndex.value]);
            }
            break;
        case 'Escape':
            showSuggestions.value = false;
            break;
    }
};

const closeSuggestions = () => {
    // Small delay to allow mousedown selection to finish
    setTimeout(() => { 
        showSuggestions.value = false; 
        highlightedIndex.value = -1;
    }, 200);
};

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <div class="relative inline-block w-full">
        <input
            ref="input"
            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
            :value="modelValue"
            @input="handleInput"
            @keydown="onKeyDown"
            @blur="closeSuggestions"
            autocomplete="off"
        >

        <ul v-if="showSuggestions" 
            class="absolute z-50 mt-1 w-full bg-white border border-gray-300 rounded-md shadow-lg overflow-hidden max-h-60 overflow-y-auto">
            <li 
                v-for="(suggestion, index) in suggestions" 
                :key="index"
                @mousedown="selectSuggestion(suggestion)"
                @mouseover="highlightedIndex = index"
                :class="[
                    'px-4 py-2 cursor-pointer text-sm transition-colors',
                    highlightedIndex === index ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-indigo-50'
                ]"
            >
                {{ suggestion }}
            </li>
        </ul>
    </div>
</template>