<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue';
import { router, usePage, useRemember } from '@inertiajs/vue3';
import PanelLateral from '@/components/ui/PanelLateral.vue';
import Pestanias from '@/components/ui/Pestanias.vue';
import Esqueleto from '@/components/ui/Esqueleto.vue';
import EstadoVacio from '@/components/ui/EstadoVacio.vue';
import ArticuloTarjeta from '@/components/blog/ArticuloTarjeta.vue';
import ArticuloModal from '@/components/blog/ArticuloModal.vue';
import GaleriaGrilla from '@/components/blog/GaleriaGrilla.vue';
import FotoModal from '@/components/blog/FotoModal.vue';
import { nombreLegible } from '@/lib/texto';

const abierto = defineModel({ type: Boolean, default: false });
const props = defineProps({ barrio: { type: Object, required: true } });

const page = usePage();
const nombre = computed(() => nombreLegible(props.barrio.nombre));

const PESTANIAS = [
    { id: 'articulos', etiqueta: 'Artículos', icono: 'libro' },
    { id: 'fotos', etiqueta: 'Imágenes', icono: 'galeria' },
];
const CLAVE_PESTANIA = 'barriopoli.blog.pestania';
const PARAMETROS = { articulos: 'pagina_articulos', fotos: 'pagina_fotos' };

const leerPestania = () => {
    try {
        const guardada = sessionStorage.getItem(CLAVE_PESTANIA);
        return PESTANIAS.some((p) => p.id === guardada) ? guardada : 'articulos';
    } catch {
        return 'articulos';
    }
};

const pestaniaRecordada = router.restore(`blog-pestania:${props.barrio.id}`);
const pestania = useRemember('articulos', `blog-pestania:${props.barrio.id}`);
const nuevoEstado = () => ({ lista: [], pagina: 0, hayMas: true, cargando: false, error: false });
const estados = useRemember(
    reactive({ articulos: nuevoEstado(), fotos: nuevoEstado() }),
    `blog-estados:${props.barrio.id}`,
);

const cargar = (tipo, alTerminar) => {
    const estado = estados[tipo];
    if (estado.cargando || !estado.hayMas) return;
    estado.cargando = true;
    estado.error = false;
    const barrioId = props.barrio.id;

    router.reload({
        only: [tipo],
        data: { [PARAMETROS[tipo]]: estado.pagina + 1 },
        preserveUrl: true,
        replace: true,
        onSuccess: (nueva) => {
            const respuesta = nueva.props[tipo];
            if (props.barrio.id !== barrioId || !respuesta) return;
            estado.lista = respuesta.pagina === 1 ? respuesta.datos : [...estado.lista, ...respuesta.datos];
            estado.pagina = respuesta.pagina;
            estado.hayMas = respuesta.hay_mas;
            alTerminar?.();
        },
        onError: () => {
            estado.error = true;
        },
        onFinish: () => {
            estado.cargando = false;
        },
    });
};

const reintentar = (tipo) => {
    estados[tipo].error = false;
    cargar(tipo);
};

const cargarSiHaceFalta = () => {
    if (abierto.value && estados[pestania.value].pagina === 0) cargar(pestania.value);
};

watch(pestania, (valor) => {
    try {
        sessionStorage.setItem(CLAVE_PESTANIA, valor);
    } catch {
        return;
    }
});
watch([abierto, pestania], cargarSiHaceFalta);

const idEnUrl = computed(() => {
    const consulta = page.url.split('?')[1] ?? '';
    const id = Number(new URLSearchParams(consulta).get('articulo'));
    return Number.isInteger(id) && id > 0 ? id : null;
});
const idPendiente = ref(null);
let entradaPropia = false;

const idArticulo = computed(() => idPendiente.value ?? idEnUrl.value);
const articuloActivo = computed(() => {
    const id = idArticulo.value;
    if (!id) return null;
    if (page.props.articulo?.id === id) return page.props.articulo;
    return estados.articulos.lista.find((a) => a.id === id) ?? null;
});
const modalArticulo = computed({
    get: () => articuloActivo.value !== null,
    set: (valor) => {
        if (!valor) cerrarArticulo();
    },
});

const abrirArticulo = (articulo) => {
    idPendiente.value = articulo.id;
    entradaPropia = true;
    router.get(
        `/barrios/${props.barrio.slug}?articulo=${articulo.id}`,
        {},
        {
            only: ['articulo'],
            preserveState: true,
            preserveScroll: true,
            onFinish: () => {
                idPendiente.value = null;
            },
        },
    );
};

const cerrarArticulo = () => {
    idPendiente.value = null;
    if (!idEnUrl.value) return;
    if (entradaPropia) {
        entradaPropia = false;
        window.history.back();
        return;
    }
    router.get(
        `/barrios/${props.barrio.slug}`,
        {},
        { only: ['articulo'], preserveState: true, preserveScroll: true, replace: true },
    );
};

watch(idEnUrl, (valor) => {
    if (!valor) entradaPropia = false;
});

const fotoActiva = ref(null);
const masFotosDesdeModal = () =>
    cargar('fotos', () => {
        if (fotoActiva.value !== null && fotoActiva.value < estados.fotos.lista.length - 1) fotoActiva.value += 1;
    });

onMounted(() => {
    estados.articulos.cargando = false;
    estados.fotos.cargando = false;
    if (pestaniaRecordada === undefined) pestania.value = leerPestania();
    if (idEnUrl.value) {
        pestania.value = 'articulos';
        abierto.value = true;
    }
    cargarSiHaceFalta();
});
</script>

<template>
    <PanelLateral v-model="abierto" :titulo="`Blog de ${nombre}`" destino="#area-mapa">
        <Pestanias v-model="pestania" :pestanias="PESTANIAS" prefijo="blog" class="px-3" />

        <div
            v-show="pestania === 'articulos'"
            id="blog-panel-articulos"
            role="tabpanel"
            aria-labelledby="blog-articulos"
            tabindex="0"
            class="min-h-0 flex-1 overflow-y-auto px-4 pb-6 pt-4"
        >
            <div v-if="estados.articulos.pagina === 0 && estados.articulos.cargando" class="space-y-4" aria-busy="true">
                <Esqueleto v-for="n in 3" :key="n" class="aspect-[4/3] w-full" />
            </div>
            <EstadoVacio
                v-else-if="estados.articulos.pagina > 0 && !estados.articulos.lista.length"
                :geojson="barrio.geojson"
                titulo="Todavía no hay artículos"
                :texto="`Cuando alguien escriba sobre ${nombre}, lo vas a leer acá.`"
            />
            <ul v-else class="space-y-4" role="list">
                <li v-for="articulo in estados.articulos.lista" :key="articulo.id">
                    <ArticuloTarjeta :articulo="articulo" @abrir="abrirArticulo" />
                </li>
            </ul>
            <div v-if="estados.articulos.error" class="mt-4 text-center" role="alert">
                <p class="text-niebla-600">No pudimos cargar los artículos.</p>
                <button
                    type="button"
                    class="mt-2 rounded-full px-4 py-2 font-bold text-violeta-700 hover:bg-violeta-50"
                    @click="reintentar('articulos')"
                >
                    Reintentar
                </button>
            </div>
            <div v-else-if="estados.articulos.pagina > 0 && estados.articulos.hayMas" class="mt-4 flex justify-center">
                <button
                    type="button"
                    class="rounded-full px-4 py-2 font-bold text-violeta-700 hover:bg-violeta-50 disabled:opacity-60"
                    :disabled="estados.articulos.cargando"
                    @click="cargar('articulos')"
                >
                    {{ estados.articulos.cargando ? 'Cargando…' : 'Cargar más' }}
                </button>
            </div>
        </div>

        <div
            v-show="pestania === 'fotos'"
            id="blog-panel-fotos"
            role="tabpanel"
            aria-labelledby="blog-fotos"
            tabindex="0"
            class="min-h-0 flex-1 overflow-y-auto pb-6 pt-0.5"
        >
            <div
                v-if="estados.fotos.pagina === 0 && estados.fotos.cargando"
                class="grid grid-cols-3 gap-0.5"
                aria-busy="true"
            >
                <Esqueleto v-for="n in 9" :key="n" class="aspect-square rounded-none" />
            </div>
            <EstadoVacio
                v-else-if="estados.fotos.pagina > 0 && !estados.fotos.lista.length"
                :geojson="barrio.geojson"
                titulo="Todavía no hay fotos"
                :texto="`Las fotos que suban los vecinos de ${nombre} van a aparecer acá.`"
            />
            <GaleriaGrilla
                v-else
                :fotos="estados.fotos.lista"
                :hay-mas="estados.fotos.hayMas && estados.fotos.pagina > 0"
                :cargando="estados.fotos.cargando"
                @abrir="fotoActiva = $event"
                @mas="cargar('fotos')"
            />
            <div v-if="estados.fotos.error" class="mt-4 px-4 text-center" role="alert">
                <p class="text-niebla-600">No pudimos cargar las fotos.</p>
                <button
                    type="button"
                    class="mt-2 rounded-full px-4 py-2 font-bold text-violeta-700 hover:bg-violeta-50"
                    @click="reintentar('fotos')"
                >
                    Reintentar
                </button>
            </div>
        </div>
    </PanelLateral>

    <ArticuloModal v-model="modalArticulo" :articulo="articuloActivo" />
    <FotoModal
        v-model="fotoActiva"
        :fotos="estados.fotos.lista"
        :hay-mas="estados.fotos.hayMas"
        @mas="masFotosDesdeModal"
    />
</template>
