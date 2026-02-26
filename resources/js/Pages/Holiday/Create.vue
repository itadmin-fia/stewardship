<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

// In-house Components
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import FormFooter from '@/Components/FormFooter.vue';
import Checkbox from '@/Components/Checkbox.vue';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import { PlusIcon } from '@heroicons/vue/24/outline';
import { TrashIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    form_input_groups: Array,
    initial_date: String, 
    submit_route: String,
});

const emit = defineEmits(['close']);

// Form initialization
const form = useForm({details: [
    { id: -1, name: '', holiday_date: props.initial_date, is_non_working: false, is_working: false, is_recurring: false },
    { id: -2, name: '', holiday_date: props.initial_date, is_non_working: false, is_working: false, is_recurring: false },
    { id: -3, name: '', holiday_date: props.initial_date, is_non_working: false, is_working: false, is_recurring: false },
]});

let status = ref('')

const addDetail = (event) =>
{
    event.preventDefault();
    var cnt = form.details.length+1;
    form.details.push({id: (cnt * -1), name: '', holiday_date: props.initial_date, is_non_working: false, is_working: false, is_recurring: false});    
}

const removeDetail = (detail_id, event) =>
{
    event.preventDefault();
    form.details = form.details.filter(p => p.id !== detail_id);
    
    var $cnt = 0;
    for(let i = 0; i < form.details.length; i++)
    {
        if(form.details[i].id < 0)
        {
            form.details[i].id = ($cnt+1) * -1;
            $cnt++;
        }            
    }
}

const submit = () => {
    for(let i = 0; i < form.details.length; i++)
    {
        if(form.details[i].is_working === true && form.details[i].is_non_working === true)
            form.details[i].is_working = false;
    }
    
    form.post(props.submit_route, {
        preserveScroll: true,
        onSuccess: () => {
            emit('close');
        },
        onError: () => {
            status.value = `Please correct the errors and try again`;
        }
    });
};
</script>

<template>
    <Head title="Add Holiday" />

    <div class="w-full mx-auto animate-in fade-in zoom-in duration-200" style="max-width: 1020px;">
       
        <div class="py-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right">
                        Add New Holiday
                    </h2>
                    <button @click="emit('close')" class="text-gray-400 hover:text-gray-600 transition">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="submit" class="grid gap-6">
                    <Table :loading="loading" :columns="5" :items_length="form.details.length" :min_width="950">
                        <template v-slot:head>
                            <tr class="border-b-2 border-gray-800">
                                <TH heading="" width="w-14">Holiday</TH>
                                <TH heading="" width="w-8">Date</TH>                                        
                                <TH heading="" width="w-6">Special Non-Working</TH>
                                <TH heading="" width="w-6">Special Working</TH>
                                <TH heading="" width="w-6">Annual</TH>
                                <TH heading="" width="w-4" class="text-right">
                                    <button id="btn_add_detail" @click.prevent="addDetail($event)" class="inline-flex items-center px-4 py-2 bg-green-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        <PlusIcon class="h-5 w-5 text-white"/>
                                    </button>
                                </TH>
                            </tr>
                        </template>

                        <tr class="border-b border-gray-200" v-for="holiday_detail in form.details" :key="index">
                            <td class="p-2 text-left">
                                <TextInput :id="holiday_detail.id + '_name'" :name="holiday_detail.id + '_name'" type="text" class="mt-1 block w-full"
                                    v-model="holiday_detail.name" maxlength="30" required 
                                    :aria-label="'The name to show on the calendar when displaying this holiday.'" 
                                    :title="'The name to show on the calendar when displaying this holiday.'" />

                                <InputError class="mt-2" :message="form.errors['details.' + index + '.name']" />
                            </td>   
                            <td class="p-2 text-left">
                                <TextInput :id="holiday_detail.id + '_holiday_date'" :name="holiday_detail.id + '_holiday_date'" type="date" class="mt-1 block w-full"
                                    v-model="holiday_detail.holiday_date" required 
                                    aria-label="The date that this holiday occurs on." 
                                    title="The date that this holiday occurs on." />
                                <InputError class="mt-2" :message="form.errors['details.' + index + '.holiday_date']" />
                            </td>                                                               
                            <td class="p-2 text-left">
                                <Checkbox 
                                    :id="holiday_detail.id + '_is_non_working'" 
                                    :name="holiday_detail.id + '_is_non_working'"
                                    aria-label="This holiday is a special non-working holiday, requiring extra pay if worked."
                                    title="This holiday is a special non-working holiday, requiring extra pay if worked."
                                    v-model:checked="holiday_detail.is_non_working" 
                                    label="" />
                            </td>
                            <td class="p-2 text-left">
                                <Checkbox 
                                    :id="holiday_detail.id + '_is_working'" 
                                    :name="holiday_detail.id + '_is_working'"
                                    aria-label="This holiday is a working holiday."
                                    title="This holiday is a working holiday."
                                    v-model:checked="holiday_detail.is_working" 
                                    label="" />
                            </td>
                            <td class="p-2 text-left">
                                <Checkbox 
                                    :id="holiday_detail.id + '_is_recurring'" 
                                    :name="holiday_detail.id + '_is_recurring'"
                                    aria-label="This holiday will be recognized every year on this date."
                                    title="This holiday will be recognized every year on this date."
                                    v-model:checked="holiday_detail.is_recurring" 
                                    label="" />
                            </td>
                            <td class="p-2 text-right ">
                                <button :id="holiday_detail.id + '_btn_remove_detail'" :name="holiday_detail.id + '_btn_remove_detail'" @click.prevent="removeDetail(holiday_detail.id, $event)" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <TrashIcon class="h-4 w-4 text-white"/>
                                </button>
                            </td>
                        </tr>
                    </Table>

                    <FormFooter 
                        :cancel_href="'#'" 
                        @cancel="emit('close')"
                        :processing="form.processing"
                        primary_label="Create Holiday" 
                        :errors="form.errors" 
                        :status="status" 
                    />
                </form>
            </div>
        </div>
    </div>
</template>