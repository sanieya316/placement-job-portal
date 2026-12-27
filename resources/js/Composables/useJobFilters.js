import { onBeforeUnmount, reactive, watch } from 'vue';
import { router } from '@inertiajs/vue3';

// Keeps the filters in the URL query string, so a search can be shared or reloaded
export function useJobFilters(initial) {
    const empty = { q: '', work_mode: '', city: '', type: '' };
    const filters = reactive({ ...empty });
    Object.keys(empty).forEach((key) => (filters[key] = initial[key] ?? ''));

    let timer;
    watch(filters, () => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            const query = Object.fromEntries(Object.entries(filters).filter(([, value]) => value));
            router.get(route('jobs.index'), query, {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                only: ['jobs', 'filters'],
            });
        }, 300);
    });
    onBeforeUnmount(() => clearTimeout(timer));

    const reset = () => Object.assign(filters, empty);

    return { filters, reset };
}
