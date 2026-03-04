<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import EditButton from '@/Components/EditButton.vue';
import PurchaseOrder from '@/Components/PurchaseOrder/PurchaseOrder.vue';
import PurchaseOrderApproval from '@/Components/PurchaseOrder/PurchaseOrderApproval.vue';
import AttachmentBox from '@/Components/AttachmentBox.vue';

const props = defineProps({
    purchase_order: Object,
    statuses: Array,
    supplier: String,
    currentPage: String,
    approved: String,
    complete: String,
});

const breadcrumbs = [
    {
        label: 'Purchase Orders',
        href: route('purchase_order.index', {'page': props.currentPage, 'approved': props.approved, 'complete': props.complete})
    },
    {
        label: props.purchase_order.description,
        href: ''
    }
]

const purchaseOrderRef = ref(null);

const statusUpdated = () => {
    purchaseOrderRef.value.refreshComments();
}

</script>

<template>
    <Head title="Purchase Order - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ purchase_order.description }}                
                <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :block="props.purchase_order.status.name === 'Complete'" :href="route('purchase_order.edit', purchase_order.id)" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">   
                        <PurchaseOrder ref="purchaseOrderRef" :purchase_order="props.purchase_order" :supplier="props.supplier"></PurchaseOrder>
                        <AttachmentBox :object_id="props.purchase_order.id" :object_type="'purchase_order'"/>
                        <PurchaseOrderApproval v-if="props.purchase_order.approval" @statusUpdated="statusUpdated" :purchase_order_approval="props.purchase_order.approval" :statuses="props.statuses" :allowEdit="true"></PurchaseOrderApproval>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
