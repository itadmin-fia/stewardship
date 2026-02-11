<script setup>
import { onMounted, ref } from 'vue';

const props = defineProps({
    table: Object,
    buildDbMethod: {
        type: Function,
        default: null
    }
});

const emit = defineEmits(['refresh'])

const search = ref('');
const input = ref(null);
const suggestions = ref([]);
const searchDB = ref([]);
const showSuggestions = ref(false);
const highlightedIndex = ref(-1); // Tracks which item is highlighted via keyboard
let debounceTimeout = null;

onMounted(async() => {
    if(searchDB.value.length === 0)
        searchDB.value = await props.buildDbMethod();
    input.value.focus();
});

const fetchSuggestions = async (query) => {
    if(searchDB.value.length === 0)
        searchDB.value = await props.buildDbMethod();
    const $search = query.toLowerCase();
    
    return searchDB.value.filter(item => item.text.toLowerCase().includes($search));
};

const handleInput = (event) => {
    const value = event.target.value;

    if (!props.buildDbMethod) return;

    clearTimeout(debounceTimeout);
    highlightedIndex.value = -1; // Reset highlight on new input

    if (value.length < 1) {
        suggestions.value = [];
        showSuggestions.value = false;
        return;
    }

    debounceTimeout = setTimeout(async () => {
        search.value = value;
        const results = await fetchSuggestions(value);
        suggestions.value = results.slice(0, 5);
        showSuggestions.value = suggestions.value.length > 0;
    }, 500);
};

const selectSuggestion = (suggestion) => {
    if (!suggestion) return;
    props.table.filters.search = suggestion.text;
    props.table.filters.field = suggestion.field;
    props.table.filters.id = suggestion.id;
    search.value = suggestion.text;
    emit('refresh');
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
</script>

<template>
    <div class="p-4 flex">
        <label class="block font-bold inline-flex items-center text-primary-900">
            <span>Search: </span>
        </label>
        <div class="relative inline-block w-full p-4">
            <input
                ref="input"
                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"
                :value="search"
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
                        'px-4 py-2 cursor-pointer text-sm transition-colors flex',
                        highlightedIndex === index ? 'bg-indigo-200' : 'text-gray-700 hover:bg-indigo-50'
                    ]"
                >
                    {{ suggestion.text }}&nbsp;&nbsp;<p class="bg-gray-500 text-white font-bold px-4 overflow-hidden">{{ suggestion.field }}</p>
                </li>
            </ul>
        </div>
    </div>
</template>