<script setup>
    import { ref, watch } from 'vue';
    import { useForm } from '@inertiajs/vue3';
    import Modal from '@/Components/Modal.vue';
    import { TrashIcon } from '@heroicons/vue/24/outline';
    import TextInput from './TextInput.vue';

    const props = defineProps({
        heading: String,
        href: String,
        permission: Number,
        admin: Boolean,
        block: {
            type: Boolean,
            default: false
        },
        confirm: String,
        message: String,
        tooltip: {
            type: String,
            default: 'Delete Record'
        },
        compact: {
            type: Boolean,
            default: false
        }
    });

    const dconfirm = props.confirm != undefined ? props.confirm : '';
    const showMessage = props.message != undefined ? props.message : 'Are you sure you want to delete this?';
    const canDelete = ref(props.block ? false : props.admin ? true : props.permission >= 4);

    const chk_delete = () => {
        return props.block ? false : props.admin ? true : props.permission >= 4;
    }

    // Watch for changes to the budget/amounts
    watch(() => props.block, () => {
        canDelete.value = chk_delete();
    });   

    const modal = ref(null)

    const form = useForm({
        confirm: ''
    });
    let status = ref('')
    const submit = () => {
        if(form.confirm == dconfirm)
        {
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
        }
        else
        {
            status.value = 'Please enter ' + props.confirm + ' to double-confirm deletion. \n\n<b><p style="color:red">This action cannot be undone!</p></b>'
        }
    };
</script> 

<template>
    <Modal ref="modal" :tooltip="props.tooltip" :processing="form.processing" :message="status" 
    :button_classes="[(!compact ? 'px-2 py-1' : 'px-1 py-1'), 'inline-flex items-center bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150']" v-if="canDelete">
        <template v-slot:button>
            <TrashIcon :class="[(!compact ? 'h-5 w-5' : 'h-3 w-3'), 'text-white']"/>
        </template>
        <template v-slot:header>
           {{ heading }}
        </template>
        
        <form @submit.prevent="submit">
            <p class="multiline-text text-left" v-html="showMessage"></p>
            <TextInput
                id="confirm"
                name="confirm"
                type="text"
                class="mt-1 block w-full"
                v-model="form.confirm"
                v-if="dconfirm != ''"
            />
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
