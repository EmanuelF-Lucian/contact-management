<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

import { Edit, Mail, Trash2 } from 'lucide-vue-next';
import { computed } from 'vue';

import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import DeleteAlertDialog from '../../components/DeleteAlertDialog.vue';
import EmptyContent from '../../components/EmptyContent.vue';
import PageHeader from '../../components/PageHeader.vue';
import Button from '../../components/ui/button/Button.vue';
import Card from '../../components/ui/card/Card.vue';
import CardContent from '../../components/ui/card/CardContent.vue';
import CardHeader from '../../components/ui/card/CardHeader.vue';
import CardTitle from '../../components/ui/card/CardTitle.vue';
import { create, edit } from '../../routes/categories';
import type { Category } from '../../types/category';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Categories',
        href: '#',
    },
];

const props = defineProps<{
    categories: Category[];
    // contacts_count: number;
}>();

const hasCategories = computed(() => props.categories.length);

const deleteCategory = (id: number) => {
    router.delete(`/categories/${id}`);
};
</script>

<template>
    <Head title="Categories" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div class="relative min-h-screen flex-1 space-y-8 md:min-h-min">
                <PageHeader
                    title="Your Categories"
                    subtitle="Your categories helps you to manage your contacts and keep them organized."
                    :href="create().url"
                    button-title="Add Category"
                    :show="true"
                />

                <!-- Empty state -->
                <EmptyContent
                    v-if="!hasCategories"
                    title="No category found"
                    subtitle="Start adding your categories to see them here."
                    :href="create().url"
                    button-text="Add Contact"
                >
                    <template #icon>
                        <Mail class="h-8 w-8 text-primary" />
                    </template>
                </EmptyContent>

                <!-- Categories grid -->
                <div
                    v-else
                    class="grid auto-rows-max gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
                >
                    <Link
                        v-for="category in categories"
                        :key="category.id"
                        :href="`/contacts?category=${category.id}`"
                    >
                        <Card>
                            <CardHeader>
                                <div class="flex items-center justify-between">
                                    <CardTitle>{{ category.name }}</CardTitle>
                                    <div
                                        class="flex items-center gap-1"
                                        @click.prevent
                                    >
                                        <Link
                                            :href="
                                                edit({ category: category.id })
                                                    .url
                                            "
                                        >
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                class="h-8 w-8 p-0"
                                            >
                                                <Edit class="h-4 w-4" />
                                            </Button>
                                        </Link>
                                        <DeleteAlertDialog
                                            @delete="
                                                deleteCategory(category.id)
                                            "
                                        >
                                            <template #trigger>
                                                <Trash2
                                                    class="w-4 text-destructive"
                                                />
                                            </template>
                                        </DeleteAlertDialog>
                                    </div>
                                </div>
                            </CardHeader>
                            <CardContent class="text-muted-foreground">
                                You have
                                <span class="font-bold text-primary">
                                    {{ category.contacts_count }}
                                </span>
                                contacts in this category
                            </CardContent>
                        </Card>
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
