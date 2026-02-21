<script setup lang="ts">
defineProps<{
    title: string;
    subtitle: string;
    href: string;
    buttonText: string;
}>();
</script>

<template>
    <section
        class="flex flex-1 items-center justify-center rounded-lg border border-dashed border-border bg-card/50 px-4 py-16"
    >
        <div class="text-center">
            <div
                class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-primary/10"
            >
                <slot name="icon" />
            </div>
            <h3 class="mb-2 text-lg font-semibold text-foreground">
                {{ title }}
            </h3>
            <p class="mb-6 text-sm text-muted-foreground">
                {{ subtitle }}
            </p>
            <Link :href="href" as="button">
                <Button>{{ buttonText }}</Button>
            </Link>
        </div>
    </section>
</template>
