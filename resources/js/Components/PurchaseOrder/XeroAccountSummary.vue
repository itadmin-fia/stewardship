<script setup>
import { ref, reactive } from 'vue';

const showTooltip = ref(false);

const props = defineProps({
    xero_account: Object,
    pending: Number,
    amount: Number,
});

const sum_amount = ref(0);
const remaining = ref(0);
const redClass = ref('');

const show = ref(false);
const trigger = ref(null);
const tooltipStyle = reactive({
  top: '0px',
  left: '0px',
  transform: 'translateY(-100%)', // Pulls it above the point
  width: '200px'
});
const positionTooltip = () => {
  if (!trigger.value) return;

  const rect = trigger.value.getBoundingClientRect();
  const offset = 8; // Space between text and tooltip

  // Position the top-left of the tooltip window 
  // at the top-right corner of the text
  tooltipStyle.top = `${rect.top - offset}px`;
  tooltipStyle.left = `${rect.right}px`;
  
  // Shift the tooltip 100% to the left so its RIGHT edge 
  // aligns with the trigger's RIGHT edge
  tooltipStyle.transform = 'translate(-100%, -100%)';

  sum_amount.value = Number(props.amount) + Number(props.pending);
  remaining.value = (typeof(props.xero_account) === 'undefined' ? 0 : props.xero_account.annual_budget - props.xero_account.used_budget - props.xero_account.pending_budget - sum_amount.value);
  redClass.value = (remaining.value < 0 ? " text-red-500" : "");
  show.value = true;
};

</script>
<template>
    <div class="inline-block">
        <div ref="trigger" :class="'cursor-help' + redClass" @mouseover="positionTooltip" @mouseleave="show = false">
            {{ $format.php(props.amount) }}
        </div>
        <Teleport to="body">
            <div v-if="show && props.xero_account !== undefined" :style="tooltipStyle" class="fixed z-[9999] bg-white text-xs rounded py-1 px-2 shadow-lg pointer-events-none">
                <table width="100%">
                    <tr>
                        <td class="text-left">Annual Budget:</td>
                        <td class="text-right">{{ $format.php(props.xero_account.annual_budget) }}</td>
                    </tr>
                    <tr>
                        <td class="text-left">Used Budget:</td>
                        <td class="text-right">{{ $format.php(props.xero_account.used_budget) }}</td>
                    </tr>
                    <tr>
                        <td class="text-left">Pending POs:</td>
                        <td class="text-right">{{ $format.php(props.xero_account.pending_budget) }}</td>
                    </tr>
                    <tr>
                        <td class="text-left">Amount:</td>
                        <td class="text-right">{{ $format.php(sum_amount) }}</td>
                    </tr>
                    <tr>
                        <td class="text-left">Remaining:</td>
                        <td :class="'text-right' + redClass">{{ $format.php(remaining) }}</td>
                    </tr>
                </table>
                
                <div class="absolute top-full right-4 -mt-1 border-4 border-transparent border-t-gray-800"></div>
            </div>
        </Teleport>
    </div>
</template>