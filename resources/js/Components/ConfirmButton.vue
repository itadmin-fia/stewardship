<script setup>
    import { ref, watch, computed, defineAsyncComponent } from 'vue';
    import { useForm } from '@inertiajs/vue3';
    import Modal from '@/Components/Modal.vue';
    // Explicitly import only the icons you actually use in the app
    import { 
        ClipboardDocumentCheckIcon, 
        ArchiveBoxArrowDownIcon, 
    } from "@heroicons/vue/24/outline";

    const iconMap = {
        ClipboardDocumentCheckIcon,
        ArchiveBoxArrowDownIcon,
    };

    const props = defineProps({
        heading: String,
        href: String,
        show: {
            type: Boolean,
            default: true
        },        
        message: {
            type: String,
            default: 'Please confirm this action to proceed.'
        },
        button_classes: {
            type: String,
            default: 'bg-green-600 hover:bg-green-500 active:bg-green-700 focus:ring-green-500'
        },
        confirm_label: {
            type: String,
            default: 'Confirm'
        },
        icon: {
            type: String,
            default: 'ClipboardDocumentCheckIcon'
        },
        tooltip: {
            type: String,
            default: 'Execute'
        }
    });

    const IconComponent = computed(() => {
        return iconMap[props.icon] || iconMap.ClipboardDocumentCheckIcon;
    });

    const modal = ref(null);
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
    <Modal ref="modal" :tooltip="props.tooltip" :processing="form.processing" :message="status" :button_classes="[props.button_classes, 'inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150']" v-if="props.show">
        <template v-slot:button>
            <component :is="IconComponent" class="h-4 w-4 text-white"/>
        </template>
        <template v-slot:header>
           {{ props.heading }}
        </template>
        
        <form @submit.prevent="submit">
            <p class="multiline-text text-left" v-html="props.message"></p>
        </form>

        <template v-slot:submit_button>
            <button :class="[(form.processing ? 'opacity-25' : ''), props.button_classes, 'inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150']"
                :disabled="form.processing" @click.prevent="submit">
                {{ props.confirm_label }}
            </button>
        </template>
    </Modal>
</template>
