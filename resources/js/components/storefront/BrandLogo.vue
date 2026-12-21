<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

// This component accepts one optional prop called "inverted".
// false (default): dark text, for light backgrounds (the header).
// true: white text, for dark backgrounds (the footer).
withDefaults(defineProps<{ inverted?: boolean }>(), {
    inverted: false,
});
</script>

<template>
    <!-- The whole logo is a link to the homepage -->
    <Link href="/" class="inline-flex items-center gap-2.5" aria-label="Fab & Bric Clothing, home">
        <!-- The square badge. Replace this span with an <img> when the official logo is ready. -->
        <span
            class="flex size-9 items-center justify-center rounded-md bg-primary font-display text-sm font-bold tracking-tight text-primary-foreground"
        >
            F&amp;B
        </span>

        <span class="leading-none">
            <span class="block font-display text-base font-bold" :class="inverted ? 'text-white' : 'text-foreground'">
                Fab &amp; Bric
            </span>
            <span
                class="mt-1 block text-[10px] font-medium uppercase tracking-[0.14em]"
                :class="inverted ? 'text-white/70' : 'text-muted-foreground'"
            >
                Clothing
            </span>
        </span>
    </Link>
</template>
