<template>
    <label :for="id"
        class="hovered block h-64 relative overflow-hidden rounded-lg border-2 border-gray-300 border-dashed"
        >
        <input
            :id="id"
            type="file"
            class="overlayed cursor-pointer"
            :multiple="multiple"
            @change="handleUpload"
            @click="clearInput"
        />
            <!-- @click="$event.target.value = null" -->
        <span
            class="overlayed pointer-events-none flex justify-center items-center bg-gray-100 bordergray-200 border-2 text-gray-800"
            >
            <div
                class="flex flex-col justify-center items-center pt-5 pb-6"
                >
                <IconCloudUpload class="w-8 h-8 text-gray-400" />
                <slot>
                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                        <span class="font-semibold">
                            Klik untuk <i>upload</i>
                        </span>
                        atau '<i>drag and drop</i>'
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        SVG, PNG, JPG atau GIF (MAX. 800x400px)
                    </p>
                </slot>
                <div
                    v-if="files.length"
                    :class="`text-green-600 block`"
                    class="mt-5"
                    >
                    <slot name="file" :files="files" :uploadInfo="uploadInfo">
                    {{ uploadInfo }}
                    </slot>
                </div>
            </div>
        </span>
    </label>
</template>

<script setup>
import { ref, computed, watchEffect } from 'vue'
import { IconCloudUpload } from '@tabler/icons-vue'

const props = defineProps({
  id: { type: String, default: 'drag-and-drop-input' },
  multiple: { type: Boolean, default: false },
  isDestroyed: { type: Boolean, default: false },
})

const files = ref([])

watchEffect(() => {
  if (props.isDestroyed) {
    files.value = Object.assign([])
  }
})

const uploadInfo = computed(() => {
  return files.value.length === 1
    ? files.value[0].name + ' terpilih. Size ' + (files.value[0].size/1000000).toFixed(2)+' MB'
    : `${files.value.length} file terpilih`
})

const handleUpload = (e) => {
  files.value = e.target.files || []
  emit('input', files)
}

const clearInput = (e) => {
    const inputElement = document.getElementById(props.id)
    if (inputElement) {
        inputElement.value = null
    }
    files.value = []
}


const emit = defineEmits(['input'])
</script>

<style scoped>
.overlayed {
  @apply absolute top-0 left-0 right-0 bottom-0 w-full;
}
.hovered {
  @apply hover:border-gray-400;
}
</style>
