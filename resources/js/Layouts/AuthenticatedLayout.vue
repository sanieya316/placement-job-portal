<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const flash = computed(() => page.props.flash);

const open = ref(false);
const loading = ref(false);
const menuButton = ref(null);
const closeButton = ref(null);

const links = computed(() => [
    { label: 'Dashboard', route: 'dashboard' },
    { label: 'Opportunities', route: 'jobs.index' },
    ...(user.value.role === 'employer' ? [{ label: 'Post Opportunity', route: 'jobs.create' }] : []),
    { label: 'Profile', route: 'profile.edit' },
]);

async function openDrawer() {
    open.value = true;
    await nextTick();
    closeButton.value?.focus();
}

async function closeDrawer() {
    open.value = false;
    await nextTick();
    menuButton.value?.focus();
}

const onKey = (event) => event.key === 'Escape' && open.value && closeDrawer();
let stopStart;
let stopFinish;

onMounted(() => {
    window.addEventListener('keydown', onKey);
    stopStart = router.on('start', () => (loading.value = true));
    stopFinish = router.on('finish', () => (loading.value = false));
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKey);
    stopStart?.();
    stopFinish?.();
});
</script>

<template>
    <div class="min-h-screen bg-gray-100 lg:flex">
        <div v-if="open" class="fixed inset-0 z-30 bg-gray-900/50 lg:hidden" aria-hidden="true" @click="closeDrawer" />

        <aside
            id="sidebar"
            :class="open ? 'visible translate-x-0' : 'invisible -translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-gray-200 bg-white transition-all lg:visible lg:static lg:translate-x-0"
        >
            <div class="flex h-16 items-center justify-between px-4">
                <Link :href="route('dashboard')" aria-label="Home">
                    <ApplicationLogo class="h-9 w-auto fill-current text-gray-800" />
                </Link>
                <button ref="closeButton" type="button" class="p-2 text-gray-600 lg:hidden" aria-label="Close menu" @click="closeDrawer">
                    ✕
                </button>
            </div>

            <nav class="flex-1 space-y-1 px-3" aria-label="Main">
                <Link
                    v-for="link in links"
                    :key="link.route"
                    :href="route(link.route)"
                    :aria-current="route().current(link.route) ? 'page' : undefined"
                    :class="route().current(link.route) ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50'"
                    class="block rounded-md px-3 py-2 text-sm font-medium"
                    @click="open = false"
                >
                    {{ link.label }}
                </Link>
            </nav>

            <div class="border-t border-gray-200 p-4">
                <p class="truncate text-sm font-medium text-gray-900">{{ user.name }}</p>
                <span class="mt-1 inline-block rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium capitalize text-gray-700">
                    {{ user.role }}
                </span>
                <Link :href="route('logout')" method="post" as="button" class="mt-3 block text-sm text-gray-600 underline">
                    Log Out
                </Link>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <div class="flex h-16 items-center gap-3 border-b border-gray-200 bg-white px-4 lg:hidden">
                <button
                    ref="menuButton"
                    type="button"
                    class="rounded-md p-2 text-xl text-gray-700"
                    aria-label="Open menu"
                    aria-controls="sidebar"
                    :aria-expanded="open"
                    @click="openDrawer"
                >
                    ☰
                </button>
                <span class="truncate font-medium text-gray-900">{{ user.name }}</span>
            </div>

            <p v-if="loading" role="status" class="bg-indigo-50 px-4 py-2 text-sm text-indigo-700">Loading…</p>
            <div v-if="flash?.success" role="status" class="m-4 rounded-md bg-green-50 p-4 text-sm text-green-800">
                {{ flash.success }}
            </div>
            <div v-if="flash?.error" role="alert" class="m-4 rounded-md bg-red-50 p-4 text-sm text-red-800">
                {{ flash.error }}
            </div>

            <header v-if="$slots.header" class="bg-white shadow-sm">
                <div class="mx-auto max-w-6xl px-4 py-5 sm:px-6"><slot name="header" /></div>
            </header>

            <main><slot /></main>
        </div>
    </div>
</template>
