<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Donut } from '@unovis/ts';
import { VisDonut, VisSingleContainer } from '@unovis/vue';
import { Users, FolderOpen, TrendingUp, Mail } from 'lucide-vue-next';
import Button from '@/components/ui/button/Button.vue';
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
    CardDescription,
} from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import * as categories from '../routes/categories';
import * as contacts from '../routes/contacts';
import type { Contact } from '../types/contact';
import {
    ChartContainer,
    ChartTooltip,
    ChartTooltipContent,
    componentToString,
} from '@/components/ui/chart';
import type { ChartConfig } from '@/components/ui/chart';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
];

const page = usePage();
const userName = page.props.auth.user.name;

const props = defineProps<{
    totalContacts: number;
    totalCategories: number;
    latestContacts: Contact[];
    contactsByCategory: { category: string; count: number }[];
}>();

// Chart config
const chartData = props.contactsByCategory.map((item, index) => ({
    category: item.category,
    count: item.count,
    fill: `var(--chart-${(index % 5) + 1})`,
}));

type ChartData = (typeof chartData)[number];

const chartConfig = {
    count: { label: 'Contacts', color: undefined },
    ...Object.fromEntries(
        props.contactsByCategory.map((item, index) => [
            item.category,
            { label: item.category, color: `var(--chart-${(index % 5) + 1})` },
        ]),
    ),
} satisfies ChartConfig;
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <!-- Empty State -->
            <div
                v-if="!totalContacts"
                class="flex flex-1 items-center justify-center rounded-lg border border-dashed border-border bg-card/50 px-4 py-16"
            >
                <div class="max-w-md text-center">
                    <div
                        class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-primary/10"
                    >
                        <Mail class="h-8 w-8 text-primary" />
                    </div>
                    <h2 class="mb-2 text-2xl font-bold">
                        Welcome, {{ userName }}!
                    </h2>
                    <p class="mb-6 text-muted-foreground">
                        Get started by creating your first category, then add
                        your contacts.
                    </p>
                    <div class="flex justify-center gap-3">
                        <Link :href="categories.create().url">
                            <Button>Create Category</Button>
                        </Link>
                        <Link :href="contacts.create().url">
                            <Button variant="outline">Add Contact</Button>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Dashboard with data -->
            <template v-else>
                <!-- Greeting -->
                <div class="mb-2">
                    <h1 class="text-3xl font-bold tracking-tight">
                        Welcome back, {{ userName }}! 👋
                    </h1>
                    <p class="text-muted-foreground">
                        Here's an overview of your contacts
                    </p>
                </div>

                <!-- Stat Cards -->
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    <Card>
                        <CardHeader
                            class="flex flex-row items-center justify-between space-y-0 pb-2"
                        >
                            <CardTitle class="text-sm font-medium"
                                >Total Contacts</CardTitle
                            >
                            <Users class="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold">
                                {{ totalContacts }}
                            </div>
                            <p class="text-xs text-muted-foreground">
                                All your contacts
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader
                            class="flex flex-row items-center justify-between space-y-0 pb-2"
                        >
                            <CardTitle class="text-sm font-medium"
                                >Categories</CardTitle
                            >
                            <FolderOpen class="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold">
                                {{ totalCategories }}
                            </div>
                            <p class="text-xs text-muted-foreground">
                                Organized groups
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader
                            class="flex flex-row items-center justify-between space-y-0 pb-2"
                        >
                            <CardTitle class="text-sm font-medium"
                                >Avg per Category</CardTitle
                            >
                            <TrendingUp class="h-4 w-4 text-muted-foreground" />
                        </CardHeader>
                        <CardContent>
                            <div class="text-2xl font-bold">
                                {{
                                    Math.round(totalContacts / totalCategories)
                                }}
                            </div>
                            <p class="text-xs text-muted-foreground">
                                Contacts per group
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader
                            class="flex flex-row items-center justify-between space-y-0 pb-2"
                        >
                            <CardTitle class="text-sm font-medium"
                                >Quick Actions</CardTitle
                            >
                        </CardHeader>
                        <CardContent class="flex gap-2">
                            <Link :href="contacts.create().url">
                                <Button size="sm" class="text-xs"
                                    >Add Contact</Button
                                >
                            </Link>
                            <Link :href="categories.create().url">
                                <Button
                                    size="sm"
                                    variant="outline"
                                    class="text-xs"
                                    >Add Category</Button
                                >
                            </Link>
                        </CardContent>
                    </Card>
                </div>

                <!-- Chart + Recent -->
                <div class="grid gap-4 md:grid-cols-2">
                    <!-- Chart -->
                    <Card>
                        <CardHeader>
                            <CardTitle>Contacts by Category</CardTitle>
                            <CardDescription
                                >Distribution across your
                                categories</CardDescription
                            >
                        </CardHeader>
                        <CardContent>
                            <ChartContainer
                                :config="chartConfig"
                                class="mx-auto aspect-square max-h-75"
                            >
                                <VisSingleContainer
                                    :data="chartData"
                                    :margin="{ top: 20, bottom: 20 }"
                                >
                                    <VisDonut
                                        :value="(d: ChartData) => d.count"
                                        :color="
                                            (d: ChartData) =>
                                                chartConfig[
                                                    d.category as keyof typeof chartConfig
                                                ].color
                                        "
                                        :arc-width="25"
                                    />
                                    <ChartTooltip
                                        :triggers="{
                                            [Donut.selectors.segment]:
                                                componentToString(
                                                    chartConfig,
                                                    ChartTooltipContent,
                                                    { hideLabel: true },
                                                )!,
                                        }"
                                    />
                                </VisSingleContainer>
                            </ChartContainer>
                        </CardContent>
                    </Card>

                    <!-- Recent Contacts -->
                    <Card>
                        <CardHeader
                            class="flex flex-row items-center justify-between"
                        >
                            <div>
                                <CardTitle>Recent Contacts</CardTitle>
                                <CardDescription
                                    >Your latest additions</CardDescription
                                >
                            </div>
                            <Link :href="contacts.index().url">
                                <Button variant="ghost" size="sm"
                                    >View All</Button
                                >
                            </Link>
                        </CardHeader>
                        <CardContent>
                            <div class="space-y-3">
                                <div
                                    v-for="contact in latestContacts"
                                    :key="contact.id"
                                    class="flex items-center justify-between border-b border-border/40 pb-3 last:border-0 last:pb-0"
                                >
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-medium">
                                            {{ contact.first_name }}
                                            {{ contact.last_name }}
                                        </p>
                                        <p
                                            class="truncate text-sm text-muted-foreground"
                                        >
                                            {{ contact.email }}
                                        </p>
                                    </div>
                                    <span
                                        v-if="contact.category"
                                        class="ml-2 rounded-full bg-primary/10 px-2 py-1 text-xs whitespace-nowrap text-primary"
                                    >
                                        {{ contact.category.name }}
                                    </span>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </template>
        </div>
    </AppLayout>
</template>
