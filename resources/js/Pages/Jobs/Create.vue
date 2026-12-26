<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const form = useForm({ title: '', description: '', location: '', status: 'active' });
</script>

<template>
    <Head title="Post Opportunity" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="text-xl font-semibold text-gray-800">Post Opportunity</h1>
        </template>

        <form class="mx-auto max-w-2xl space-y-4 p-4 sm:p-6" @submit.prevent="form.post(route('jobs.store'))">
            <div>
                <InputLabel for="title" value="Title" />
                <TextInput id="title" v-model="form.title" class="mt-1 block w-full" required />
                <InputError class="mt-1" :message="form.errors.title" />
            </div>
            <div>
                <InputLabel for="description" value="Description" />
                <textarea id="description" v-model="form.description" rows="5" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                <InputError class="mt-1" :message="form.errors.description" />
            </div>
            <div>
                <InputLabel for="location" value="Location (optional)" />
                <TextInput id="location" v-model="form.location" class="mt-1 block w-full" />
                <InputError class="mt-1" :message="form.errors.location" />
            </div>
            <div>
                <InputLabel for="status" value="Status" />
                <select id="status" v-model="form.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="active">Publish now</option>
                    <option value="draft">Save as draft</option>
                </select>
                <InputError class="mt-1" :message="form.errors.status" />
            </div>
            <PrimaryButton :disabled="form.processing">{{ form.processing ? 'Saving…' : 'Save opportunity' }}</PrimaryButton>
        </form>
    </AuthenticatedLayout>
</template>
