<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import Icono from '@/components/ui/Icono.vue';

const abierto = defineModel({ type: Boolean, default: false });
const props = defineProps({
    etiqueta: { type: String, required: true },
    oscuro: { type: Boolean, default: false },
    ancho: { type: String, default: 'max-w-2xl' },
});
const emit = defineEmits(['cerrar', 'tecla']);

const caja = ref(null);
const montado = ref(false);
let enfocadoAntes = null;

const ENFOCABLES =
    'a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])';

const cerrar = () => {
    abierto.value = false;
    emit('cerrar');
};

const atraparFoco = (evento) => {
    const elementos = [...caja.value.querySelectorAll(ENFOCABLES)];
    if (!elementos.length) return;
    const primero = elementos[0];
    const ultimo = elementos[elementos.length - 1];
    if (evento.shiftKey && document.activeElement === primero) {
        evento.preventDefault();
        ultimo.focus();
    } else if (!evento.shiftKey && document.activeElement === ultimo) {
        evento.preventDefault();
        primero.focus();
    }
};

const alPresionarTecla = (evento) => {
    if (evento.key === 'Escape') {
        evento.preventDefault();
        cerrar();
    } else if (evento.key === 'Tab') {
        atraparFoco(evento);
    } else {
        emit('tecla', evento);
    }
};

const activar = async () => {
    enfocadoAntes = document.activeElement;
    document.documentElement.style.overflow = 'hidden';
    window.addEventListener('keydown', alPresionarTecla);
    await nextTick();
    caja.value?.focus();
};

const desactivar = () => {
    document.documentElement.style.overflow = '';
    window.removeEventListener('keydown', alPresionarTecla);
    if (enfocadoAntes instanceof HTMLElement && document.contains(enfocadoAntes)) enfocadoAntes.focus();
    enfocadoAntes = null;
};

watch(abierto, (valor) => (valor ? activar() : desactivar()));

onMounted(() => {
    montado.value = true;
    if (abierto.value) activar();
});

onBeforeUnmount(() => {
    if (abierto.value) desactivar();
});
</script>

<template>
    <Teleport v-if="montado" to="body">
        <Transition
            enter-active-class="transition duration-200 ease-out motion-reduce:transition-none"
            enter-from-class="opacity-0"
            leave-active-class="transition duration-150 ease-in motion-reduce:transition-none"
            leave-to-class="opacity-0"
        >
            <div
                v-if="abierto"
                class="fixed inset-0 z-50 flex items-center justify-center bg-violeta-900/60 p-4 backdrop-blur-sm"
                @click.self="cerrar"
            >
                <section
                    ref="caja"
                    role="dialog"
                    aria-modal="true"
                    :aria-label="props.etiqueta"
                    tabindex="-1"
                    class="relative flex max-h-[calc(100dvh-2rem)] w-full flex-col overflow-hidden rounded-[1.75rem] shadow-flotante outline-none"
                    :class="[props.ancho, props.oscuro ? 'bg-violeta-900 text-papel' : 'bg-papel']"
                >
                    <button
                        type="button"
                        class="absolute right-3 top-3 z-10 grid size-11 place-items-center rounded-full backdrop-blur transition"
                        :class="
                            props.oscuro
                                ? 'bg-violeta-900/60 text-papel hover:bg-violeta-800'
                                : 'bg-papel/80 text-violeta-700 hover:bg-violeta-50'
                        "
                        aria-label="Cerrar"
                        @click="cerrar"
                    >
                        <Icono nombre="cerrar" />
                    </button>
                    <div class="min-h-0 flex-1 overflow-y-auto">
                        <slot />
                    </div>
                </section>
            </div>
        </Transition>
    </Teleport>
</template>
