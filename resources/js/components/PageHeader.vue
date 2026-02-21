<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';
import Button from './ui/button/Button.vue';

defineProps<{
    title: string;
    subtitle?: string;
    href?: string;
    buttonTitle?: string;
    show: boolean;
}>();
</script>

<template>
    <header
        class="flex flex-col items-center justify-between gap-4 md:flex-row"
    >
        <div>
            <h1
                class="text-center text-2xl font-bold tracking-tight md:text-start"
            >
                {{ title }}
            </h1>
            <p>{{ subtitle }}</p>
        </div>
        <Link :href="href" as="button">
            <Button v-if="show" class="gap-2">
                <Plus class="h-4 w-4" />
                {{ buttonTitle }}
            </Button>
        </Link>
    </header>
</template>
