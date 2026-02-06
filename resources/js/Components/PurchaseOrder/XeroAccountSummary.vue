<script setup>
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { formatDateTZ } from '@/helpers/dates';

const props = defineProps({
    purchase_order: Object,
    supplier: String,
});

const page = usePage();
</script>