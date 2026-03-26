<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { ref, nextTick, onBeforeMount } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { PaperClipIcon, CloudArrowUpIcon, TrashIcon } from '@heroicons/vue/24/outline';
import axios from 'axios';
import { formatDateTimeTZ } from '@/helpers/dates';

const props = defineProps({
    object_type: String,
    object_id: Number,
    attachments: Object,
});

const page = usePage();

// Permission Constants
const admin = page.props.auth.user.admin;
const permission = page.props.auth.user.role?.permissions?.['attachments'] ?? 0;
const canView = admin ? true : permission >= 1;
const canCreate = admin ? true : permission >= 1;
const canDelete = admin ? true : permission >= 4;    

const form = useForm({
    user_id: page.props.auth.user?.id,
    object_type: props.object_type,
    object_id: props.object_id,
    name: '',
    file: null,
});    

const status = ref('');
const loading = ref(false);
const emit = defineEmits(['handleAttachment']);
const refreshAttachments = () => {
    loading.value = true;
    axios.get(route('attachments.index'), { 
        params: {
            object_type: props.object_type, 
            object_id: props.object_id
        }
    }, {
        preserveScroll: true,
        preserveState: true,
        only: ['flash'],
    }).then(res => {
        status.value = '';
        loading.value = false
        props.attachments = res.data.attachments
        scrollToBottom();
        emit('handleAttachment', { count: props.attachments.data.length });
    }).catch(error => {
        loading.value = false;
    });
}

defineExpose({ refreshAttachments });

const submit = () => {
    status.value = '';

    if (!form.name || !form.file) {
        status.value = "Please provide both a name and a file.";
        return;
    }

    // 3. Size Check (20 MB = 20 * 1024 * 1024 bytes)
    const maxSize = 20 * 1024 * 1024; 
    if (form.file.size > maxSize) {
        status.value = "The selected file is too large. Maximum size is 20 MB.";
        // Optional: Clear the file so they have to pick a new one
        form.file = null;
        document.getElementById('fileInput').value = null;
        return;
    }

    form.post(route('attachments.store'), {
        preserveScroll: true,
        preserveState: true,
        only: ['flash'],
        onSuccess: () => {
            form.reset()
            document.getElementById('fileInput').value = null;
            refreshAttachments();
        },
        onError: () => {
            status.value = `Please correct the errors and try again.`
        }
    });
};

const deleteAttachment = (id) => {
    if (!confirm('Are you sure you want to delete this attachment? This will remove it from Google Drive.')) return;
    
    loading.value = true;
    axios.delete(route('attachments.destroy', id))
        .then(() => refreshAttachments())
        .catch(() => {
            status.value = `One or more errors occurred.`
            loading.value = false
        });
};

function noAttachments(){
    return props.attachments === undefined || props.attachments?.data?.length === 0;
}

const scrollToBottom = async () => {
    await nextTick(); 
    const div = document.getElementById('attachmentsDiv');
    if (div) {
        div.scrollTop = div.scrollHeight;
    }
};

onBeforeMount(() => {
    refreshAttachments();
});
</script>

<template>
    <div class="container" v-if="canView">
        <div class="inline-flex text-primary-500 mb-2">
            <div class="px-2 flex"><PaperClipIcon class="h-5 w-5"/></div>
            <h3 class="font-bold flex">Attachments</h3>
        </div>

        <div style="max-height: 250px; overflow-y: scroll;" id="attachmentsDiv">
            <div v-for="file in attachments?.data" :key="file.id" class="hover:bg-gray-50 transition">
                <div class="px-8 py-1 flex items-center justify-between gap-4"> 
                    <div class="flex-1"> 
                        <h3 class="uppercase text-[10px] font-bold text-primary-500">
                            {{ file.user.first_name }} {{ file.user.last_name }} • {{ formatDateTimeTZ(file.updated_at) }}
                        </h3>
                        <a :href="`https://drive.google.com/file/d/${file.google_file_id}/view`" 
                           target="_blank" 
                           class="text-blue-600 hover:underline font-medium text-sm flex items-center gap-1">
                           {{ file.name }}
                        </a>
                    </div>
                    
                    <button v-if="canDelete"
                            @click="deleteAttachment(file.id)"
                            type="button"
                            class="inline-flex items-center px-2 py-1 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-25"
                            aria-label="Delete Attachment"
                            title="Delete Attachment"
                    >
                        <TrashIcon class="h-5 w-5 text-white" />
                    </button>
                </div>
            </div>
            <div class="px-8 py-2 text-gray-500 italic text-sm" v-if="!loading && noAttachments()">No attachments found.</div>
            <div class="px-8 py-2 text-sm" v-if="loading && noAttachments()">Loading...</div>                
        </div>

        <form @submit.prevent="submit" v-if="canCreate">
            <main class="bg-white px-8 py-2">
                <div class="flex flex-col md:flex-row items-begin gap-4">
                    <div class="flex-1">
                        <InputLabel for="name" value="Attachment Name" />
                        <TextInput
                            id="name"
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full"
                            placeholder="File description..."
                            :disabled="loading"
                        />
                    </div>

                    <div class="flex-1">
                        <InputLabel for="fileInput" value="Choose File" />
                        <input 
                            id="fileInput"
                            type="file" 
                            @input="form.file = $event.target.files[0]"
                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100"
                            :disabled="loading"
                        />
                    </div>

                    <div class="flex items-center gap-2">
                        <button 
                            type="submit"
                            class="inline-flex items-center px-2 py-1 bg-green-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-25" 
                            :disabled="form.processing || loading"
                            aria-label="Upload Attachment"
                            title="Upload Attachment"
                        >
                            <CloudArrowUpIcon class="h-5 w-5 text-white" />
                        </button>
                    </div>
                </div>
                
                <div v-if="status" class="mt-2 text-xs text-red-600 font-bold italic">{{ status }}</div>
                <InputError class="mt-2" :message="form.errors.name" />
                <InputError class="mt-2" :message="form.errors.file" />
            </main>
        </form>
        <div v-if="status" class="font-medium text-sm text-red-600">
            {{ status }}
            <ul class="list-disc list-inside" v-if="errors && Object.keys(errors)">
                <li v-for="error in Object.entries(errors).filter(error => error)"><a :href="`#${error[0]}`">{{ error[1] }}</a></li>
            </ul>
        </div>

        <div id="loader-wrapper" v-if="loading">
            <div id="loader"></div>
        </div>
    </div>
</template>