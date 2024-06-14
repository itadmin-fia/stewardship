<script setup>
import InputLabel from './InputLabel.vue';
import InputError from './InputError.vue'

defineProps({
    name: String,
    firstName: String,
    lastName: String,
    firstNameError: String,
    lastNameError: String,
    nameError: String,
});

defineEmits(['update:name', 'update:firstName', 'update:lastName'])

</script>

<template>   
    <div v-if="name !== undefined">
        <InputLabel for="name" value="Name" />

        <input
            type="text"
            class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
            :value="name"
            @input="$emit('update:name', ($event.target).value)"
        />

        <InputError class="mt-2" :message="nameError" />
    </div>
    
    <div class="flex flex-col md:flex-row gap-4">
                                
        <div class="flex-1">
            <InputLabel for="first_name" value="First Name" />
            <input
                type="text"
                class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                :value="firstName"
                @input="$emit('update:firstName', ($event.target).value)"
            />

            <InputError class="mt-2" :message="firstNameError" />
        </div>

        <div class="flex-1">
            <InputLabel for="last_name" value="Last Name" />
            <input
                type="text"
                class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                :value="lastName"
                @input="$emit('update:lastName', ($event.target).value)"
            />

            <InputError class="mt-2" :message="lastNameError" />
        </div>
        
    </div>
</template>
