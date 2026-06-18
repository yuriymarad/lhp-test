<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { CalendarDays, MapPin, Users } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import EventFilters from '@/components/events/EventFilters.vue';
import RegisterAttendanceDialog from '@/components/events/RegisterAttendanceDialog.vue';
import { Badge } from '@/components/ui/badge';
import { Skeleton } from '@/components/ui/skeleton';

interface CityOption {
    value: string;
    label: string;
}

interface PlaceData {
    city: string;
    country: string;
    timezone: string;
    label: string;
    latitude: number;
    longitude: number;
}

interface EventCard {
    id: string;
    type: string;
    status: string;
    created_time: number | null;
    user: { id: number; name: string } | null;
    title: string;
    description: string;
    images: string[];
    place: PlaceData | null;
    starts_at: number | null;
    ends_at: number | null;
    starts_at_local: string | null;
    price_label: string | null;
    attendee_count: number;
}

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Event Visual 2', href: '/events-visual-2' }],
    },
});

const props = defineProps<{
    cities: CityOption[];
}>();

const ALL_CITIES = '__all';

const filters = reactive({
    city: ALL_CITIES,
    from: '',
});

const events = ref<EventCard[]>([]);
const page = ref(0);
const lastPage = ref<number | null>(null);
const total = ref<number | null>(null);
const loading = ref(false);
const hasLoadedOnce = ref(false);

const sentinel = ref<HTMLElement | null>(null);
let observer: IntersectionObserver | null = null;

const hasMore = computed(() => lastPage.value === null || page.value < lastPage.value);
const isEmpty = computed(() => hasLoadedOnce.value && events.value.length === 0);

const statusVariant = (status: string) => {
    switch (status) {
        case 'published':
            return 'default';
        case 'cancelled':
            return 'destructive';
        case 'sold_out':
            return 'secondary';
        default:
            return 'outline';
    }
};

const statusLabel = (status: string) => status.replace('_', ' ');

const monthLabel = (timestamp: number | null) => {
    if (timestamp === null) {
        return 'TBA';
    }

    return new Date(timestamp * 1000).toLocaleDateString(undefined, { month: 'short' }).toUpperCase();
};

const dayLabel = (timestamp: number | null) => {
    if (timestamp === null) {
        return '–';
    }

    return new Date(timestamp * 1000).toLocaleDateString(undefined, { day: '2-digit' });
};

function onRegistered(event: EventCard, attendeeCount: number) {
    event.attendee_count = attendeeCount;
}

async function loadMore() {
    if (loading.value || !hasMore.value) {
        return;
    }

    loading.value = true;

    const params = new URLSearchParams({ page: String(page.value + 1), upcoming: '1' });

    if (filters.city !== ALL_CITIES) {
        params.set('city', filters.city);
    }

    if (filters.from) {
        params.set('from', filters.from);
    }

    try {
        const response = await fetch(`/events/data?${params.toString()}`, {
            headers: { Accept: 'application/json' },
        });
        const payload = await response.json();

        events.value.push(...(payload.data as EventCard[]));
        page.value = payload.current_page;
        lastPage.value = payload.last_page;
        total.value = payload.total;
        hasLoadedOnce.value = true;
    } finally {
        loading.value = false;
    }
}

function applyFilters() {
    events.value = [];
    page.value = 0;
    lastPage.value = null;
    total.value = null;
    hasLoadedOnce.value = false;
    loadMore();
}

onMounted(() => {
    observer = new IntersectionObserver(
        (entries) => {
            if (entries[0]?.isIntersecting) {
                loadMore();
            }
        },
        { rootMargin: '600px' },
    );

    if (sentinel.value) {
        observer.observe(sentinel.value);
    }

    loadMore();
});

onBeforeUnmount(() => observer?.disconnect());
</script>

<template>
    <Head title="Event Visual 2" />

    <div class="flex flex-col gap-6 p-4 sm:p-6">
        <header class="flex flex-col gap-1">
            <h1 class="text-2xl font-semibold tracking-tight">Discover events</h1>
            <p class="text-sm text-muted-foreground">
                {{ total !== null ? `Browsing ${total.toLocaleString()} events worldwide` : 'Loading events…' }}
            </p>
        </header>

        <EventFilters
            v-model="filters"
            :cities="props.cities"
            @apply="applyFilters"
            @clear="applyFilters"
        />

        <!-- Timeline -->
        <ol class="relative mx-auto w-full max-w-3xl">
            <!-- Vertical spine -->
            <span class="absolute bottom-0 left-6 top-2 w-px bg-border sm:left-1/2" aria-hidden="true"></span>

            <li
                v-for="(event, index) in events"
                :key="event.id"
                class="timeline-item relative pl-16 sm:pl-0"
                :style="{ animationDelay: `${(index % 12) * 60}ms` }"
            >
                <div class="pb-8 sm:flex sm:items-start sm:gap-8" :class="index % 2 === 0 ? 'sm:flex-row' : 'sm:flex-row-reverse'">
                    <!-- Date node -->
                    <div
                        class="absolute left-6 top-1 z-10 flex size-12 -translate-x-1/2 flex-col items-center justify-center rounded-full border bg-card text-center shadow-sm sm:left-1/2"
                    >
                        <span class="text-[10px] font-semibold uppercase leading-none text-muted-foreground">
                            {{ monthLabel(event.starts_at) }}
                        </span>
                        <span class="text-sm font-bold leading-tight">{{ dayLabel(event.starts_at) }}</span>
                    </div>

                    <!-- Spacer for the opposite side on desktop -->
                    <div class="hidden sm:block sm:flex-1"></div>

                    <!-- Event card -->
                    <div
                        class="group overflow-hidden rounded-xl border bg-card shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg sm:flex-1"
                    >
                        <div class="relative aspect-[16/9] overflow-hidden bg-muted">
                            <img
                                :src="event.images[0]"
                                :alt="event.title"
                                loading="lazy"
                                class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />
                            <div class="absolute left-3 top-3 flex gap-2">
                                <Badge :variant="statusVariant(event.status)" class="capitalize shadow-sm">
                                    {{ statusLabel(event.status) }}
                                </Badge>
                            </div>
                            <span
                                v-if="event.price_label"
                                class="absolute bottom-3 right-3 rounded-full bg-background/90 px-2.5 py-1 text-xs font-medium shadow-sm backdrop-blur"
                            >
                                {{ event.price_label }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-2 p-4">
                            <span class="text-xs font-medium uppercase tracking-wide text-muted-foreground">
                                {{ event.type }}
                            </span>
                            <h2 class="line-clamp-1 font-semibold leading-snug">{{ event.title }}</h2>
                            <p class="line-clamp-2 text-sm text-muted-foreground">{{ event.description }}</p>

                            <div class="mt-1 flex flex-col gap-1.5 text-sm">
                                <span class="flex items-center gap-1.5 text-muted-foreground">
                                    <CalendarDays class="size-4 shrink-0" />
                                    <span class="truncate">{{ event.starts_at_local ?? 'Date TBA' }}</span>
                                </span>
                                <span class="flex items-center gap-1.5 text-muted-foreground">
                                    <MapPin class="size-4 shrink-0" />
                                    <span class="truncate">{{ event.place?.label ?? 'Location TBA' }}</span>
                                </span>
                                <span class="flex items-center gap-1.5 text-muted-foreground">
                                    <Users class="size-4 shrink-0" />
                                    <span class="truncate">
                                        {{ event.attendee_count > 0 ? `${event.attendee_count.toLocaleString()} going` : 'Be the first to register' }}
                                    </span>
                                </span>
                            </div>

                            <div class="pt-3">
                                <RegisterAttendanceDialog
                                    :event-id="event.id"
                                    :event-title="event.title"
                                    @registered="(count) => onRegistered(event, count)"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </li>

            <!-- Loading skeletons -->
            <template v-if="loading">
                <li v-for="n in 4" :key="`skeleton-${n}`" class="relative pl-16 sm:pl-0">
                    <div class="pb-8 sm:flex sm:items-start sm:gap-8" :class="(events.length + n) % 2 === 0 ? 'sm:flex-row' : 'sm:flex-row-reverse'">
                        <span class="absolute left-6 top-1 z-10 size-12 -translate-x-1/2 rounded-full border bg-card sm:left-1/2"></span>
                        <div class="hidden sm:block sm:flex-1"></div>
                        <div class="overflow-hidden rounded-xl border bg-card sm:flex-1">
                            <Skeleton class="aspect-[16/9] w-full rounded-none" />
                            <div class="flex flex-col gap-2 p-4">
                                <Skeleton class="h-3 w-16" />
                                <Skeleton class="h-4 w-3/4" />
                                <Skeleton class="h-3 w-full" />
                                <Skeleton class="mt-2 h-3 w-1/2" />
                            </div>
                        </div>
                    </div>
                </li>
            </template>
        </ol>

        <div v-if="isEmpty" class="py-16 text-center text-muted-foreground">No events found.</div>

        <div ref="sentinel" class="h-px"></div>

        <p v-if="!hasMore && events.length > 0" class="py-4 text-center text-sm text-muted-foreground">
            You've reached the end.
        </p>
    </div>
</template>

<style scoped>
.timeline-item {
    animation: timeline-in 0.45s ease-out both;
}

@keyframes timeline-in {
    from {
        opacity: 0;
        transform: translateY(16px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (prefers-reduced-motion: reduce) {
    .timeline-item {
        animation: none;
    }
}
</style>
