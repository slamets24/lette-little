<script setup lang="ts">
import { Eye, EyeOff } from '@lucide/vue';
import { computed, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        id: string;
        name: string;
        label: string;
        type?: string;
        autocomplete?: string;
        placeholder?: string;
        helper?: string;
        serverError?: string;
        validate?: (value: string) => string | null;
        readonly?: boolean;
        autofocus?: boolean;
    }>(),
    { type: 'text' },
);

const model = defineModel<string>({ default: '' });

const touched = ref(false);
const clientError = ref<string | null>(null);
const showPassword = ref(false);

const isPassword = computed(() => props.type === 'password');
const inputType = computed(() =>
    isPassword.value && showPassword.value ? 'text' : props.type,
);
const error = computed(() => clientError.value ?? props.serverError ?? null);
const isValid = computed(
    () =>
        touched.value && !error.value && model.value !== '' && !!props.validate,
);
const describedBy = computed(() => `${props.id}-message`);

function runValidation(): void {
    clientError.value = props.validate ? props.validate(model.value) : null;
}

function handleBlur(): void {
    touched.value = true;
    runValidation();
}

function handleInput(): void {
    if (touched.value) {
        runValidation();
    }
}

defineExpose({ runValidation, markTouched: () => (touched.value = true) });
</script>

<template>
    <div
        class="auth-field"
        :data-state="error ? 'error' : isValid ? 'valid' : 'idle'"
    >
        <label :for="id" class="auth-label">{{ label }}</label>
        <div class="relative">
            <input
                :id="id"
                v-model="model"
                :name="name"
                :type="inputType"
                :autocomplete="autocomplete"
                :placeholder="placeholder"
                :readonly="readonly"
                :autofocus="autofocus"
                :aria-invalid="error ? 'true' : undefined"
                :aria-describedby="describedBy"
                class="auth-input"
                :class="{ 'pr-14': isPassword }"
                @blur="handleBlur"
                @input="handleInput"
            />
            <button
                v-if="isPassword"
                type="button"
                class="auth-eye"
                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                :aria-pressed="showPassword"
                @click="showPassword = !showPassword"
            >
                <EyeOff v-if="showPassword" class="size-5" aria-hidden="true" />
                <Eye v-else class="size-5" aria-hidden="true" />
            </button>
        </div>
        <p
            :id="describedBy"
            class="auth-message"
            :role="error ? 'alert' : undefined"
        >
            <template v-if="error">
                <span class="auth-message-icon" aria-hidden="true">!</span>
                {{ error }}
            </template>
            <template v-else-if="isValid">
                <span class="auth-message-icon" aria-hidden="true">✓</span>
                Looks good.
            </template>
            <template v-else-if="helper">{{ helper }}</template>
        </p>
    </div>
</template>
