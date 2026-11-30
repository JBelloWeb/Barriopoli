<script setup>
import { computed, ref } from 'vue';
import Modal from '@/components/ui/Modal.vue';
import Icono from '@/components/ui/Icono.vue';
import AutorBlog from '@/components/blog/AutorBlog.vue';
import { formatearFechaLarga } from '@/lib/fechas';

const indice = defineModel({ type: Number, default: null });
const props = defineProps({
    fotos: { type: Array, required: true },
    hayMas: { type: Boolean, default: false },
});
const emit = defineEmits(['mas']);

const abierto = computed({
    get: () => indice.value !== null && Boolean(props.fotos[indice.value]),
    set: (valor) => {
        if (!valor) indice.value = null;
    },
});
const foto = computed(() => (indice.value === null ? null : (props.fotos[indice.value] ?? null)));
const hayAnterior = computed(() => indice.value > 0);
const haySiguiente = computed(() => indice.value < props.fotos.length - 1 || props.hayMas);
const contador = computed(() => `${indice.value + 1} de ${props.fotos.length}${props.hayMas ? '+' : ''}`);

const anterior = () => {
    if (hayAnterior.value) indice.value -= 1;
};

const siguiente = () => {
    if (indice.value < props.fotos.length - 1) indice.value += 1;
    else if (props.hayMas) emit('mas');
};

const alPresionarTecla = (evento) => {
    if (evento.key === 'ArrowLeft') anterior();
    if (evento.key === 'ArrowRight') siguiente();
};

const inicioX = ref(null);
const empezar = (evento) => {
    inicioX.value = evento.clientX;
};
const terminar = (evento) => {
    if (inicioX.value === null) return;
    const delta = evento.clientX - inicioX.value;
    inicioX.value = null;
    if (delta > 50) anterior();
    if (delta < -50) siguiente();
};
</script>

<template>
    <Modal
        v-model="abierto"
        :etiqueta="foto?.descripcion || 'Foto del barrio'"
        oscuro
        ancho="max-w-3xl"
        @tecla="alPresionarTecla"
    >
        <figure v-if="foto" class="flex flex-col">
            <div
                class="relative flex touch-pan-y select-none items-center justify-center bg-tinta"
                @pointerdown="empezar"
                @pointerup="terminar"
                @pointercancel="inicioX = null"
            >
                <img
                    :src="foto.miniatura_url"
                    alt=""
                    aria-hidden="true"
                    class="absolute inset-0 size-full scale-110 object-cover opacity-40 blur-xl"
                />
                <img
                    :key="foto.id"
                    :src="foto.imagen_url"
                    :alt="foto.descripcion || ''"
                    :width="foto.ancho"
                    :height="foto.alto"
                    class="relative max-h-[60dvh] w-auto max-w-full object-contain"
                    draggable="false"
                />
                <button
                    v-if="hayAnterior"
                    type="button"
                    class="absolute left-2 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full bg-violeta-900/60 text-papel backdrop-blur hover:bg-violeta-800"
                    aria-label="Foto anterior"
                    @click="anterior"
                >
                    <Icono nombre="atras" />
                </button>
                <button
                    v-if="haySiguiente"
                    type="button"
                    class="absolute right-2 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full bg-violeta-900/60 text-papel backdrop-blur hover:bg-violeta-800"
                    aria-label="Foto siguiente"
                    @click="siguiente"
                >
                    <Icono nombre="chevron" />
                </button>
            </div>
            <figcaption class="space-y-2 px-5 pb-6 pt-4 sm:px-6">
                <p class="text-xs font-bold uppercase tracking-wide text-lila-200" aria-live="polite">{{ contador }}</p>
                <p v-if="foto.descripcion" class="text-lg">{{ foto.descripcion }}</p>
                <dl class="grid gap-1 text-sm text-lila-100">
                    <div class="flex items-center gap-2">
                        <dt class="sr-only">Fecha</dt>
                        <Icono nombre="calendario" class="size-4" />
                        <dd>
                            <time :datetime="foto.fecha">{{ formatearFechaLarga(foto.fecha) }}</time>
                        </dd>
                    </div>
                    <div v-if="foto.lugar" class="flex items-center gap-2">
                        <dt class="sr-only">Lugar</dt>
                        <Icono nombre="pin" class="size-4" />
                        <dd>{{ foto.lugar }}</dd>
                    </div>
                    <div v-if="foto.autor" class="flex items-center gap-2">
                        <dt class="sr-only">Autor</dt>
                        <Icono nombre="usuario" class="size-4" />
                        <dd><AutorBlog :autor="foto.autor" claro /></dd>
                    </div>
                </dl>
            </figcaption>
        </figure>
    </Modal>
</template>
