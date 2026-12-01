<script setup lang="ts">
import { Plus, Trash2 } from 'lucide-vue-next'

export interface SpecificationRow {
    key: string
    value: string
}

const rows = defineModel<SpecificationRow[]>({ required: true })

defineProps<{
    disabled?: boolean
}>()

function addRow(): void {
    rows.value.push({ key: '', value: '' })
}

function removeRow(index: number): void {
    rows.value.splice(index, 1)
}
</script>

<template>
    <div class="form-field">
        <span class="form-label">Especificaciones adicionales</span>

        <div class="flex flex-col gap-2">
            <div
                v-for="(row, index) in rows"
                :key="index"
                class="flex gap-2"
            >
                <input
                    v-model="row.key"
                    type="text"
                    maxlength="100"
                    placeholder="Ej. Clase"
                    class="form-input min-w-0 flex-1"
                    aria-label="Nombre de la especificación"
                    :disabled="disabled"
                />

                <input
                    v-model="row.value"
                    type="text"
                    maxlength="255"
                    placeholder="Ej. IV"
                    class="form-input min-w-0 flex-1"
                    aria-label="Valor de la especificación"
                    :disabled="disabled"
                />

                <button
                    type="button"
                    class="shrink-0 rounded-lg border border-red-200 bg-white p-2 text-red-600 transition hover:bg-red-50 disabled:opacity-40"
                    aria-label="Eliminar especificación"
                    :disabled="disabled"
                    @click="removeRow(index)"
                >
                    <Trash2 class="h-4 w-4" />
                </button>
            </div>

            <button
                type="button"
                class="inline-flex w-fit items-center gap-1 rounded-lg border border-[#DCE7DF] bg-white px-3 py-1.5 text-xs font-semibold text-[#526B5C] transition hover:bg-[#EAF3ED] disabled:opacity-40"
                :disabled="disabled"
                @click="addRow"
            >
                <Plus class="h-3.5 w-3.5" />
                Agregar especificación
            </button>
        </div>
    </div>
</template>
