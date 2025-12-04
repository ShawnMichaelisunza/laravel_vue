<script setup>
import { inject, computed } from 'vue'

const props = defineProps({
    name: { type: String, required: true },
})

const activeTab = inject('activeTab')
const setActiveTab = inject('setActiveTab')

const isActive = computed(() => activeTab.value === props.name)
</script>

<template>
    <button
        @click="setActiveTab(props.name)"
        class="px-4 py-2 border-b-2"
        :class="isActive ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-600'"
    >
        <slot />
    </button>
</template>
