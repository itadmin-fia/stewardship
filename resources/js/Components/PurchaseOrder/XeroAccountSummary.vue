<script setup>
import { ref, reactive, watch, nextTick, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    xero_account: Object,
    account_total: Number,
    pending: Number,
    amount: Number,
    detail_id: Number,
});

const emit = defineEmits(['budget_check']);

// Logic State
const remaining = ref(0);
const pending_amt = ref(0);
const redClass = ref('');

// UI State
const show = ref(false);
const trigger = ref(null);
const tooltipStyle = reactive({
  top: '0px',
  left: '0px',
  transform: 'translate(-100%, -100%)', // Set default transform here
  width: '200px'
});

const updateText = () => {
  // Calculate remaining
  const budget = props.xero_account?.annual_budget || 0;
  const used = props.xero_account?.used_budget || 0;
  pending_amt.value = (props.xero_account?.pending_budget || 0) - props.account_total;
  
  remaining.value = budget - used - pending_amt.value - props.pending - props.amount;

    // Pass the trigger ref and the current values for better parent context
    emit('budget_check', { 
        source: trigger.value, 
        remaining: remaining.value,
        detail_id: props.detail_id
    });
  
  redClass.value = (remaining.value < 0 ? " text-red-700" : "");
}

const handleMouseOver = () =>{
    show.value = true;
    positionTooltip();
}

const positionTooltip = async () => {
  if (!trigger.value || !show.value) return;

  // Ensure calculations are fresh before showing
  updateText();
  await nextTick();

  const rect = trigger.value.getBoundingClientRect();
  const offset = 8; 

  tooltipStyle.top = `${rect.top - offset}px`;
  tooltipStyle.left = `${rect.right}px`;

  tooltipStyle.transform = 'translate(-100%, -100%)';
};

// Watch for changes to the budget/amounts
watch([() => props.amount, () => props.pending, () => props.xero_account], () => {
  updateText(); // Always update calculations
  if (show.value) {
    positionTooltip();
  }
});

onMounted(() => {
  updateText(); // Run immediately on load to fire emits if needed
  // Listen for both window resize and scroll
  window.addEventListener('resize', positionTooltip);
  
  // { passive: true } improves scroll performance
  window.addEventListener('scroll', positionTooltip, { capture: true, passive: true });
});

onUnmounted(() => {
  window.removeEventListener('resize', positionTooltip);
  window.removeEventListener('scroll', positionTooltip, { capture: true });
});
</script>

<template>
    <div class="inline-block">
        <div 
          ref="trigger" 
          :class="['cursor-help transition-colors', redClass]" 
          @mouseover="handleMouseOver" 
          @mouseleave="show = false"
        >
            {{ $format.php(props.amount) }}
        </div>

        <Teleport to="body">
            <div 
              v-if="show && xero_account" 
              :style="tooltipStyle" 
              class="fixed z-[9999] bg-white text-[11px] rounded py-2 px-3 shadow-xl border border-gray-100 pointer-events-none"
            >
                <table class="w-full">
                    <tr>
                        <td class="text-gray-500 text-left pr-4">Annual Budget:</td>
                        <td class="text-right font-medium text-gray-800">{{ $format.php(xero_account.annual_budget) }}</td>
                    </tr>
                    <tr>
                        <td class="text-gray-500 text-left pr-4">Used Budget:</td>
                        <td class="text-right font-medium text-gray-800">{{ $format.php(xero_account.used_budget) }}</td>
                    </tr>
                    <tr>
                        <td class="text-gray-500 text-left pr-4">Pending POs:</td>
                        <td class="text-right font-medium text-gray-800">{{ $format.php(pending_amt) }}</td>
                    </tr>
                    <tr>
                        <td class="text-gray-500 text-left pr-4">Other Items:</td>
                        <td class="text-right font-medium text-gray-800">{{ $format.php(pending) }}</td>
                    </tr>
                    <tr>
                        <td class="text-gray-500 text-left pr-4">Item Amount:</td>
                        <td class="text-right font-medium text-gray-800">{{ $format.php(amount) }}</td>
                    </tr>
                    <tr class="font-bold border-t border-gray-800">
                        <td class="text-left pr-4">Remaining:</td>
                        <td :class="['text-right', remaining < 0 ? 'text-red-700' : 'text-green-700']">
                          {{ $format.php(remaining) }}
                        </td>
                    </tr>
                </table>
                
                <div class="absolute top-full right-4 -mt-1 w-2 h-2 bg-white border-b border-r border-gray-100 rotate-45"></div>
            </div>
        </Teleport>
    </div>
</template>