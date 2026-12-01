import { formatMeasure } from '@/lib/measurements'
import type { SpecificationRow } from '@/components/admin/VariantSpecificationsEditor.vue'

type Numeric = number | string | null

export interface VariantMeasures {
    length: Numeric
    length_max: Numeric
    length_unit: string
    diameter: Numeric
    diameter_unit: string
    width: Numeric
    width_unit: string
    thickness: Numeric
    thickness_unit: string
}

/** Convierte el JSON guardado en filas editables. */
export function specificationsToRows(data: unknown): SpecificationRow[] {
    if (!data || typeof data !== 'object' || Array.isArray(data)) {
        return []
    }

    return Object.entries(data as Record<string, unknown>).map(
        ([key, value]) => ({ key, value: value == null ? '' : String(value) }),
    )
}

/** Convierte las filas editables al objeto que se guarda en la BD. */
export function rowsToSpecifications(
    rows: SpecificationRow[],
): Record<string, string> {
    return Object.fromEntries(
        rows
            .map((row) => [row.key.trim(), row.value.trim()])
            .filter(([key, value]) => key !== '' && value !== ''),
    )
}

/** Resumen legible de las medidas, ej. 3 1/2" × 8" · Largo 8' – 30' */
export function variantSummary(variant: VariantMeasures): string {
    const width = formatMeasure(variant.width, variant.width_unit)
    const thickness = formatMeasure(variant.thickness, variant.thickness_unit)
    const diameter = formatMeasure(variant.diameter, variant.diameter_unit)
    const length = formatMeasure(
        variant.length,
        variant.length_unit,
        variant.length_max,
    )

    return [
        diameter && `Ø ${diameter}`,
        [thickness, width].filter(Boolean).join(' × '),
        length && `Largo ${length}`,
    ]
        .filter(Boolean)
        .join(' · ')
}

export function emptyToNull(value: Numeric): Numeric {
    return value === '' ? null : value
}
