<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Carga las medidas del archivo "Productos de Husky.xlsx" en los productos
 * existentes (buscados por slug). Reemplaza las variantes de cada producto
 * listado; los productos que no existan se omiten.
 *
 * php artisan db:seed --class=ProductCatalogSeeder
 */
class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach ($this->catalog() as $slug => $data) {
                $product = Product::query()->where('slug', $slug)->first();

                if (! $product) {
                    $this->command?->warn("Producto no encontrado, se omite: {$slug}");

                    continue;
                }

                // Solo completa material/tratamiento si están vacíos, salvo que
                // el Excel indique explícitamente otro tratamiento.
                $attributes = ['has_custom_sizes' => $data['has_custom_sizes'] ?? false];

                foreach (['material', 'treatment'] as $field) {
                    if (isset($data[$field]) && (blank($product->{$field}) || ($data['force_'.$field] ?? false))) {
                        $attributes[$field] = $data[$field];
                    }
                }

                $product->update($attributes);

                $product->variants()->delete();

                foreach ($data['variants'] as $index => $variant) {
                    $product->variants()->create($variant + [
                        'is_active' => true,
                        'sort_order' => $index,
                    ]);
                }

                $this->command?->info(sprintf('%s: %d variantes', $product->name, count($data['variants'])));
            }
        });
    }

    private function catalog(): array
    {
        $deck = fn (string $group) => array_map(
            fn (array $t) => $this->thickness($t[0], $t[1], $group),
            [['1 1/2"', 1.5], ['1"', 1], ['3/4"', 0.75]],
        );

        $vigaLength = [8, 30];
        $gualdraLength = [8, 24];

        $tablones = [
            $this->section('1 1/2" x 7 1/2"', 1.5, 7.5, null, 'Tablón'),
            $this->section('1 1/2" x 9 1/2"', 1.5, 9.5, null, 'Tablón'),
            $this->section('2 1/2" x 7 1/2"', 2.5, 7.5, null, 'Tablón'),
            $this->section('2 1/2" x 9 1/2"', 2.5, 9.5, null, 'Tablón'),
        ];

        $pilotes = fn (?string $group) => [
            $this->pile(6, 8, 25, $group),
            $this->pile(8, 10, 30, $group),
            $this->pile(10, 10, 40, $group),
            $this->pile(12, 10, 40, $group),
        ];

        $duelaMarina = [
            $this->thickness('2"', 2, 'Duela'),
            $this->thickness('1 1/2"', 1.5, 'Duela'),
            $this->thickness('1"', 1, 'Duela'),
        ];

        $marinas = [...$tablones, ...$pilotes('Pilotes'), ...$duelaMarina];

        return [
            // Hoja "postes"
            'poste-de-madera-electrico' => [
                'treatment' => 'Creosota',
                'force_treatment' => true,
                'variants' => array_map(
                    fn (array $p) => $this->pole($p[0], $p[1]),
                    [[30, 'IV'], [30, 'V'], [35, 'IV'], [35, 'V'], [40, 'IV'], [40, 'V'], [45, 'III'], [45, 'IV'], [50, 'III'], [50, 'IV']],
                ),
            ],
            'poste-telefonico' => [
                'variants' => [
                    $this->lengthOnly(25),
                    $this->lengthOnly(30),
                ],
            ],

            // Hoja "Duelas"
            'duelas-deck' => [
                'material' => 'Pino',
                'treatment' => 'CCA',
                'variants' => [...$deck('Deck'), ...$deck('Machimbre')],
            ],
            'vigas' => [
                'material' => 'Pino',
                'treatment' => 'CCA',
                'has_custom_sizes' => true,
                'variants' => [
                    $this->section('3 1/2" x 8"', 3.5, 8, $vigaLength),
                    $this->section('4" x 8"', 4, 8, $vigaLength),
                    $this->section('4" x 10"', 4, 10, $vigaLength),
                    $this->section('6" x 10"', 6, 10, $vigaLength),
                    $this->section('6" x 12"', 6, 12, $vigaLength),
                ],
            ],
            'guldras' => [
                'material' => 'Pino',
                'treatment' => 'CCA',
                'has_custom_sizes' => true,
                'variants' => [
                    $this->section('8" x 8"', 8, 8, $gualdraLength),
                    $this->section('8" x 10"', 8, 10, $gualdraLength),
                    $this->section('8" x 12"', 8, 12, $gualdraLength),
                    $this->section('10" x 10"', 10, 10, $gualdraLength),
                    $this->section('12" x 12"', 12, 12, $gualdraLength),
                ],
            ],

            // Hoja "marinas"
            'madera-pilotes-y-duela-para-marinas' => [
                'material' => 'Pino',
                'treatment' => 'CCA',
                'variants' => $marinas,
            ],
            'madera-y-pilotes-para-muelles' => [
                'material' => 'Pino',
                'treatment' => 'CCA',
                'variants' => $marinas,
            ],
            'pilotes' => [
                'material' => 'Pino',
                'treatment' => 'CCA',
                'variants' => $pilotes(null),
            ],
        ];
    }

    /** Poste: largo en pies + clase. Ej. 30' Clase IV */
    private function pole(int $feet, string $class): array
    {
        return $this->lengthOnly($feet, "{$feet}' Clase {$class}") + [
            'specifications' => ['Clase' => $class],
        ];
    }

    private function lengthOnly(int $feet, ?string $name = null): array
    {
        return [
            'name' => $name ?? "{$feet}'",
            'length' => $feet,
            'length_unit' => 'ft',
            'diameter_unit' => 'in',
            'width_unit' => 'in',
            'thickness_unit' => 'in',
            'specifications' => [],
        ];
    }

    /** Duela: solo espesor en pulgadas. */
    private function thickness(string $label, float $inches, ?string $group): array
    {
        return [
            'name' => $group ? "{$group} {$label}" : $label,
            'group' => $group,
            'length_unit' => 'ft',
            'diameter_unit' => 'in',
            'width_unit' => 'in',
            'thickness' => $inches,
            'thickness_unit' => 'in',
            'specifications' => [],
        ];
    }

    /** Sección rectangular (espesor x ancho) con rango opcional de largo en pies. */
    private function section(string $label, float $thickness, float $width, ?array $length, ?string $group = null): array
    {
        return [
            'name' => $label,
            'group' => $group,
            'length' => $length[0] ?? null,
            'length_max' => $length[1] ?? null,
            'length_unit' => 'ft',
            'diameter_unit' => 'in',
            'width' => $width,
            'width_unit' => 'in',
            'thickness' => $thickness,
            'thickness_unit' => 'in',
            'specifications' => [],
        ];
    }

    /** Pilote: diámetro en pulgadas + rango de largo en pies. */
    private function pile(int $diameter, int $minFeet, int $maxFeet, ?string $group): array
    {
        return [
            'name' => "{$diameter}\" diámetro",
            'group' => $group,
            'length' => $minFeet,
            'length_max' => $maxFeet,
            'length_unit' => 'ft',
            'diameter' => $diameter,
            'diameter_unit' => 'in',
            'width_unit' => 'in',
            'thickness_unit' => 'in',
            'specifications' => [],
        ];
    }
}
