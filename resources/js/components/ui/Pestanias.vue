<script setup>
import { nextTick, ref } from 'vue';
import Icono from '@/components/ui/Icono.vue';

const activa = defineModel({ type: String, required: true });
const props = defineProps({
    pestanias: { type: Array, required: true },
    prefijo: { type: String, default: 'pestania' },
});

const botones = ref([]);

const elegir = async (indice) => {
    const total = props.pestanias.length;
    const destino = props.pestanias[(indice + total) % total];
    activa.value = destino.id;
    await nextTick();
    botones.value[(indice + total) % total]?.focus();
};

const alPresionarTecla = (evento, indice) => {
    const acciones = {
        ArrowRight: () => elegir(indice + 1),
        ArrowLeft: () => elegir(indice - 1),
        Home: () => elegir(0),
        End: () => elegir(props.pestanias.length - 1),
    };
    if (!acciones[evento.key]) return;
    evento.preventDefault();
    acciones[evento.key]();
};
</script>

<template>
    <div role="tablist" class="flex border-b border-lila-200">
        <button
            v-for="(pestania, indice) in props.pestanias"
            :id="`${props.prefijo}-${pestania.id}`"
            :key="pestania.id"
            :ref="(el) => (botones[indice] = el)"
            type="button"
            role="tab"
            :aria-selected="activa === pestania.id"
            :aria-controls="`${props.prefijo}-panel-${pestania.id}`"
            :tabindex="activa === pestania.id ? 0 : -1"
            class="relative flex min-h-12 flex-1 items-center justify-center gap-2 font-bold transition-colors motion-reduce:transition-none"
            :class="activa === pestania.id ? 'text-violeta-700' : 'text-niebla-600 hover:text-violeta-600'"
            @click="activa = pestania.id"
            @keydown="alPresionarTecla($event, indice)"
        >
            <Icono v-if="pestania.icono" :nombre="pestania.icono" class="size-5" />
            {{ pestania.etiqueta }}
            <span
                class="absolute inset-x-4 -bottom-px h-1 rounded-full bg-lila-400 transition-transform duration-200 motion-reduce:transition-none"
                :class="activa === pestania.id ? 'scale-x-100' : 'scale-x-0'"
                aria-hidden="true"
            ></span>
        </button>
    </div>
</template>
