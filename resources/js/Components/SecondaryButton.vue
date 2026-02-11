<script setup lang="ts">
withDefaults(
    defineProps<{
        type?: 'button' | 'submit' | 'reset';
    }>(),
    {
        type: 'button',
    },
);
</script>

<template>
    <button
        :type="type"
        class="inline-flex items-center justify-center rounded-lg border-2 border-[#1a75b5] bg-white px-4 py-2 text-sm font-semibold text-[#1a75b5] transition duration-150 ease-in-out hover:bg-[#1a75b5] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#1a75b5] focus:ring-offset-2 disabled:opacity-25"
    >
        <slot />
    </button>
</template>
