<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import NameInputs from '@/Components/NameInputs.vue';
import NotificationsSelectionList from '@/Components/NotificationsSelectionList.vue'
import Checkbox from '@/Components/Checkbox.vue'
import { ref, watch } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import throttle from 'lodash/throttle'
import { ChatBubbleBottomCenterIcon } from '@heroicons/vue/24/outline';
import axios from 'axios';

    const props = defineProps({
        object_type: String,
        object_id: Number,
        comments: Object,
    });

    const page = usePage();

    const form = useForm({
        user_id: page.props.auth.user?.id,
        object_type: props.object_type,
        object_id: props.object_id,
        comment: '',
    });    

    const modal = ref()

    const toggleModal = () => {
        if(modal?.value?.open) {
            modal?.value?.classList.add("hide")
            setTimeout(() => modal?.value?.close(), 200)
            
        } else {
            modal?.value?.classList.remove("hide")
            modal?.value?.showModal()
        }
    }

    const loading = ref(false)
    const refreshComments = () => {
        loading.value = true
        router.get(route('comments.index'), { 
            only: ['comments'],
            object_type: props.object_type, 
            object_id: props.object_id, 
        }, {
            preserveState: true,
            onSuccess: () => {
                loading.value = false
            },
            onError: () => {
                loading.value = false
            }
        })
    }
    
    let status = ref('')
    const submit = () => {
        form.post(route('comments.store'), {
            preserveScroll: true,
            onSuccess: () => {
                form.reset()
                refreshComments();
            },
            onError: () => {
                status.value = `Please correct the errors and try again`
            }
        });
    };
</script>

<template>
    <button
        class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150"
        @click.prevent="toggleModal()"
    >
        <ChatBubbleBottomCenterIcon class="h-4 w-4 text-white mr-1"/> Comments
    </button>
    <dialog ref="modal" class="p-0 rounded-lg shadow-xl">
        <header class="bg-gray-200 px-8 py-4 text-lg">
            Comments
        </header>
        <div>
            <div v-for="comment in comments.data" :key="comment.id">
                <div class="flex flex-col md:flex-row gap-4">   
                    <div class="flex-1" v-if="comment.user_id === page.props.auth.user?.id">   </div>                           
                    <div class="flex-1"> 
                        <h3 class="uppercase text-xs font-bold text-primary-500">{{ comment.user.first_name }} {{ comment.user.last_name }} {{ comment.updated_at }}</h3>
                        <p>
                            {{ comment.comment }}
                        </p>
                    </div>
                    <div class="flex-1" v-if="comment.user_id !== page.props.auth.user?.id">   </div>                                           
                </div>
            </div>
        </div>
        <form @submit.prevent="submit">
            <header class="bg-gray-200 px-8 py-4 text-lg">
                Add Comment
            </header>
            <main class="bg-white px-8 py-12 grid gap-4">
                <div class="grid gap-4">
                    <div class="flex-1">
                        <InputLabel for="comment" value="Comment" />

                        <TextInput
                            id="comment"
                            name="comment"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.comment"
                        />

                        <InputError class="mt-2" :message="form.errors.comment" />
                    </div>                
                </div>

            </main>
            <footer class="bg-gray-200 flex justify-end gap-4 px-8 py-4">
                <button class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150"
                :class="{ 'opacity-25': form.processing }" :disabled="form.processing"
                >Comment</button>
                <div v-if="status" class="text-sm text-white text-center">
                    {{ status }}
                </div>
            </footer>
        </form>
        <button @click.prevent="toggleModal()" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150"
            :class="{ 'opacity-25': form.processing }" :disabled="form.processing"
            >Close</button>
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