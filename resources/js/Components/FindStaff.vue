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
        form_field: String,
        label: String
    });
    const findingStaff = ref(false)

    let staff = ref('')
    let staff_members = ref([])

    watch(staff, throttle((value) => {
        if(value != staff_members.value?.[0]?.name)
        {
            refreshStaffList()
        }
    }, 300))

    watch(
        () => props.form[props.form_field], 
        (staff_id) => {
        if(staff_id) {
            const selected = staff_members.value?.find(d => d.id == staff_id)
            staff.value = `${(selected?.first_name ?? '')} ${(selected?.last_name ?? '')}`.trim()
        }
    })

    const refreshStaffList = () => {
        if(!staff.value) {
            return
        }
        findingStaff.value = true
        axios.post(route('staff.list'), {
            name: staff.value,
        }).then((response) => {
            findingStaff.value = false
            staff_members.value = response.data.items
            if(staff_members.value.length <= 1) {
                props.form[props.form_field] = staff_members.value[0]?.id
            }
        })
        .catch(error => {
            console.error(error)
            findingStaff.value = false
        })
    }
    
</script>

<template>
    
    <div>
        <div class="grid gap-4">
            <div>
                <InputLabel for="staff" :value="label ?? 'Search for Staff by Name'" />

                <TextInput
                    id="staff"
                    name="staff" 
                    type="text"
                    class="mt-1 block w-full"
                    placeholder="Search"
                    v-model="staff"
                />
            </div>
        </div>
        <div class="grid place-content-center pt-4" v-if="findingStaff">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
        <div class="grid mt-2" v-show="staff_members.length && !findingStaff">
            <select id="staff_members" dusk="staff-list" :size="staff_members.length" v-model="form[form_field]" class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm overflow-hidden">
                <option :value="staff.id" v-for="staff in staff_members">{{ staff.first_name }} {{ staff.last_name }}</option>
            </select>
        </div>

        <InputError class="mt-2" :message="form.errors.staff_id" />
    </div>

</template>
