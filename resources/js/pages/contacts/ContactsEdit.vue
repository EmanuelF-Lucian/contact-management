<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';

import { Building2, List, Mail, MapPin, Phone } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import FormInput from '../../components/FormInput.vue';
import InputError from '../../components/InputError.vue';
import PageHeader from '../../components/PageHeader.vue';
import Button from '../../components/ui/button/Button.vue';
import Card from '../../components/ui/card/Card.vue';
import CardContent from '../../components/ui/card/CardContent.vue';
import CardDescription from '../../components/ui/card/CardDescription.vue';
import CardHeader from '../../components/ui/card/CardHeader.vue';
import CardTitle from '../../components/ui/card/CardTitle.vue';
import { index, update } from '../../routes/contacts';
import type { Contact } from '../../types/contact';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Contacts',
        href: index().url,
    },
    {
        title: 'Edit Contact',
        href: '#',
    },
];

interface Category {
    id: number;
    name: string;
}

interface Props {
    categories: Category[];
    contact: Contact;
}
defineProps<Props>();
</script>

<template>
    <Head title="Edit Contact" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div
                class="relative mx-auto min-h-screen w-full max-w-4xl flex-1 space-y-8 md:min-h-min"
            >
                <PageHeader title="Edit Contact" :show="false" />
                <section class="flex flex-col items-center gap-4 md:flex-row">
                    <div class="w-full">
                        <Card class="border border-border/50 bg-card/50">
                            <CardHeader class="border-b border-border/40">
                                <CardTitle>Contact Information</CardTitle>
                                <CardDescription>
                                    Fill in the details to edit the contact
                                </CardDescription>
                            </CardHeader>

                            <CardContent class="pt-1">
                                <Form
                                    v-slot="{ errors }"
                                    :action="
                                        update({ contact: contact.id }).url
                                    "
                                    method="put"
                                    class="space-y-6"
                                >
                                    <!-- Name Row -->
                                    <div
                                        class="grid grid-cols-1 gap-4 md:grid-cols-2"
                                    >
                                        <!-- First Name -->
                                        <FormInput
                                            label="First Name *"
                                            name="first_name"
                                            id="first_name"
                                            placeholder="John"
                                            autocomplete="given-name"
                                            :message="errors.first_name"
                                            :defaultValue="contact.first_name"
                                        />

                                        <!-- Last Name -->
                                        <FormInput
                                            label="Last Name *"
                                            name="last_name"
                                            id="last_name"
                                            placeholder="Doe"
                                            autocomplete="family-name"
                                            :message="errors.last_name"
                                            :defaultValue="contact.last_name"
                                        />
                                    </div>

                                    <!-- Email -->
                                    <FormInput
                                        label="Email Address *"
                                        name="email"
                                        id="email"
                                        type="email"
                                        placeholder="john@example.com"
                                        autocomplete="email"
                                        :icon="Mail"
                                        :message="errors.email"
                                        :defaultValue="contact.email"
                                    />

                                    <!-- Phone -->
                                    <FormInput
                                        label="Phone Number"
                                        name="phone"
                                        id="phone"
                                        type="tel"
                                        placeholder="+1 (555) 123-4567"
                                        autocomplete="tel"
                                        :icon="Phone"
                                        :message="errors.phone"
                                        :defaultValue="contact.phone"
                                    />

                                    <!-- Company -->
                                    <FormInput
                                        label="Company"
                                        name="company"
                                        id="company"
                                        type="text"
                                        placeholder="Acme Inc."
                                        autocomplete="organization"
                                        :icon="Building2"
                                        :message="errors.company"
                                        :defaultValue="contact.company"
                                    />

                                    <!-- Address -->
                                    <FormInput
                                        label="Address"
                                        name="address"
                                        id="address"
                                        type="text"
                                        placeholder="123 Main St, City, Country"
                                        autocomplete="street-address"
                                        :icon="MapPin"
                                        :message="errors.address"
                                        :defaultValue="contact.address"
                                    />

                                    <!-- Category -->
                                    <div class="space-y-2">
                                        <label
                                            class="flex items-center gap-2 text-sm font-medium text-foreground"
                                        >
                                            <List class="h-4 w-4" />
                                            Category
                                        </label>
                                        <select
                                            name="category_id"
                                            class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm text-foreground ring-offset-background placeholder:text-muted-foreground focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:outline-none"
                                        >
                                            <option value="">
                                                Select a category
                                            </option>
                                            <option
                                                v-for="category in categories"
                                                :key="category.id"
                                                :value="category.id"
                                                :selected="
                                                    category.id ===
                                                    contact.category_id
                                                "
                                            >
                                                {{ category.name }}
                                            </option>
                                        </select>
                                        <InputError
                                            :message="errors.category_id"
                                        />
                                    </div>

                                    <!-- Actions -->
                                    <div
                                        class="flex items-center gap-3 border-t border-border/40 pt-6"
                                    >
                                        <Button type="submit" class="gap-2">
                                            Update Contact
                                        </Button>
                                        <Link :href="index().url" as="button">
                                            <Button variant="outline">
                                                Cancel
                                            </Button>
                                        </Link>
                                    </div>
                                </Form>
                            </CardContent>
                        </Card>
                    </div>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
