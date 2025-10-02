<script setup>
    import { ref } from 'vue';
    import { useForm } from '@inertiajs/vue3';
    import Modal from '@/Components/Modal.vue';
import { TrashIcon } from '@heroicons/vue/24/outline';

    const props = defineProps({
        heading: String,
        href: String,
        permission: Number,
        admin: Boolean,
        block: Boolean = false,
    });

    const canDelete = props.block ? false : props.admin ? true : props.permission >= 4

    const modal = ref(null)

    const form = useForm({});
    let status = ref('')
    const submit = () => {
        if(props.href !== undefined)
        {
            form.delete(props.href, {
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
        }
    };
</script> 

<template>
    <Modal ref="modal" :processing="form.processing" :message="status" button_classes="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" v-if="canDelete">
        <template v-slot:button>
            <TrashIcon class="h-4 w-4 text-white"/>
        </template>
        <template v-slot:header>
           {{ heading }}
        </template>
        
        <form @submit.prevent="submit">
            <p>Are you sure you want to delete this?</p>
        </form>

        <template v-slot:submit_button>
            <button class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
            :class="{ 'opacity-25': form.processing }" :disabled="form.processing" @click.prevent="submit"
            >
                Confirm
            </button>
        </template>
    </Modal>
</template>
