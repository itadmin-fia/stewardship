<script setup>
    import { ref, watch } from 'vue';
    import { useForm } from '@inertiajs/vue3';
    import Modal from '@/Components/Modal.vue';
    import { formatDateRange } from '@/helpers/dates'
    import InputLabel from '@/Components/InputLabel.vue'
    import { PaperAirplaneIcon } from '@heroicons/vue/24/outline';
    import dayjs from 'dayjs'

    const props = defineProps({
        heading: String,
        menu: Object,
    });
    const today = dayjs().startOf('day')
    const minDate =   dayjs(new Date(props.menu.starts_at)).startOf('day').unix() < today.unix() ? today : dayjs(new Date(props.menu.starts_at))
    const maxDate = dayjs(new Date(props.menu.ends_at)).add(1, 'day')

    let menu_date = ref([dayjs(minDate), dayjs(new Date(props.menu.ends_at))])
    watch(menu_date, () => {
        form.starts_at = menu_date?.value?.[0]
        form.ends_at = menu_date?.value?.[1]
    })

    const form = useForm({
        starts_at: dayjs(minDate),
        ends_at: dayjs(new Date(props.menu.ends_at)),
    });
    const modal = ref(null)

    let status = ref('')
    const submit = () => {
        form.transform((data) => ({
            starts_at: dayjs(new Date(data.starts_at)).format('YYYY-MM-DD'),
            ends_at: dayjs(new Date(data.ends_at)).add(1, 'day').format('YYYY-MM-DD'),
        }))
        .post(route('menu.caterer.notification', props.menu.id), {
            onSuccess: () => {
                if(modal.value)
                {
                    modal.value.toggleModal()
                }
            },
            onError: () => {
                status.value = `Please correct the errors and try again`
            }
        });
    };
</script> 

<template>
    <Modal ref="modal" :processing="form.processing" :message="status" button_classes="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
        <template v-slot:button>
            <PaperAirplaneIcon class="h-5 w-5 text-white mr-2"/> Notifiy Caterer
        </template>
        <template v-slot:header>
           {{ heading }}
        </template>
        
        <form @submit.prevent="submit" class="min-h-64">
            <div class="flex-1">
                <InputLabel for="menu_date" value="Notification Date Range" class="mb-1" />
                <VueDatePicker teleport-center  range v-model="menu_date" :format="formatDateRange" input-class-name="input" id="menu_date" :min-date="minDate" :max-date="maxDate" />
            </div>
        </form>

        <template v-slot:submit_button>
            <button class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150"
            :class="{ 'opacity-25': form.processing }" :disabled="form.processing" @click.prevent="submit"
            >
                Confirm
            </button>
        </template>
    </Modal>
</template>
