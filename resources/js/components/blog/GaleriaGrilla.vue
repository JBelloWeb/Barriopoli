<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = defineProps({
    fotos: { type: Array, required: true },
    hayMas: { type: Boolean, default: false },
    cargando: { type: Boolean, default: false },
});
const emit = defineEmits(['abrir', 'mas']);

const centinela = ref(null);
let observador = null;

const textoAlternativo = (foto) => {
    if (foto.descripcion) return foto.descripcion;
    const partes = ['Foto'];
    if (foto.lugar) partes.push(`de ${foto.lugar}`);
    if (foto.autor) partes.push(`por ${foto.autor.nombre}`);
    return partes.join(' ');
};

const observar = () => {
    observador?.disconnect();
    if (!centinela.value || typeof IntersectionObserver === 'undefined') return;
    observador = new IntersectionObserver(
        (entradas) => {
            if (entradas.some((e) => e.isIntersecting) && props.hayMas && !props.cargando) emit('mas');
        },
        { rootMargin: '200px' },
    );
    observador.observe(centinela.value);
};

onMounted(observar);
watch(() => props.fotos.length, observar, { flush: 'post' });
onBeforeUnmount(() => observador?.disconnect());
</script>

<template>
    <div>
        <ul class="grid grid-cols-3 gap-0.5" role="list">
            <li v-for="(foto, indice) in fotos" :key="foto.id">
                <button
                    type="button"
                    class="block aspect-square w-full overflow-hidden bg-niebla-100 focus-visible:relative focus-visible:z-10"
                    @click="emit('abrir', indice)"
                >
                    <img
                        :src="foto.miniatura_url"
                        :alt="textoAlternativo(foto)"
                        loading="lazy"
                        decoding="async"
                        class="size-full object-cover transition hover:opacity-90 motion-reduce:transition-none"
                    />
                </button>
            </li>
        </ul>
        <div v-if="hayMas" ref="centinela" class="flex justify-center p-4">
            <button
                type="button"
                class="rounded-full px-4 py-2 font-bold text-violeta-700 hover:bg-violeta-50 disabled:opacity-60"
                :disabled="cargando"
                @click="emit('mas')"
            >
                {{ cargando ? 'Cargando…' : 'Cargar más' }}
            </button>
        </div>
    </div>
</template>
