<script setup>
import { computed } from 'vue';
import { usePage, useRemember, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import MapaLayout from '@/layouts/MapaLayout.vue';
import FavoritoBoton from '@/components/FavoritoBoton.vue';
import MiBarrioBoton from '@/components/MiBarrioBoton.vue';
import SiluetaBarrio from '@/components/marca/SiluetaBarrio.vue';
import BlogBarrio from '@/components/blog/BlogBarrio.vue';
import Icono from '@/components/ui/Icono.vue';
import { nombreLegible } from '@/lib/texto';

defineOptions({ layout: [AppLayout, MapaLayout] });

const props = defineProps({
    barrio: { type: Object, required: true },
    eventos: { type: Array, default: () => [] },
});

const page = usePage();
const nombre = computed(() => nombreLegible(props.barrio.nombre));
const blogAbierto = useRemember(false, `blog-abierto:${props.barrio.id}`);
</script>

<template>
    <div
        class="pointer-events-auto relative mx-auto max-w-md rounded-tarjeta bg-white/95 p-4 shadow-flotante backdrop-blur"
    >
        <div class="flex items-center gap-3">
            <SiluetaBarrio
                :key="barrio.id"
                :geojson="barrio.geojson"
                :contornos="3"
                :separacion="0.15"
                class="size-14 shrink-0"
            />
            <div class="min-w-0 flex-1">
                <h1 class="titulo-marca truncate text-2xl text-violeta-700">{{ nombre }}</h1>
                <p class="text-sm font-semibold text-niebla-600">
                    Comuna {{ barrio.comuna }} · {{ eventos.length }} {{ eventos.length === 1 ? 'evento' : 'eventos' }}
                </p>
            </div>
            <Link
                v-if="page.props.auth.puede.publicar"
                href="/eventos/crear"
                class="grid size-14 shrink-0 place-items-center rounded-full bg-violeta-700 text-durazno-200 shadow-flotante transition hover:bg-violeta-800 active:scale-95 motion-reduce:transition-none"
                :aria-label="`Publicar un evento en ${nombre}`"
            >
                <Icono nombre="mas" class="size-7" />
            </Link>
        </div>
        <div class="mt-3 flex items-center gap-2">
            <template v-if="page.props.auth.user">
                <MiBarrioBoton :barrio="barrio" />
                <FavoritoBoton :barrio="barrio" />
            </template>
            <button
                type="button"
                class="ml-auto flex min-h-11 items-center gap-2 rounded-full bg-durazno-200 px-4 font-bold text-violeta-700 transition hover:bg-durazno-400/60 active:scale-95 motion-reduce:transition-none"
                :aria-expanded="blogAbierto"
                @click="blogAbierto = !blogAbierto"
            >
                <Icono nombre="libro" class="size-5" />
                Blog
            </button>
        </div>
    </div>
    <BlogBarrio :key="barrio.id" v-model="blogAbierto" :barrio="barrio" />
</template>
