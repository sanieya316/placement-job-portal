<script setup>
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ApplyForm from '@/Components/ApplyForm.vue';
import Modal from '@/Components/Modal.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    job: { type: Object, required: true },
    isOpen: { type: Boolean, required: true },
    applyState: { type: String, default: null },
});

const applying = ref(false);

const countdown = computed(() => {
    if (!props.isOpen) return 'Closed / Expired';
    if (props.job.days_left === null) return 'No deadline';
    if (props.job.days_left === 0) return 'Last day to apply';
    return `${props.job.days_left} day${props.job.days_left === 1 ? '' : 's'} left to apply`;
});
</script>

<template>
    <Head :title="job.title" />

    <AuthenticatedLayout>
        <template #header>
            <h1 class="break-words text-xl font-semibold text-gray-800">{{ job.title }}</h1>
            <p class="text-sm text-gray-500">{{ job.company?.name }}</p>
        </template>

        <div class="mx-auto max-w-3xl space-y-4 break-words p-4 sm:p-6">
            <Link :href="route('jobs.index')" class="text-sm underline">Back to opportunities</Link>

            <section class="rounded-lg bg-white p-5 shadow-sm">
                <p class="font-medium" :class="isOpen ? 'text-green-700' : 'text-red-700'">{{ countdown }}</p>
                <p v-if="job.deadline" class="text-sm text-gray-500">Deadline: {{ job.deadline }}</p>
                <p class="mt-2 text-sm capitalize text-gray-600">{{ job.work_mode }} · {{ job.type }} · {{ job.city || 'City not given' }}</p>

                <h2 class="mt-5 font-semibold">Role</h2>
                <p class="mt-1 whitespace-pre-line text-gray-700">{{ job.description }}</p>

                <h2 class="mt-5 font-semibold">Required skills</h2>
                <ul v-if="job.skills.length" class="mt-2 flex flex-wrap gap-2">
                    <li v-for="skill in job.skills" :key="skill" class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs">{{ skill }}</li>
                </ul>
                <p v-else class="mt-1 text-sm text-gray-500">None listed.</p>

                <h2 class="mt-5 font-semibold">Company</h2>
                <p class="mt-1 text-gray-700">{{ job.company?.description || job.company?.name }}</p>
                <a v-if="job.company?.website?.startsWith('http')" :href="job.company.website" rel="noopener" target="_blank" class="text-sm underline">Website</a>
            </section>

            <PrimaryButton v-if="applyState === 'apply'" @click="applying = true">Apply Now</PrimaryButton>
            <PrimaryButton v-else-if="applyState === 'applied'" disabled class="opacity-60">Already Applied</PrimaryButton>
            <PrimaryButton v-else-if="applyState === 'closed'" disabled class="opacity-60">Closed / Expired</PrimaryButton>
        </div>

        <Modal :show="applying" @close="applying = false">
            <ApplyForm :job-id="job.id" @close="applying = false" />
        </Modal>
    </AuthenticatedLayout>
</template>
