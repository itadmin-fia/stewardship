<script setup>
import InputLabel from './InputLabel.vue';
import TextInput from './TextInput.vue';
import InputError from './InputError.vue'


defineProps({
    form: Object
});

</script>

<template>
    <div class="flex flex-col md:flex-row gap-4" >        
        <div class="flex-1">
            <InputLabel for="mobile" value="Mobile" />

            <TextInput
                id="mobile"
                name="mobile"
                type="tel"
                class="mt-1 block w-full"
                :class="{'input-error': form.errors.mobile}"
                v-model="form.mobile"
                autocomplete="tel-national"
            />

            <InputError class="mt-2" :message="form.errors.mobile" />
        </div>
        
        <div class="flex-1">
            <InputLabel for="phone" value="Phone" />

            <TextInput
                id="phone"
                name="phone"
                type="tel"
                class="mt-1 block w-full"
                :class="{'input-error': form.errors.phone}"
                v-model="form.phone"
                autocomplete="tel-national"
            />

            <InputError class="mt-2" :message="form.errors.phone" />
        </div>
        
    </div>
</template>
