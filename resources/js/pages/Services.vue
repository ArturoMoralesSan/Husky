<script setup lang="ts">
import { computed } from 'vue'

import HuskyFooter from '@/Components/HuskyFooter.vue'
import HuskyHeader from '@/Components/HuskyHeader.vue'
import HuskyHero from '@/Components/HuskyHero.vue'
import ItemCards from '@/Components/ItemCards.vue'
import SeoHead from '@/components/SeoHead.vue'
import type { SeoData } from '@/components/SeoHead.vue'

import '../../css/husky-landing.css'

// -----------------------------------------------------------------------------
// TIPOS
// -----------------------------------------------------------------------------

interface Banner {
    title: string
    subtitle: string | null
    description: string | null
    image: string
    image_url: string
    alt_text: string | null
    link_url: string | null
    button_text: string | null
    open_in_new_tab: boolean
}

interface Service {
    id: number
    slug: string
    title: string
    description: string | null
    image: string | null
    imageAlt: string
}

const props = defineProps<{
    seo: SeoData
    banner: Banner | null
    projects: Service[]
    maquila: Service[]
}>()

// -----------------------------------------------------------------------------
// PROYECTOS
// -----------------------------------------------------------------------------

const projects = computed(() =>
    props.projects.map((service, index) => ({
        id: service.id,
        slug: service.slug,
        number: String(index + 1).padStart(2, '0'),
        title: service.title,
        description: service.description || '',
        image: service.image,
        imageAlt: service.imageAlt || service.title,
        href: `/servicios/${service.slug}`,
    })),
)

// -----------------------------------------------------------------------------
// MAQUILA
// -----------------------------------------------------------------------------

const maquila = computed(() =>
    props.maquila.map((service, index) => ({
        id: service.id,
        slug: service.slug,
        number: String(index + 1).padStart(2, '0'),
        title: service.title,
        description: service.description || '',
        image: service.image,
        imageAlt: service.imageAlt || service.title,
        href: `/servicios/${service.slug}`,
    })),
)
</script>

<template>
    <SeoHead :seo="seo" />

    <div class="husky-site">
        <HuskyHeader />

        <main>
            <!-- PORTADA -->
            <HuskyHero
                :banner="props.banner"
                scroll-target="#catalogo-servicios"
                min-height="80vh"
            />

            <!-- INTRODUCCIÓN GENERAL -->
            <section
                id="catalogo-servicios"
                class="mx-auto max-w-7xl px-6 pb-6 pt-16 md:px-10 md:pt-24"
            >
                <div class="max-w-3xl">
                    <p
                        class="mb-4 text-xs font-semibold uppercase tracking-[0.22em] text-[#737d43]"
                    >
                        LO QUE HACEMOS
                    </p>

                    <h1
                        class="text-3xl font-semibold leading-tight tracking-tight text-[#243b30] md:text-5xl"
                    >
                        Conoce todos nuestros servicios.
                    </h1>

                    <p
                        class="mt-6 max-w-2xl text-base leading-8 text-[#5c6b60] md:text-lg"
                    >
                        En Industrias Husky desarrollamos soluciones en madera
                        para diferentes necesidades. Conoce nuestros proyectos
                        y servicios de maquila, respaldados por nuestra
                        experiencia y compromiso con la calidad.
                    </p>
                </div>
            </section>

            <!-- SECCIÓN DE PROYECTOS -->
            <ItemCards
                id="proyectos"
                variant="grid"
                :items="projects"
                :heading-level="2"
                eyebrow="NUESTRO TRABAJO"
                title="Proyectos"
                :compact="true"
                empty-text="Estamos preparando nuestra sección de proyectos."
            />

            <!-- SECCIÓN DE MAQUILA -->
            <ItemCards
                id="maquila"
                variant="grid"
                :items="maquila"
                :heading-level="2"
                eyebrow="SOLUCIONES A TU MEDIDA"
                title="Maquila"
                :compact="true"
                empty-text="Estamos preparando nuestra sección de maquila."
            />
        </main>

        <HuskyFooter />
    </div>
</template>
