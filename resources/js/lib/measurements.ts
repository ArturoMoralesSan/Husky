/**
 * Formateo de medidas de productos.
 *
 * - Pulgadas se muestran como fracción: 1.5 in → 1 1/2"
 * - Pies usan el símbolo ': 30 ft → 30'
 * - Rangos: 8 ft – 30 ft → 8' – 30'
 */

type Numeric = number | string | null | undefined

const UNIT_SYMBOLS: Record<string, string> = {
    in: '"',
    ft: "'",
}

function toNumber(value: Numeric): number | null {
    if (value === null || value === undefined || value === '') {
        return null
    }

    const number = Number(value)

    return Number.isFinite(number) ? number : null
}

function gcd(a: number, b: number): number {
    return b === 0 ? a : gcd(b, a % b)
}

/**
 * Convierte un decimal a fracción con denominador máximo de 16.
 * 1.5 → "1 1/2", 0.75 → "3/4", 2 → "2"
 */
export function toFraction(value: number, maxDenominator = 16): string {
    const whole = Math.trunc(value)
    const numerator = Math.round((value - whole) * maxDenominator)

    if (numerator === 0) {
        return String(whole)
    }

    if (numerator === maxDenominator) {
        return String(whole + 1)
    }

    const divisor = gcd(numerator, maxDenominator)
    const fraction = `${numerator / divisor}/${maxDenominator / divisor}`

    return whole === 0 ? fraction : `${whole} ${fraction}`
}

function trimDecimals(value: number): string {
    return String(Number(value.toFixed(3)))
}

function formatNumber(value: number, unit: string | null | undefined): string {
    return unit === 'in' ? toFraction(value) : trimDecimals(value)
}

function withUnit(text: string, unit: string | null | undefined): string {
    if (!unit) {
        return text
    }

    const symbol = UNIT_SYMBOLS[unit]

    return symbol ? `${text}${symbol}` : `${text} ${unit}`
}

/**
 * Formatea una medida o un rango de medidas.
 * Devuelve null si no hay valor.
 */
export function formatMeasure(
    value: Numeric,
    unit?: string | null,
    max?: Numeric,
): string | null {
    const min = toNumber(value)
    const top = toNumber(max)

    if (min === null && top === null) {
        return null
    }

    if (min !== null && top !== null && top !== min) {
        return `${withUnit(formatNumber(min, unit), unit)} – ${withUnit(formatNumber(top, unit), unit)}`
    }

    return withUnit(formatNumber((min ?? top) as number, unit), unit)
}
