<script setup>
import { ref, provide } from 'vue'

const props = defineProps({
    defaultTab: {
        type: String,
        required: true
    }
})

const activeTab = ref(props.defaultTab)

// Provide to child panels
provide('activeTab', activeTab)
provide('setActiveTab', (name) => (activeTab.value = name))
</script>

<template>
    <div>
        <!-- Tab Header -->
        <div class="flex border-b mb-4">
            <slot name="tab-buttons" />
        </div>

        <!-- Tab Panels -->
        <div>
            <slot />
        </div>
    </div>
</template>
