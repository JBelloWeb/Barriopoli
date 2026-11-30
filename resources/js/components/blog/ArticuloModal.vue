<script setup>
import { computed } from 'vue';
import Modal from '@/components/ui/Modal.vue';
import Esqueleto from '@/components/ui/Esqueleto.vue';
import AutorBlog from '@/components/blog/AutorBlog.vue';
import { formatearFechaLarga } from '@/lib/fechas';

const abierto = defineModel({ type: Boolean, default: false });
const props = defineProps({
    articulo: { type: Object, default: null },
});
defineEmits(['cerrar']);

const parrafos = computed(() =>
    (props.articulo?.cuerpo ?? '')
        .split(/\n\s*\n/)
        .map((p) => p.trim())
        .filter(Boolean),
);
const cargandoCuerpo = computed(() => props.articulo && props.articulo.cuerpo === undefined);
</script>

<template>
    <Modal v-model="abierto" :etiqueta="articulo?.titulo ?? 'Artículo'" @cerrar="$emit('cerrar')">
        <article v-if="articulo">
            <img
                v-if="articulo.imagen_url"
                :src="articulo.imagen_url"
                alt=""
                class="aspect-video w-full bg-durazno-200 object-cover"
            />
            <div class="px-5 pb-8 pt-5 sm:px-8">
                <h2 class="titulo-marca pr-12 text-3xl text-violeta-700">{{ articulo.titulo }}</h2>
                <p class="mt-2 text-sm text-niebla-600">
                    <template v-if="articulo.autor">Por <AutorBlog :autor="articulo.autor" /> · </template>
                    <time :datetime="articulo.publicado_at">{{ formatearFechaLarga(articulo.publicado_at) }}</time>
                </p>
                <p class="mt-4 text-lg font-semibold text-violeta-900">{{ articulo.bajada }}</p>
                <div v-if="cargandoCuerpo" class="mt-4 space-y-3" aria-busy="true">
                    <Esqueleto class="h-4 w-full" />
                    <Esqueleto class="h-4 w-11/12" />
                    <Esqueleto class="h-4 w-4/5" />
                </div>
                <div v-else class="mt-4 space-y-4 leading-relaxed text-tinta">
                    <p v-for="(parrafo, indice) in parrafos" :key="indice" class="whitespace-pre-line">{{ parrafo }}</p>
                </div>
            </div>
        </article>
    </Modal>
</template>
