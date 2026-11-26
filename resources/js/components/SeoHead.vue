<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import { computed } from 'vue'

/**
 * Etiquetas SEO de las páginas públicas.
 *
 * Los datos vienen del servidor (App\Support\Seo). El Blade ya los imprime en
 * el HTML inicial; este componente usa las mismas claves (head-key) para que
 * Inertia los reemplace sin duplicarlos y los actualice al navegar.
 */
export interface SeoData {
    title: string
    description: string
    canonical: string
    type: string
    image: string
    image_alt: string
    robots: string
    schema: Record<string, unknown> | null
}

const props = defineProps<{
    seo: SeoData
}>()

// Se escapa "<" para que ningún texto del contenido pueda cerrar el <script>.
const schemaJson = computed(() =>
    props.seo.schema
        ? JSON.stringify(props.seo.schema).replace(/</g, '\\u003c')
        : null,
)
</script>

<template>
    <Head>
        <title>{{ seo.title }}</title>
        <meta head-key="description" name="description" :content="seo.description" />
        <meta head-key="robots" name="robots" :content="seo.robots" />
        <link head-key="canonical" rel="canonical" :href="seo.canonical" />

        <meta head-key="og:type" property="og:type" :content="seo.type" />
        <meta head-key="og:site_name" property="og:site_name" content="Industrias Husky" />
        <meta head-key="og:locale" property="og:locale" content="es_MX" />
        <meta head-key="og:title" property="og:title" :content="seo.title" />
        <meta head-key="og:description" property="og:description" :content="seo.description" />
        <meta head-key="og:url" property="og:url" :content="seo.canonical" />
        <meta head-key="og:image" property="og:image" :content="seo.image" />
        <meta head-key="og:image:alt" property="og:image:alt" :content="seo.image_alt" />

        <meta head-key="twitter:card" name="twitter:card" content="summary_large_image" />
        <meta head-key="twitter:title" name="twitter:title" :content="seo.title" />
        <meta head-key="twitter:description" name="twitter:description" :content="seo.description" />
        <meta head-key="twitter:image" name="twitter:image" :content="seo.image" />
        <meta head-key="twitter:image:alt" name="twitter:image:alt" :content="seo.image_alt" />

        <component
            :is="'script'"
            v-if="schemaJson"
            type="application/ld+json"
            head-key="schema"
        >{{ schemaJson }}</component>
    </Head>
</template>
