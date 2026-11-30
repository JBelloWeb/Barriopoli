<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    autor: { type: Object, default: null },
    claro: { type: Boolean, default: false },
});
</script>

<template>
    <template v-if="autor">
        <Link
            v-if="autor.emprendimiento_id"
            :href="`/emprendimientos/${autor.emprendimiento_id}`"
            class="font-bold underline-offset-4 hover:underline"
            :class="claro ? 'text-durazno-200' : 'text-violeta-700'"
            >{{ autor.nombre }}</Link
        >
        <span v-else class="font-bold">{{ autor.nombre }}</span>
    </template>
</template>
