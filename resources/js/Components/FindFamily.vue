<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import throttle from 'lodash/throttle'
import axios from 'axios';

    const props = defineProps({
        form: Object,
    });
    const findingFamily = ref(false)

    let family = ref('')
    let families = ref([])

    watch(family, throttle((value) => {
        if(value != families.value?.[0]?.name)
        {
            refreshFamilyList()
        }
    }, 300))

    watch(
        () => props.form.family_id, 
        (family_id) => {
        if(family_id) {
            family.value = families.value?.find(d => d.id == family_id)?.name ?? ''
        }
    })

    const refreshFamilyList = () => {
        if(!family.value) {
            return
        }
        findingFamily.value = true
        axios.post(route('family.list'), {
            name: family.value,
        }).then((response) => {
            findingFamily.value = false
            families.value = response.data.items
            if(families.value.length <= 1) {
                props.form.family_id = families.value[0]?.id
            }
        })
        .catch(error => {
            console.error(error)
            findingFamily.value = false
        })
    }
    
</script>

<template>
    
    <div>
        <div class="grid gap-4">
            <div>
                <InputLabel for="family" value="Search for Family by Name" />

                <TextInput
                    id="family"
                    name="family" 
                    type="text"
                    class="mt-1 block w-full"
                    placeholder="Search"
                    v-model="family"
                />
            </div>
        </div>
        <div class="grid place-content-center pt-4" v-if="findingFamily">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
        <div class="grid mt-2" v-show="families.length && !findingFamily">
            <select id="families" dusk="family-list" :size="families.length" v-model="form.family_id" class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm overflow-hidden">
                <option :value="family.id" v-for="family in families">{{ family.name }} {{ family.code ? ` | ${family.code}` : '' }}</option>
            </select>
        </div>

        <InputError class="mt-2" :message="form.errors.family_id" />
    </div>

</template>
