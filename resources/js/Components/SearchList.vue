<script setup>

import InputLabel from './InputLabel.vue';
import TextInput from './TextInput.vue';
import InputError from './InputError.vue'
import { ref, watch, Ref } from 'vue';
import debounce from 'lodash/debounce'
import axios from 'axios';
const props = defineProps({
    form: Object,
    form_key: String,
    type: String,
    name: String,
    display_key: String|Array,
    href: String,
    initial: any,
});

let search = ref('')
let records = ref(props.initial ? [props.initial] : [])
const searching = ref(false)
const showNoResults = ref(false)
watch(search, debounce((value) => {
  if(!value) {
    records.value = []
    props.form[props.form_key] = null
  } else if(value && value.toLowerCase() != records.value[0]?.name?.toLowerCase()) [
    refreshList()
  ]  
}, 300))

watch(
    () => props.form[props.form_key], 
    (newValue) => {
      if(newValue) {
        let record = records.value?.find(d => d.id == newValue)
        if(record) {
            search.value = Array.isArray(props.display_key) 
                ? props.display_key.reduce((acc, key) => `${acc} ${record[key]}`, '').trim() 
                : record[props.display_key]
            records.value = [record]
        }
    }
}, {immediate: true})

const refreshList = () => {
    searching.value = true  
    showNoResults.value = false
    props.form[props.form_key] = null
    axios.post(props.href, {
        name: search.value
    }).then((response) => {
        records.value = response.data.items
        if(!records.value.length) {
            showNoResults.value = true
        }
        if(records.value.length <= 1) {
            props.form[props.form_key] = records.value[0]?.id
        }
        searching.value = false  
    })
    .catch(error => searching.value = false )
}
</script>

<template>
    <div>
        <InputLabel :for="name" >
            <span class="flex items-center gap-1 capitalize">
              {{ name }} Search
                <svg class="animate-spin h-3 w-3 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" v-if="searching">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                  </path>
              </svg> 
            </span>
        </InputLabel>

        <TextInput
            :id="name"
            :name="name" 
            type="text"
            class="mt-1 block w-full"
            placeholder="Search"
            v-model="search"
        />
        
        <div class="grid mt-2" v-show="records.length > 1">
            <select :id="type" :dusk="`${name}-list`" :size="records.length" v-model="form[form_key]" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm overflow-hidden">
                <option :value="record.id" v-for="record in records">
                    {{ Array.isArray(props.display_key) 
                        ? props.display_key.reduce((acc, key) => `${acc} ${record[key]}`, '').trim() 
                        : record[props.display_key] 
                    }}
                </option>
            </select>
        </div>
        
        <p class="text-red-600 " v-if="showNoResults">No {{type}} found</p>
        <InputError class="mt-2" :message="form.errors[form_key]" />
    </div>
</template>
