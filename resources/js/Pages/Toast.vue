<template>
    <div
        id="toast"
         :class="{
          'bg-green-200': status === 'success' && color === 'green',
          'bg-red-200': status === 'error' && color === 'red',
          'text-green-600': status === 'success' && color === 'green',
          'text-red-600': status === 'error' && color === 'red'
        }"
        class="fixed flex z-10 items-center w-full max-w-xs p-4 space-x-4 text-gray-500 rounded-lg shadow bottom-5 right-5 space-x"
        >
        <div
            class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-lg"
            >
            <IconChecklist
                v-if="status === 'success'"
                class="w-5 h-5"
                aria-hidden="true"
                />
            <IconExclamationCircle
                v-else-if="status === 'error'"
                class="w-5 h-5"
                aria-hidden="true"
                />
            <span class="sr-only">Check icon</span>
        </div>
        <div
            class="ml-3 text-sm font-normal "
            >
            {{text}}
        </div>
        <button
            type="button"
            class="ml-auto -mx-1.5 -my-1.5 text-gray-400 rounded-lg focus:ring-2  p-1.5 inline-flex items-center justify-center h-8 w-8 "
            aria-label="Close">
            <span class="sr-only">Close</span>
            <IconX class="w-4 h-4" aria-hidden="true"  :color="color"/>
        </button>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import {initFlowbite} from 'flowbite';
import {
    IconExclamationCircle,
    IconX,
    IconChecklist
} from '@tabler/icons-vue';

const props = defineProps({
    color: String,
    text:  String,
    status:  String,
})

onMounted(() => {
    initFlowbite();
})
</script>

<style scoped>
</style>
