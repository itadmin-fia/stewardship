<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import FindStaff from '@/Components/FindStaff.vue';
import WysiwygInput from '@/Components/WysiwygInput.vue';

const props = defineProps({
    form: Object,
    form_input_groups: Array,
    form_data: Object,
});

</script>

<template>            
    <template v-for="input_group in form_input_groups">
        <div class="flex gap-4 flex-col md:flex-row">
            <template v-for="input in input_group.inputs">
                
                <div class="flex-1" v-if="input.type == 'text_input'">
                    <InputLabel :for="input.name" :value="input.label" />

                    <TextInput
                        :id="input.name"
                        :name="input.name"
                        type="text"
                        class="mt-1 block w-full"
                        v-model="form[input.name]"
                    />

                    <InputError class="mt-2" :message="form.errors[input.name]" />
                </div>

                <div class="flex-1" v-if="input.type == 'number_input'">
                    <InputLabel :for="input.name" :value="input.label" />

                    <TextInput
                        :id="input.name"
                        :name="input.name"
                        :step="input.step"
                        type="number"
                        class="mt-1 block w-full"
                        v-model.number="form[input.name]"
                    />

                    <InputError class="mt-2" :message="form.errors[input.name]" />
                </div>

            
                <div class="flex-1 grid" v-if="input.type == 'select'">
                    <InputLabel :for="input.name" :value="input.label"/>
                    <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm capitalize" :name="input.name" :id="input.name" v-model="form[input.name]">
                        <option value="" v-if="input.show_null_option">- Select -</option>
                        <option :value="item" v-for="item in form_data[input.items]">{{ item }}</option>
                    </select>
                </div>

                <div class="flex-1 grid" v-if="input.type == 'object_select'">
                    <InputLabel :for="input.name" :value="input.label"/>

                    <VueSelect class="bg-white" 
                    :options="form_data[input.items].map(i => ({
                        id: i[input.item_value],
                        label: Array.isArray(input.item_label) ? input.item_label.reduce((carry, label) => carry += `${i[label]} `,'').trim() : i[input.item_label]
                    }))" 
                    :reduce="(i) => i.id" v-model="form[input.name]" 
                    />
                    <InputError class="mt-2" :message="form.errors[input.name]" />
                </div>

                <div class="flex-1" v-if="input.type == 'wysiwyg'">
                    <InputLabel :for="input.name" :value="input.label" />

                    <div class="grid">
                        <WysiwygInput
                            v-model="form[input.name]"
                        />
                    </div>

                    <InputError class="mt-2" :message="form.errors[input.name]" />
                </div>

                <div class="flex-1" v-if="input.type == 'staff_finder'">

                    <div class="grid">
                        <FindStaff
                            :form="form"
                            :form_field="input.name"
                            :label="input.label"
                        />
                    </div>

                    <InputError class="mt-2" :message="form.errors[input.name]" />
                </div>
            </template>
        </div>

    </template>

</template>
