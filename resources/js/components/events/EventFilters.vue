<script setup lang="ts">
import { X } from '@lucide/vue';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

interface CityOption {
    value: string;
    label: string;
}

interface EventFilterValues {
    city: string;
    from: string;
}

const ALL_CITIES = '__all';

defineProps<{
    cities: CityOption[];
}>();

const filters = defineModel<EventFilterValues>({ required: true });

const emit = defineEmits<{
    apply: [];
    clear: [];
}>();

const hasActiveFilters = computed(
    () =>
        filters.value.city !== ALL_CITIES ||
        filters.value.from !== '',
);

function clearFilters() {
    filters.value.city = ALL_CITIES;
    filters.value.from = '';
    emit('clear');
}
</script>

<template>
    <div class="flex flex-col gap-4 rounded-lg border bg-card p-4 sm:flex-row sm:flex-wrap sm:items-end">
        <div class="flex flex-col gap-1.5 sm:w-56">
            <Label for="filter-city">Location</Label>
            <Select id="filter-city" v-model="filters.city" @update:model-value="emit('apply')">
                <SelectTrigger class="w-full">
                    <SelectValue placeholder="All locations" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem :value="ALL_CITIES">All locations</SelectItem>
                    <SelectItem v-for="city in cities" :key="city.value" :value="city.value">
                        {{ city.label }}
                    </SelectItem>
                </SelectContent>
            </Select>
        </div>

        <div class="flex flex-col gap-1.5">
            <Label for="filter-from">From</Label>
            <Input id="filter-from" v-model="filters.from" type="date" class="sm:w-44" @change="emit('apply')" />
        </div>

        <Button
            v-if="hasActiveFilters"
            variant="ghost"
            size="sm"
            class="sm:mb-0.5"
            @click="clearFilters"
        >
            <X class="size-4" />
            Clear
        </Button>
    </div>
</template>
