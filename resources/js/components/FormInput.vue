<script setup lang="ts">
import InputError from './InputError.vue';
import Input from './ui/input/Input.vue';

defineProps({
    label: String,
    type: {
        type: String,
        default: 'text',
    },
    name: String,
    id: String,
    placeholder: String,
    message: String,
    autocomplete: String,
    icon: [Object, Function],
    defaultValue: {
        type: [String, Number],
        default: '',
    },
});
</script>

<template>
    <div class="space-y-2">
        <label
            class="flex items-center gap-2 text-sm font-medium text-foreground"
        >
            <component v-if="icon" :is="icon" class="h-4 w-4" />
            {{ label }}
        </label>
        <Input
            :type="type"
            :name="name"
            :id="id"
            :placeholder="placeholder"
            :autocomplete="autocomplete"
            class="bg-background"
            :default-value="defaultValue"
        />
        <InputError :message="message" />
    </div>
</template>
