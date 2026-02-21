<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Building2, Edit, Mail, MapPin, Phone, Trash2 } from 'lucide-vue-next';
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
    CardDescription,
} from '@/components/ui/card';

import { edit } from '../routes/contacts';
import type { Contact } from '../types/contact';
import DeleteAlertDialog from './DeleteAlertDialog.vue';
import Button from './ui/button/Button.vue';

defineProps<{
    contacts: {
        data: Contact[];
        links: { url: string | null; label: string; active: boolean }[];
    };
}>();

const deleteContact = (id: number) => {
    router.delete(`/contacts/${id}`);
};
</script>

<template>
    <Card
        v-for="contact in contacts.data"
        :key="contact.id"
        class="border border-border/50 bg-card/50 backdrop-blur transition-all hover:border-border hover:shadow-lg"
    >
        <CardHeader class="pb-3">
            <div class="flex items-start justify-between gap-2">
                <div class="flex-1">
                    <CardTitle class="line-clamp-2">
                        {{ contact.first_name }}
                        {{ contact.last_name }}
                    </CardTitle>
                    <CardDescription v-if="contact.category" class="mt-1">
                        {{ contact.category.name }}
                    </CardDescription>
                </div>
                <div class="flex items-center gap-1">
                    <Link :href="edit({ contact: contact.id }).url">
                        <Button variant="ghost" size="sm" class="h-8 w-8 p-0">
                            <Edit class="h-4 w-4" />
                        </Button>
                    </Link>
                    <DeleteAlertDialog @delete="deleteContact(contact.id)">
                        <template #trigger>
                            <Trash2 class="w-4 text-destructive" />
                        </template>
                    </DeleteAlertDialog>
                </div>
            </div>
        </CardHeader>

        <CardContent class="space-y-3">
            <!-- Email -->
            <div class="flex items-center gap-3">
                <Mail class="h-4 w-4 shrink-0 text-primary" />
                <a
                    :href="`mailto:${contact.email}`"
                    class="truncate text-sm text-primary hover:underline"
                >
                    {{ contact.email }}
                </a>
            </div>

            <!-- Phone -->
            <div v-if="contact.phone" class="flex items-center gap-3">
                <Phone class="h-4 w-4 shrink-0 text-primary" />
                <a
                    :href="`tel:${contact.phone}`"
                    class="text-sm text-foreground/80 hover:text-primary"
                >
                    {{ contact.phone }}
                </a>
            </div>

            <!-- Company -->
            <div v-if="contact.company" class="flex items-center gap-3">
                <Building2 class="h-4 w-4 shrink-0 text-primary" />
                <span class="text-sm text-foreground/80">{{
                    contact.company
                }}</span>
            </div>

            <!-- Address -->
            <div v-if="contact.address" class="flex items-start gap-3">
                <MapPin class="mt-0.5 h-4 w-4 shrink-0 text-primary" />
                <span class="text-sm text-foreground/80">{{
                    contact.address
                }}</span>
            </div>
        </CardContent>
    </Card>
</template>
