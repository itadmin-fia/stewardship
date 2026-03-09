<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextArea from '@/Components/TextArea.vue';
import { ref, nextTick } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { ChatBubbleBottomCenterIcon } from '@heroicons/vue/24/outline';
import axios from 'axios';
import { formatDateTimeTZ } from '@/helpers/dates';

    const props = defineProps({
        permission: Number,
        admin: Boolean,
        block: {
            type: Boolean,
            default: false
        },
        object_type: String,
        object_id: Number,
        comments: Object,
    });

    const canView = props.block ? false : props.admin ? true : props.permission >= 1
    const canCreate = props.block ? false : props.admin ? true : props.permission >= 3

    const page = usePage();

    const form = useForm({
        user_id: page.props.auth.user?.id,
        object_type: props.object_type,
        object_id: props.object_id,
        comment: '',
    });    

    const modal = ref()

    const loading = ref(false)
    const refreshComments = () => {
        loading.value = true;
        axios.get(route('comments.index'), { 
            params: {
                object_type: props.object_type, 
                object_id: props.object_id
            }
        }, {
            preserveState: true
        }).then(res => {
            loading.value = false
            props.comments = res.data.comments
            scrollToBottom();

        }).catch(error => {
            loading.value = false
        });
    }

    const toggleModal = () => {
        if(modal?.value?.open) {
            modal?.value?.classList.add("hide")
            setTimeout(() => modal?.value?.close(), 200)
            
        } else {
            modal?.value?.classList.remove("hide")
            refreshComments();
            modal?.value?.showModal()
        }
    }
    
    let status = ref('')
    const submit = () => {
        loading.value = true;
        form.post(route('comments.store'), {
            preserveScroll: true,
            onSuccess: () => {
                form.reset()
                refreshComments();
            },
            onError: () => {
                status.value = `Please correct the errors and try again`
                loading.value = false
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
</script>

<template>
    <button 
        class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150" v-if="canView"
        @click.prevent="toggleModal()"
    >
        <ChatBubbleBottomCenterIcon class="h-4 w-4 text-white mr-1"/> Comments
    </button>
    <dialog ref="modal" class="p-0 rounded-lg shadow-xl" style="width: 80vw; max-width: 500px;">
        <header class="bg-gray-200 px-8 py-4 text-lg">
            <div class="flex flex-col md:flex-row gap-4">  
                <div class="flex-1"> 
                    Comments
                </div>
                <div class="flex justify-end">
                    <button @click.prevent="toggleModal()" class="inline-flex items-right px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150"
                        :class="{ 'opacity-25': form.processing }" :disabled="form.processing"
                        >x</button>
                </div>
            </div>
        </header>
        <div class="container">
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
            <div id="loader-wrapper" v-if="loading">
                <div id="loader"></div>
            </div>
        </div>
    </dialog>
</template>
<style>

dialog[open] {
    animation: show .3s ease normal;
}
dialog[open]::backdrop {
    animation: showBackdrop .3s ease normal;
}
dialog::backdrop {
    backdrop-filter: blur(2px);
}
dialog.hide {
    animation: hide .3s ease normal;
}
@keyframes show{
    from {
        opacity: 0;
        transform: scale(0);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
@keyframes showBackdrop{
    from {
        backdrop-filter: blur(0px);
    }
    to {
        backdrop-filter: blur(2px);
    }
}
@keyframes hide{
    to {
        opacity: 0;
        transform: scale(0);
    }
}
</style>