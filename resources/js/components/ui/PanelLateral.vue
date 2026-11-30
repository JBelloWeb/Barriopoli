<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import Icono from '@/components/ui/Icono.vue';

const abierto = defineModel({ type: Boolean, default: false });
const props = defineProps({
    titulo: { type: String, required: true },
    destino: { type: String, default: 'body' },
});

const consulta = typeof window !== 'undefined' ? window.matchMedia('(min-width: 48rem)') : null;
const esEscritorio = ref(consulta?.matches ?? false);
const alCambiarMedida = (evento) => (esEscritorio.value = evento.matches);

const altura = ref('media');
const desplazamiento = ref(0);
let inicioY = null;

const empezar = (evento) => {
    if (esEscritorio.value) return;
    inicioY = evento.clientY;
    evento.currentTarget.setPointerCapture(evento.pointerId);
};

const mover = (evento) => {
    if (inicioY !== null) desplazamiento.value = evento.clientY - inicioY;
};

const soltar = () => {
    const delta = desplazamiento.value;
    if (inicioY !== null && Math.abs(delta) < 8) {
        altura.value = altura.value === 'media' ? 'completa' : 'media';
    } else if (delta < -60) {
        altura.value = 'completa';
    } else if (delta > 60) {
        if (altura.value === 'completa') altura.value = 'media';
        else abierto.value = false;
    }
    desplazamiento.value = 0;
    inicioY = null;
};

const alPresionarTecla = (evento) => {
    if (evento.key === 'Escape' && !document.querySelector('[aria-modal="true"]')) abierto.value = false;
};

watch(abierto, (valor) => {
    if (valor) {
        altura.value = 'media';
        window.addEventListener('keydown', alPresionarTecla);
    } else {
        window.removeEventListener('keydown', alPresionarTecla);
    }
});

const estiloArrastre = computed(() => {
    if (desplazamiento.value <= 0) return undefined;
    return { transform: `translateY(${desplazamiento.value}px)` };
});

const montado = ref(false);
onMounted(() => {
    montado.value = true;
    consulta?.addEventListener('change', alCambiarMedida);
    if (abierto.value) window.addEventListener('keydown', alPresionarTecla);
});

onBeforeUnmount(() => {
    consulta?.removeEventListener('change', alCambiarMedida);
    window.removeEventListener('keydown', alPresionarTecla);
});
</script>

<template>
    <Teleport v-if="montado" :to="props.destino" defer>
        <Transition
            :enter-from-class="esEscritorio ? '-translate-x-[110%]' : 'translate-y-full'"
            :leave-to-class="esEscritorio ? '-translate-x-[110%]' : 'translate-y-full'"
            enter-active-class="transition-transform duration-[240ms] ease-[var(--ease-marca)] motion-reduce:transition-none"
            leave-active-class="transition-transform duration-200 ease-in motion-reduce:transition-none"
        >
            <section
                v-if="abierto"
                :role="esEscritorio ? 'complementary' : 'dialog'"
                :aria-label="props.titulo"
                class="pointer-events-auto absolute inset-x-0 bottom-0 z-30 flex flex-col rounded-t-[1.75rem] bg-papel shadow-flotante md:inset-x-auto md:bottom-3 md:left-3 md:top-3 md:h-auto md:w-[400px] md:rounded-[1.75rem]"
                :class="[
                    altura === 'completa' ? 'h-[calc(100%-0.75rem)]' : 'h-[55%]',
                    desplazamiento ? '' : 'transition-[height] duration-200 motion-reduce:transition-none',
                ]"
                :style="estiloArrastre"
            >
                <div
                    class="flex cursor-grab touch-none justify-center pb-1 pt-3 md:hidden"
                    role="button"
                    tabindex="0"
                    :aria-label="altura === 'media' ? 'Expandir el panel' : 'Achicar el panel'"
                    @pointerdown="empezar"
                    @pointermove="mover"
                    @pointerup="soltar"
                    @pointercancel="soltar"
                    @keydown.enter.prevent="altura = altura === 'media' ? 'completa' : 'media'"
                    @keydown.space.prevent="altura = altura === 'media' ? 'completa' : 'media'"
                >
                    <span class="h-1.5 w-12 rounded-full bg-niebla-300"></span>
                </div>
                <header class="flex items-center justify-between gap-2 px-5 md:pt-4">
                    <h2 class="titulo-marca truncate pt-1 text-2xl text-violeta-700">{{ props.titulo }}</h2>
                    <button
                        type="button"
                        class="-mr-2 grid size-11 shrink-0 place-items-center rounded-full text-violeta-700 hover:bg-violeta-50"
                        aria-label="Cerrar el panel"
                        @click="abierto = false"
                    >
                        <Icono nombre="cerrar" />
                    </button>
                </header>
                <div class="flex min-h-0 flex-1 flex-col">
                    <slot />
                </div>
            </section>
        </Transition>
    </Teleport>
</template>
