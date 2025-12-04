<script setup>
import Tabs from '@/Components/Tabs.vue'
import TabButton from '@/Components/TabButton.vue'
import TabPanel from '@/Components/TabPanel.vue'
</script>

<template>
    <Tabs defaultTab="group1">

        <!-- Buttons -->
        <template #tab-buttons>
            <TabButton name="group1">Group 1</TabButton>
            <TabButton name="group2">Group 2</TabButton>
            <TabButton name="group3">Group 3</TabButton>
        </template>

        <!-- Panels -->
        <TabPanel name="group1">
            <h2 class="font-bold">Group 1 Content</h2>
            <p>This is the first tab.</p>
        </TabPanel>

        <TabPanel name="group2">
            <h2 class="font-bold">Group 2 Content</h2>
            <p>Here is the second tab.</p>
        </TabPanel>

        <TabPanel name="group3">
            <h2 class="font-bold">Group 3 Content</h2>
            <p>And this is the third.</p>
        </TabPanel>

    </Tabs>
</template>
