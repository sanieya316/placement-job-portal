<script setup>
import { useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    jobId: { type: Number, required: true },
});
const emit = defineEmits(['close']);

const form = useForm({ cover_letter: '', resume: null });

// Quick client-side check; the server validates the file again
function pickResume(event) {
    const file = event.target.files[0] ?? null;
    form.clearErrors('resume');
    form.resume = null;

    if (!file) return;

    if (!/\.(pdf|docx)$/i.test(file.name) || file.size > 5 * 1024 * 1024) {
        form.setError('resume', 'Choose a PDF or DOCX file of 5 MB or less.');
        event.target.value = '';
        return;
    }
    form.resume = file;
}

function submit() {
    form.post(route('jobs.apply', props.jobId), {
        preserveScroll: true,
        onSuccess: () => emit('close'),
    });
}
</script>

<template>
    <form class="space-y-4 p-5" @submit.prevent="submit">
        <h2 class="text-lg font-semibold text-gray-900">Apply for this opportunity</h2>
        <InputError :message="form.errors.application" />

        <div>
            <InputLabel for="cover_letter" value="Cover letter (at least 20 characters)" />
            <textarea id="cover_letter" v-model="form.cover_letter" rows="6" required minlength="20" maxlength="5000" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
            <InputError class="mt-1" :message="form.errors.cover_letter" />
        </div>

        <div>
            <InputLabel for="resume" value="Resume (optional, PDF or DOCX up to 5 MB)" />
            <input id="resume" type="file" accept=".pdf,.docx" class="mt-1 block w-full text-sm" @change="pickResume" />
            <InputError class="mt-1" :message="form.errors.resume" />
        </div>

        <div class="flex justify-end gap-3">
            <SecondaryButton @click="emit('close')">Cancel</SecondaryButton>
            <PrimaryButton :disabled="form.processing">{{ form.processing ? 'Sending…' : 'Submit application' }}</PrimaryButton>
        </div>
    </form>
</template>
