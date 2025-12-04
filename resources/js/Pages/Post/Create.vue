<script setup>
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import {
        useForm
    } from '@inertiajs/vue3';

    const form = useForm({
        title: '',
        content: ''
    });

    function submit() {
        form.post(route('post.store'));
    }
</script>

<template>

    <Head title="Create Post" />

    <AuthenticatedLayout>

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Create Post
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit">
                            <div class="grid gap-5">
                                <div>
                                    <label for="" class="text-gray-600 uppercase">Title</label>
                                    <input v-model="form.title" placeholder="Title" class="border border-gray-300 p-2 w-full rounded">
                                    <div v-if="form.errors.title" class="text-xs text-red-500">* {{ form.errors.title }}</div>
                                </div>
                                <div>
                                    <label for="" class="text-gray-600 uppercase">Content</label>
                                    <textarea v-model="form.content" placeholder="Content" class="border border-gray-300 p-2 w-full rounded"></textarea>
                                    <div v-if="form.errors.content"class="text-xs text-red-500">* {{ form.errors.content }}</div>
                                </div>
                                <div>
                                    <button type="submit" class="border py-2 px-4 bg-red-400 text-sm text-white rounded">Save</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>
