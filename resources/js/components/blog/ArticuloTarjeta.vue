<script setup>
import Onda from '@/components/marca/Onda.vue';

defineProps({ articulo: { type: Object, required: true } });
defineEmits(['abrir']);
</script>

<template>
    <button
        type="button"
        class="group block w-full overflow-hidden rounded-tarjeta bg-white text-left shadow-tarjeta transition hover:-translate-y-0.5 active:scale-[0.99] motion-reduce:transition-none"
        @click="$emit('abrir', articulo)"
    >
        <div class="relative aspect-video overflow-hidden bg-durazno-200">
            <img
                v-if="articulo.imagen_url"
                :src="articulo.imagen_url"
                alt=""
                loading="lazy"
                decoding="async"
                class="size-full object-cover transition duration-300 group-hover:scale-[1.03] motion-reduce:transition-none"
            />
            <Onda v-else class="absolute inset-y-0 left-0 h-full text-durazno-400" />
        </div>
        <div class="p-4">
            <h3 class="titulo-marca text-xl text-violeta-700">{{ articulo.titulo }}</h3>
            <p class="mt-1 line-clamp-2 text-niebla-600">{{ articulo.bajada }}</p>
        </div>
    </button>
</template>
