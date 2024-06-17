<script setup>
import { onMounted, ref } from 'vue';
import Quill from "quill";
import "quill/dist/quill.core.css";
import "quill/dist/quill.bubble.css";
import "quill/dist/quill.snow.css";

const props = defineProps({
    modelValue: String,
});

const emit = defineEmits(['update:modelValue']);

const editor = ref(null);
const wysisyg_editor = ref(null)

const update = () => {
    emit(
    "update:modelValue",
    editor.value.getText() ? editor.value.root.innerHTML : ""
    );
}

onMounted(() => {
    editor.value = new Quill(wysisyg_editor.value, {
      modules: {
        toolbar: [
          [
            {
              header: [1, 2, 3, 4, false],
            },
          ],
          ["bold", "italic", "underline", "link"],
          [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        ],
      },
      //theme: 'bubble',
      theme: "snow",
      formats: ["bold", "underline", "header", "italic", "link", "list"],
      placeholder: "Type something in here!",
    });
   editor.value.root.innerHTML = props.modelValue;
   editor.value.on("text-change", function () {
      return update();
    });
});
</script>

<template>
    <div ref="wysisyg_editor">
    </div>
</template>
