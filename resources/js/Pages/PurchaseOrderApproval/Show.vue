<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref } from 'vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import PurchaseOrder from '@/Components/PurchaseOrder/PurchaseOrder.vue';
import PurchaseOrderApproval from '@/Components/PurchaseOrder/PurchaseOrderApproval.vue';
import AttachmentBox from '@/Components/AttachmentBox.vue';

const props = defineProps({
    purchase_order_approval: Object,
    statuses: Array,
    supplier: String,
    currentPage: String,
});

const breadcrumbs = [
    {
        label: 'Purchase Orders',
        href: route('purchase_order.index', {'page': props.currentPage})
    },
    {
        label: props.purchase_order_approval.purchase_order.description,
        href: route('purchase_order_approval.index', {'page': props.currentPage})
    }
]

const purchaseOrderRef = ref(null);

const statusUpdated = () => {
    if(purchaseOrderRef !== null && purchaseOrderRef.value !== null)
        purchaseOrderRef.value.refreshComments();
}

</script>

<template>
    <Head title="Purchase Order Approval - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ props.purchase_order_approval.purchase_order.description }}
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">   
                        <PurchaseOrder ref="purchaseOrderRef" :purchase_order="props.purchase_order_approval.purchase_order" :supplier="props.supplier"></PurchaseOrder>
                        <AttachmentBox :object_id="props.purchase_order_approval.purchase_order.id" :object_type="'purchase_order'"/>
                        <PurchaseOrderApproval  @statusUpdated="statusUpdated" :purchase_order_approval="props.purchase_order_approval" :statuses="props.statuses" :allowEdit="true"></PurchaseOrderApproval>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
