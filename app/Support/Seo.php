<?php

namespace App\Support;

use App\Models\Contact;
use Illuminate\Support\Str;

/**
 * Datos SEO de las páginas públicas.
 *
 * Se envían como prop `seo` a Inertia. El Blade (resources/views/app.blade.php)
 * los imprime en el <head> para que los buscadores y redes sociales los lean
 * sin ejecutar JavaScript, y el componente SeoHead.vue los mantiene al navegar.
 */
class Seo
{
    public const SITE_NAME = 'Industrias Husky';

    public const DEFAULT_IMAGE = '/images/og-default.jpg';

    /**
     * Normaliza los datos SEO de una página.
     *
     * @param  array{
     *     title: string,
     *     description?: string|null,
     *     path?: string,
     *     type?: string,
     *     image?: string|null,
     *     image_alt?: string|null,
     *     robots?: string,
     *     schema?: array<string, mixed>|null,
     * }  $data
     * @return array<string, mixed>
     */
    public static function make(array $data): array
    {
        $title = trim($data['title']);

        // Misma regla que el callback `title` de resources/js/app.ts.
        if (! str_contains($title, self::SITE_NAME)) {
            $title .= ' - '.self::SITE_NAME;
        }

        return [
            'title' => $title,
            'description' => self::excerpt($data['description'] ?? ''),
            'canonical' => self::url($data['path'] ?? request()->path()),
            'type' => $data['type'] ?? 'website',
            'image' => self::url($data['image'] ?? null) ?? self::url(self::DEFAULT_IMAGE),
            'image_alt' => $data['image_alt'] ?? self::SITE_NAME,
            'robots' => $data['robots'] ?? 'index, follow, max-image-preview:large',
            'schema' => $data['schema'] ?? null,
        ];
    }

    /**
     * URL absoluta a partir de una ruta relativa (las absolutas se conservan).
     */
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $path = '/'.ltrim($path, '/');

        return rtrim(config('app.url'), '/').($path === '/' ? '/' : $path);
    }

    /**
     * Texto plano de máximo 160 caracteres para la meta descripción.
     */
    public static function excerpt(?string $text, int $limit = 160): string
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)));

        return Str::limit($text, $limit - 3, '...');
    }

    /**
     * Referencia a la empresa para usar dentro de otros esquemas.
     *
     * @return array<string, string>
     */
    public static function organization(): array
    {
        return [
            '@type' => 'Organization',
            'name' => self::SITE_NAME,
            'url' => self::url('/'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            'name' => self::SITE_NAME,
            'url' => self::url('/'),
        ];
    }

    /**
     * Ficha de negocio local (página de inicio).
     *
     * @return array<string, mixed>
     */
    public static function localBusiness(string $description, ?Contact $contact): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => self::url('/').'#negocio',
            'name' => self::SITE_NAME,
            'url' => self::url('/'),
            'logo' => self::url(self::DEFAULT_IMAGE),
            'image' => self::url(self::DEFAULT_IMAGE),
            'description' => $description,
            'keywords' => 'aserradero, aserradero en Durango, madera tratada, madera impregnada, aserrío de pino, aserraderos portátiles',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Carretera Panamericana Km. 961',
                'addressLocality' => 'Durango',
                'addressRegion' => 'Durango',
                'postalCode' => '34304',
                'addressCountry' => 'MX',
            ],
            'areaServed' => ['@type' => 'Country', 'name' => 'México'],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens' => '08:00',
                    'closes' => '16:00',
                ],
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => 'Saturday',
                    'opens' => '08:00',
                    'closes' => '15:00',
                ],
            ],
            'email' => $contact?->email,
            'telephone' => $contact?->phone_primary,
            'sameAs' => array_values(array_filter([
                $contact?->facebook_url,
                $contact?->instagram_url,
            ])) ?: null,
        ]);
    }

    /**
     * Página de listado (productos, servicios, proyectos).
     *
     * @param  iterable<array{name: string, description?: string|null, image?: string|null, url: string}>  $items
     * @return array<string, mixed>
     */
    public static function collection(string $title, string $description, string $path, string $itemType, iterable $items): array
    {
        $list = [];

        foreach ($items as $index => $item) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => count($list) + 1,
                'item' => array_filter([
                    '@type' => $itemType,
                    'name' => $item['name'],
                    'description' => self::excerpt($item['description'] ?? '') ?: null,
                    'image' => self::url($item['image'] ?? null),
                    'url' => self::url($item['url']),
                ]),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $title,
            'description' => $description,
            'url' => self::url($path),
            'inLanguage' => 'es-MX',
            'isPartOf' => self::website(),
            'mainEntity' => [
                '@type' => 'ItemList',
                'numberOfItems' => count($list),
                'itemListElement' => $list,
            ],
        ];
    }
}
