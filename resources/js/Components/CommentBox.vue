<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextArea from '@/Components/TextArea.vue';
import { ref, nextTick, onBeforeMount } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { ChatBubbleBottomCenterIcon } from '@heroicons/vue/24/outline';
import axios from 'axios';
import { formatDateTimeTZ } from '@/helpers/dates';

    const props = defineProps({
        object_type: String,
        object_id: Number,
        comments: Object,
    });

    const page = usePage();
    const admin = page.props.auth.user.admin;
    const permission = page.props.auth.user.role?.permissions?.['comments'] ?? 0;
    const canView = admin ? true : permission >= 1;
    const canCreate = admin ? true : permission >= 1;

    const form = useForm({
        user_id: page.props.auth.user?.id,
        object_type: props.object_type,
        object_id: props.object_id,
        comment: '',
    });    

    const loading = ref(false)
    const refreshComments = () => {
        loading.value = true;
        axios.get(route('comments.index'), { 
            params: {
                object_type: props.object_type, 
                object_id: props.object_id
            }
        }, {
            preserveState: true,
            preserveScroll: true,
            only: ['flash']
        }).then(res => {
            loading.value = false
            props.comments = res.data.comments
            scrollToBottom();

        }).catch(error => {
            loading.value = false
        });
    }

    defineExpose({
        refreshComments
    });
    
    let status = ref('')
    const submit = () => {
        form.post(route('comments.store'), {
            preserveScroll: true,
            preserveState: true,
            only: ['flash'],
            onSuccess: () => {
                status.value = '';
                form.reset()
                refreshComments();
            },
            onError: () => {
                status.value = `Please correct the errors and try again`
            }
        });
    };

    function noComments(){
        return props.comments === undefined;
    }

    const scrollToBottom = async () => {
        await nextTick(); // Ensure DOM is updated before scrolling
        const div = document.getElementById('commentsDiv');
        if (div) {
        div.scrollTop = div.scrollHeight;
        }
    };

    onBeforeMount(() => {
        refreshComments();
    });
</script>

<template>
    <div class="container" v-if="canView">
        <div class="inline-flex text-primary-500">
            <div class="px-2 flex"><ChatBubbleBottomCenterIcon class="h-5 w-5"/></div>
            <h3 class="font-bold flex">Comments</h3>
        </div>
        <div style="max-height: 250px; overflow-y: scroll;" id="commentsDiv">
            <div v-for="comment in comments?.data" :key="comment.id">
                <div class="px-4 py-2 flex flex-col md:flex-row gap-4">   
                    <div class="flex" v-if="comment.user_id === page.props.auth.user?.id" style="width:20px;">   </div>                           
                    <div class="flex-1"> 
                        <h3 class="uppercase text-xs font-bold text-primary-500">{{ comment.user.first_name }} {{ comment.user.last_name }} {{ formatDateTimeTZ(comment.updated_at) }}</h3>
                        <p>
                            {{ comment.comment }}
                        </p>
                    </div>
                    <div class="flex" v-if="comment.user_id !== page.props.auth.user?.id"  style="width:20px;">   </div>                                           
                </div>
            </div>
            <div class="px-8 py-4" v-if="loading && noComments()">Loading...</div>                
        </div>
        <form @submit.prevent="submit" v-if="canCreate">
            <main class="bg-white px-8 py-4 grid gap-4">
                <div class="grid gap-4">
                    <div class="flex-1">
                        <InputLabel for="comment" value="Comment" />

                        <TextArea
                            id="comment"
                            name="comment"
                            type="text"
                            rows="3"
                            class="mt-1 block w-full"
                            v-model="form.comment"
                            :readonly="loading"
                        />                        
                    </div>   
                    <div class="flex flex-col md:flex-row gap-4">  
                        <div class="flex-1"> 
                            <InputError class="mt-2" :message="form.errors.comment" />
                        </div>
                        <div class="flex justify-end">
                            <button class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            :class="{ 'opacity-25': form.processing }" :disabled="form.processing"
                            >Comment</button>       
                        </div>
                    </div>
                </div>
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