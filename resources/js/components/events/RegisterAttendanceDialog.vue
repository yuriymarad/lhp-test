<script setup lang="ts">
import { Check, UserPlus } from '@lucide/vue';
import { reactive, ref } from 'vue';
import { toast } from 'vue-sonner';
import EventAttendanceController from '@/actions/App/Http/Controllers/EventAttendanceController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const props = defineProps<{
    eventId: string;
    eventTitle: string;
}>();

const emit = defineEmits<{
    registered: [attendeeCount: number];
}>();

const open = ref(false);
const processing = ref(false);

const form = reactive({
    name: '',
    email: '',
});

const errors = reactive<{ name?: string; email?: string }>({});

function readXsrfToken(): string {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);

    return match ? decodeURIComponent(match[1]) : '';
}

async function submit() {
    if (processing.value) {
        return;
    }

    processing.value = true;
    errors.name = undefined;
    errors.email = undefined;

    try {
        const response = await fetch(EventAttendanceController.store.url(props.eventId), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-XSRF-TOKEN': readXsrfToken(),
            },
            body: JSON.stringify({ name: form.name, email: form.email }),
        });

        if (response.status === 422) {
            const payload = await response.json();
            errors.name = payload.errors?.name?.[0];
            errors.email = payload.errors?.email?.[0];

            return;
        }

        if (!response.ok) {
            throw new Error(`Unexpected response: ${response.status}`);
        }

        const payload = await response.json();
        emit('registered', payload.attendee_count as number);
        toast.success(`You're registered for ${props.eventTitle}.`);
        form.name = '';
        form.email = '';
        open.value = false;
    } catch {
        toast.error('Could not register right now. Please try again.');
    } finally {
        processing.value = false;
    }
}
</script>

<template>
    <Dialog v-model:open="open">
        <DialogTrigger as-child>
            <Button variant="outline" size="sm" class="w-full">
                <UserPlus class="size-4" />
                Register
            </Button>
        </DialogTrigger>
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle>Register for this event</DialogTitle>
                <DialogDescription>
                    {{ eventTitle }} — enter your details and we'll save your spot.
                </DialogDescription>
            </DialogHeader>

            <form class="flex flex-col gap-4" @submit.prevent="submit">
                <div class="flex flex-col gap-1.5">
                    <Label for="attendance-name">Name</Label>
                    <Input
                        id="attendance-name"
                        v-model="form.name"
                        type="text"
                        autocomplete="name"
                        required
                    />
                    <InputError :message="errors.name" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <Label for="attendance-email">Email</Label>
                    <Input
                        id="attendance-email"
                        v-model="form.email"
                        type="email"
                        autocomplete="email"
                        required
                    />
                    <InputError :message="errors.email" />
                </div>

                <DialogFooter>
                    <Button type="submit" :disabled="processing">
                        <Check class="size-4" />
                        {{ processing ? 'Registering…' : 'Confirm registration' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
