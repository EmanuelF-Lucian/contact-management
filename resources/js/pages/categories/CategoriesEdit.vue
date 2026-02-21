<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';

import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';

import FormInput from '../../components/FormInput.vue';

import PageHeader from '../../components/PageHeader.vue';
import Button from '../../components/ui/button/Button.vue';
import Card from '../../components/ui/card/Card.vue';
import CardContent from '../../components/ui/card/CardContent.vue';
import CardDescription from '../../components/ui/card/CardDescription.vue';
import CardHeader from '../../components/ui/card/CardHeader.vue';
import CardTitle from '../../components/ui/card/CardTitle.vue';
import { index, update } from '../../routes/categories';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Categories',
        href: index().url,
    },
    {
        title: 'Edit Category',
        href: '#',
    },
];

interface Category {
    id: number;
    name: string;
}

interface Props {
    category: Category;
}
defineProps<Props>();
</script>

<template>
    <Head title="Edit Category" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div
                class="relative mx-auto min-h-screen w-full max-w-4xl flex-1 space-y-8 md:min-h-min"
            >
                <PageHeader title="Edit Category" :show="false" />
                <section class="flex flex-col items-center gap-4 md:flex-row">
                    <div class="w-full">
                        <Card class="border border-border/50 bg-card/50">
                            <CardHeader class="border-b border-border/40">
                                <CardTitle>Category Information</CardTitle>
                                <CardDescription>
                                    Fill in the details to edit this category
                                </CardDescription>
                            </CardHeader>

                            <CardContent class="pt-1">
                                <Form
                                    v-slot="{ errors }"
                                    :action="
                                        update({ category: category.id }).url
                                    "
                                    method="put"
                                    class="space-y-6"
                                >
                                    <!-- Name Row -->

                                    <!-- First Name -->
                                    <FormInput
                                        label="Name *"
                                        name="name"
                                        id="name"
                                        placeholder="Something..."
                                        autocomplete="given-name"
                                        :message="errors.name"
                                        :defaultValue="category.name"
                                    />

                                    <!-- Actions -->
                                    <div
                                        class="flex items-center gap-3 border-t border-border/40 pt-6"
                                    >
                                        <Button type="submit" class="gap-2">
                                            Update Category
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
