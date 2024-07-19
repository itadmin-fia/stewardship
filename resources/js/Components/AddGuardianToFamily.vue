<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import NameInputs from '@/Components/NameInputs.vue';
import NotificationsSelectionList from '@/Components/NotificationsSelectionList.vue'
import Checkbox from '@/Components/Checkbox.vue'
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import throttle from 'lodash/throttle'
import { PlusIcon } from '@heroicons/vue/24/outline';
import axios from 'axios';

    const props = defineProps({
        family: Object,
        notifications: Array,
    });

    const form = useForm({
        guardian_id: null,
        new_guardian: true,
        first_name: '',
        last_name: '',
        user: false,
        email: '',
        relationship: '',
        password: '',
        notifications: [],
    });

    const modal = ref()
    const findingGuardians = ref(false)

    const toggleModal = () => {
        if(modal?.value?.open) {
            modal?.value?.classList.add("hide")
            setTimeout(() => modal?.value?.close(), 200)
            
        } else {
            modal?.value?.classList.remove("hide")
            modal?.value?.showModal()
        }
    }

    let guardian = ref('')
    let guardians = ref([])

    watch(guardian, throttle((value) => {
        if(value != guardians.value?.[0]?.name)
        {
            refreshGuardianList()
        }
    }, 300))

    watch(
        () => form.guardian_id, 
        (guardian_id) => {
        if(guardian_id) {
            guardian.value = guardians.value?.find(d => d.id == guardian_id)?.name ?? ''
        }
    })

    const refreshGuardianList = () => {
        if(!guardian.value) {
            return
        }
        findingGuardians.value = true
        axios.post(route('guardian.list'), {
            name: guardian.value,
        }).then((response) => {
            findingGuardians.value = false
            guardians.value = response.data.items
            if(guardians.value.length <= 1) {
                form.guardian_id = guardians.value[0]?.id
            }
        })
        .catch(error => {
            console.error(error)
            findingGuardians.value = false
        })
    }

    
    let status = ref('')
    const submit = () => {
        form.post(route('family.guardian.store', props.family.id), {
            preserveScroll: true,
            onSuccess: () => {
                form.reset()
                toggleModal()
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
        <PlusIcon class="h-4 w-4 text-white mr-1"/> Guardian
    </button>
    <dialog ref="modal" class="p-0 rounded-lg shadow-xl">
        <form @submit.prevent="submit">
            <header class="bg-gray-200 px-8 py-4 text-lg">
                Add Guardian
            </header>
            <main class="bg-white px-8 py-12 grid gap-4">
                <div>
                    <Checkbox v-model:checked="form.new_guardian" label="Create New Guardian" />
                </div>
                <div class="grid gap-4" v-if="form.new_guardian">
                    <NameInputs 
                    :name="undefined"
                    v-model:first-name="form.first_name" 
                    v-model:last-name="form.last_name" 
                    :first-name-error="form.errors.first_name" 
                    :last-name-error="form.errors.last_name" 
                    name-error=""
                    />

                    <div class="flex-1">
                        <InputLabel for="relationship" value="Relationship" />

                        <TextInput
                            id="relationship"
                            name="relationship"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.relationship"
                        />

                        <InputError class="mt-2" :message="form.errors.relationship" />
                    </div>

                    <div class="p-4 rounded-md bg-gray-50 grid gap-4 border border-gray-100">
                        <Checkbox v-model:checked="form.user" label="User" />
                        <div class="flex gap-4 flex-col" v-if="form.user">
                            <div class="flex-1">
                                <InputLabel for="email" value="Email" />

                                <TextInput
                                    id="email"
                                    name="email"
                                    type="email"
                                    class="mt-1 block w-full"
                                    v-model="form.email"
                                />

                                <InputError class="mt-2" :message="form.errors.email" />
                            </div>
                            <div class="flex-1">
                                <InputLabel for="password" value="Password" />

                                <TextInput
                                    id="password"
                                    name="password"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.password"
                                />

                                <InputError class="mt-2" :message="form.errors.password" />
                            </div>
                            <NotificationsSelectionList :notifications="notifications" :form="form" v-if="notifications?.length"/>
                        </div>
                    </div>
                
                </div>
                <div v-else>
                    <div class="grid gap-4">
                        <div>
                            <InputLabel for="guardian" value="Guardian Search by Name" />
        
                            <TextInput
                                id="guardian"
                                name="guardian" 
                                type="text"
                                class="mt-1 block w-full"
                                placeholder="Search"
                                v-model="guardian"
                            />
                        </div>
                    </div>
                    <div class="grid place-content-center pt-4" v-if="findingGuardians">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    <div class="grid mt-2" v-show="guardians.length && !findingGuardians">
                        <select id="guardians" dusk="guardian-list" :size="guardians.length" v-model="form.guardian_id" class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm overflow-hidden">
                            <option :value="guardian.id" v-for="guardian in guardians">{{ guardian.first_name }} {{ guardian.last_name }}</option>
                        </select>
                    </div>
        
                    <InputError class="mt-2" :message="form.errors.guardian_id" />
                </div>
            </main>
            <footer class="bg-gray-200 flex justify-end gap-4 px-8 py-4">
                <button @click.prevent="toggleModal()" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150"
                :class="{ 'opacity-25': form.processing }" :disabled="form.processing"
                >Close</button>
                <button class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150"
                :class="{ 'opacity-25': form.processing }" :disabled="form.processing"
                >Confirm</button>
                <div v-if="status" class="text-sm text-white text-center">
                    {{ status }}
                </div>
            </footer>
        </form>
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