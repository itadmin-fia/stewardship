<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import throttle from 'lodash/throttle'
import axios from 'axios';

    const props = defineProps({
        family: Object,
    });

    const form = useForm({
        student_id: null
    });

    const modal = ref()
    const findingStudents = ref(false)

    const toggleModal = () => {
        if(modal?.value?.open) {
            modal?.value?.classList.add("hide")
            setTimeout(() => modal?.value?.close(), 200)
            
        } else {
            modal?.value?.classList.remove("hide")
            modal?.value?.showModal()
        }
    }

    let student = ref('')
    let students = ref([])

    watch(student, throttle((value) => {
        if(value != students.value?.[0]?.name)
        {
            refreshStudentList()
        }
    }, 300))

    watch(
        () => form.student_id, 
        (student_id) => {
        if(student_id) {
            student.value = students.value?.find(d => d.id == student_id)?.name ?? ''
        }
    })

    const refreshStudentList = () => {
        if(!student.value) {
            return
        }
        findingStudents.value = true
        axios.post(route('student.list'), {
            name: student.value,
        }).then((response) => {
            findingStudents.value = false
            students.value = response.data.items
            if(students.value.length <= 1) {
                form.student_id = students.value[0]?.id
            }
        })
        .catch(error => {
            console.error(error)
            findingStudents.value = false
        })
    }

    
    let status = ref('')
    const submit = () => {
        form.post(route('family.student.store', props.family.id), {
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
        Add Student
    </button>
    <dialog ref="modal" class="p-0 rounded-lg shadow-xl">
        <form @submit.prevent="submit">
            <header class="bg-gray-200 px-8 py-4 text-lg">
                Add Student
            </header>
            <main class="bg-white px-8 py-12">
                <div class="grid gap-4">
                    <div>
                        <InputLabel for="student" value="Student Search by Name" />
    
                        <TextInput
                            id="student"
                            name="student" 
                            type="text"
                            class="mt-1 block w-full"
                            placeholder="Search"
                            v-model="student"
                        />
                    </div>
                </div>
                <div class="grid place-content-center pt-4" v-if="findingStudents">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
                <div class="grid mt-2" v-show="students.length && !findingStudents">
                    <select id="students" dusk="student-list" :size="students.length" v-model="form.student_id" class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm overflow-hidden">
                        <option :value="student.id" v-for="student in students">{{ student.first_name }} {{ student.last_name }}</option>
                    </select>
                </div>
    
                <InputError class="mt-2" :message="form.errors.student_id" />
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