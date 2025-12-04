<script setup>
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import {
        ref,
        watch
    } from 'vue'

    import {
        Head,
        Link,
        router
    } from '@inertiajs/vue3';

   const props = defineProps({
    users: Object,
    filters: Object,
    posts: Array
})

// Define search *first*
const search = ref(props.filters.search || '')

function performSearch() {
    router.get(route('post.index'), {
        search: search.value
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    })
}

// Auto-run search when typing
watch(search, () => {
    performSearch()
})

function destroy(id) {
    router.delete(route('post.delete', id))
}
</script>

<template>

    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Post list
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex flex-col">
                            <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
                                <div class="py-2 inline-block min-w-full sm:px-6 lg:px-8">

                                    <Link :href="route('post.create')"
                                        class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 my-5">
                                    Add Post
                                    </Link>

                                    <!-- 🔍 Search bar -->
                                    <input v-model="search" type="text" placeholder="Search posts..."
                                        class="border rounded p-2 w-full" />

                                    <div class="overflow-hidden">
                                        <table class="min-w-full">
                                            <thead class="border-b">
                                                <tr>
                                                    <th scope="col"
                                                        class="text-sm font-medium text-gray-900 px-6 py-4 text-left">
                                                        TITLE</th>
                                                    <th scope="col"
                                                        class="text-sm font-medium text-gray-900 px-6 py-4 text-left">
                                                        CONTENT</th>
                                                    <th scope="col"
                                                        class="text-sm font-medium text-gray-900 px-6 py-4 text-left">
                                                        ACTION</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="bg-white border-b" v-for="post in posts"
                                                    :key="post.id">
                                                    <td
                                                        class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                                        {{ post . title }}</td>
                                                    <td
                                                        class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                                        {{ post . content }}</td>
                                                    <td
                                                        class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                                        <div>
                                                            <Link class="text-green-500 text-sm underline mr-2"
                                                                :href="route('post.edit', post.id)">Edit</Link>
                                                            <button class="text-red-500 text-sm underline"
                                                                @click="destroy(post.id)">Delete</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
