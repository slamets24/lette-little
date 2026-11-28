<script setup lang="ts">
import { computed } from 'vue';

/**
 * Label, control and error message for one storefront form field. The slot
 * receives the ids and flags the control needs, so the error is announced
 * through aria-describedby and the control gets aria-invalid.
 */
const { name, error, hint } = defineProps<{
    label: string;
    name: string;
    error?: string;
    hint?: string;
}>();

const fieldId = computed(() => `field-${name}`);
const errorId = computed(() => `${fieldId.value}-error`);
const hintId = computed(() => `${fieldId.value}-hint`);
const slotProps = computed(() => ({
    fieldId: fieldId.value,
    describedBy:
        [error ? errorId.value : null, hint ? hintId.value : null]
            .filter(Boolean)
            .join(' ') || undefined,
    invalid: error ? ('true' as const) : undefined,
}));
</script>

<template>
    <div class="form-field" :class="{ 'has-error': error }">
        <label :for="fieldId">{{ label }}</label>
        <slot v-bind="slotProps" />
        <p v-if="hint" :id="hintId" class="form-field-hint">{{ hint }}</p>
        <p v-if="error" :id="errorId" class="form-field-error">{{ error }}</p>
    </div>
</template>

<style scoped>
.form-field {
    display: grid;
    gap: 8px;
    min-width: 0;
}

label {
    color: var(--lette-text);
    font-size: var(--lette-small-size);
    font-weight: 700;
    line-height: var(--lette-small-line);
}

.form-field :slotted(input),
.form-field :slotted(textarea),
.form-field :slotted(select) {
    width: 100%;
    min-height: var(--lette-cta-height);
    border: 1px solid var(--lette-border);
    border-radius: 0;
    background: var(--lette-surface);
    padding: 0 14px;
    color: var(--lette-text);
    font-size: var(--lette-body-size);
}

.form-field :slotted(textarea) {
    padding-block: 12px;
    line-height: var(--lette-body-line);
}

.form-field :slotted(::placeholder) {
    color: var(--lette-input-placeholder);
}

.form-field :slotted(input:focus-visible),
.form-field :slotted(textarea:focus-visible),
.form-field :slotted(select:focus-visible) {
    border-color: var(--lette-brand);
    outline: 2px solid var(--lette-brand-soft);
    outline-offset: 0;
}

.form-field :slotted([aria-invalid='true']) {
    border-color: var(--lette-input-error);
}

.form-field-hint,
.form-field-error {
    font-size: var(--lette-small-size);
    line-height: var(--lette-small-line);
}

.form-field-hint {
    color: var(--lette-muted);
}

.form-field-error {
    color: var(--lette-input-error);
}

/* iPhone zooms into inputs below 16px, so phones get 16px text. */
@media (max-width: 767px) {
    .form-field :slotted(input),
    .form-field :slotted(textarea),
    .form-field :slotted(select) {
        font-size: 16px;
    }
}
</style>
