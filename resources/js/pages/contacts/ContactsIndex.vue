<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';

import { debounce } from 'lodash';
import { Mail, SearchIcon } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

import {
    InputGroup,
    InputGroupAddon,
    InputGroupInput,
} from '@/components/ui/input-group';

import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import ContactCard from '../../components/ContactCard.vue';
import EmptyContent from '../../components/EmptyContent.vue';
import PageHeader from '../../components/PageHeader.vue';
import Pagination from '../../components/Pagination.vue';
import { create, index } from '../../routes/contacts';
import type { Category } from '../../types/category';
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
];

const page = usePage<{
    filters: {
        search?: string;
        category?: string;
    };
}>();

const props = defineProps<{
    contacts: {
        data: Contact[];
        links: {
            url: string | null;
            label: string;
            active: boolean;
        }[];
    };
    categories: Category[];
}>();

const search = ref<string>(page.props.filters.search ?? '');
const selectedCategory = ref<string>(page.props.filters.category ?? 'all');

const applyFilters = (overrides: Record<string, string | number> = {}) => {
    const params: Record<string, string | number> = {
        search: search.value,
    };

    if (selectedCategory.value && selectedCategory.value !== 'all') {
        params.category = selectedCategory.value;
    }

    router.get(
        '/contacts',
        {
            ...params,
            ...overrides,
        },
        {
            preserveState: true,
            replace: true,
            preserveScroll: true,
            only: ['contacts'],
        },
    );
};

const debounceFilters = debounce(() => applyFilters(), 500);

watch(search, () => debounceFilters(), { flush: 'post' });

watch(selectedCategory, () => applyFilters());

const hasContacts = computed(() => props.contacts.data.length > 0);
</script>

<template>
    <Head title="Contacts" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div class="relative min-h-screen flex-1 space-y-8 md:min-h-min">
                <PageHeader
                    title="Your Contacts"
                    subtitle="Manage your contacts and keep them organized."
                    :href="create().url"
                    button-title="Add Contact"
                    :show="true"
                />

                <section class="flex flex-col items-center gap-4 md:flex-row">
                    <!-- Search -->

                    <InputGroup class="max-w-xl">
                        <InputGroupInput
                            v-model="search"
                            placeholder="Search by name, email..."
                        />
                        <InputGroupAddon>
                            <SearchIcon />
                        </InputGroupAddon>
                    </InputGroup>

                    <!-- Filter by category -->

                    <Select v-model="selectedCategory">
                        <SelectTrigger>
                            <SelectValue placeholder="Select a category" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All </SelectItem>
                            <SelectItem
                                v-for="category in categories"
                                :key="category.id"
                                :value="category.id.toString()"
                            >
                                {{ category.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </section>

                <!-- Empty state -->
                <EmptyContent
                    v-if="!hasContacts"
                    title="No contacts found"
                    subtitle="Start adding your contacts to see them here."
                    :href="create().url"
                    button-text="Add Contact"
                >
                    <template #icon>
                        <Mail class="h-8 w-8 text-primary" />
                    </template>
                </EmptyContent>

                <!-- Contacts grid -->
                <div
                    v-else
                    class="grid auto-rows-max gap-4 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <ContactCard :contacts="contacts" />
                </div>
                <!-- Pagination -->
                <div class="mt-4 flex justify-end">
                    <Pagination :links="contacts.links" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
