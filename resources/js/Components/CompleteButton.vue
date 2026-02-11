<script setup>
    import { ref, watch } from 'vue';
    import { useForm } from '@inertiajs/vue3';
    import Modal from '@/Components/Modal.vue';
    import { ClipboardDocumentCheckIcon } from "@heroicons/vue/24/outline"

    const props = defineProps({
        heading: String,
        href: String,
        permission: Number,
        admin: Boolean,
        block: {
            type: Boolean,
            default: false
        },
        message: String
    });

    const showMessage = props.message != undefined ? props.message : 'Completing will set the status to Complete and submit/sync to Xero.';
    const canComplete = ref(props.block ? false : props.admin ? true : props.permission >= 6);

    const complete = () => {
        return props.block ? false : props.admin ? true : props.permission >= 6;
    }

    // Watch for changes to the budget/amounts
    watch(() => props.block, () => {
        canComplete.value = complete();
    });

    const modal = ref(null)

    const form = useForm();
    let status = ref('')
    const submit = () => {
        if(props.href !== undefined)
        {
            form.post(props.href, {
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
    <Modal ref="modal" :processing="form.processing" :message="status" button_classes="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150" v-if="canComplete">
        <template v-slot:button>
            <ClipboardDocumentCheckIcon class="h-4 w-4 text-white"/>
        </template>
        <template v-slot:header>
           {{ heading }}
        </template>
        
        <form @submit.prevent="submit">
            <p class="multiline-text text-left" v-html="showMessage"></p>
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
