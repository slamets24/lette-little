<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { computed, reactive, useTemplateRef } from 'vue';
import AuthField from '@/components/auth/AuthField.vue';
import AuthSubmitButton from '@/components/auth/AuthSubmitButton.vue';
import GoogleSignIn from '@/components/auth/GoogleSignIn.vue';
import { validateEmail, validateRequiredPassword } from '@/lib/authValidation';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Welcome back',
        description: 'Log in to see your little favourites.',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
    googleEnabled: boolean;
    googleError?: string;
}>();

const values = reactive({ email: '', password: '' });
const emailField = useTemplateRef('emailField');
const passwordField = useTemplateRef('passwordField');

const hasClientErrors = computed(
    () =>
        validateEmail(values.email) !== null ||
        validateRequiredPassword(values.password) !== null,
);

function validateAll(): boolean {
    emailField.value?.markTouched();
    passwordField.value?.markTouched();
    emailField.value?.runValidation();
    passwordField.value?.runValidation();

    return !hasClientErrors.value;
}
</script>

<template>
    <Head title="Log in" />

    <GoogleSignIn :enabled="googleEnabled" :error="googleError" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        :on-before="validateAll"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-4"
        novalidate
    >
        <AuthField
            id="email"
            ref="emailField"
            v-model="values.email"
            name="email"
            type="email"
            label="Email"
            autocomplete="email"
            placeholder="you@example.com"
            :validate="validateEmail"
            :server-error="errors.email"
            autofocus
        />

        <AuthField
            id="password"
            ref="passwordField"
            v-model="values.password"
            name="password"
            type="password"
            label="Password"
            autocomplete="current-password"
            :validate="validateRequiredPassword"
            :server-error="errors.password"
        />

        <div class="flex flex-wrap items-center justify-between gap-x-4">
            <label class="auth-check">
                <input type="checkbox" name="remember" />
                Remember me
            </label>
            <Link
                v-if="canResetPassword"
                :href="request()"
                class="auth-link relative inline-block before:absolute before:-inset-x-2 before:-inset-y-3 before:content-['']"
            >
                Forgot password?
            </Link>
        </div>

        <AuthSubmitButton
            :processing="processing"
            label="Log in"
            loading-label="Signing you in…"
            data-test="login-button"
        />

        <p
            class="auth-status"
            :role="status ? 'status' : undefined"
            aria-live="polite"
            :aria-busy="processing"
            data-tone="success"
        >
            {{ status }}
        </p>

        <p class="text-center">
            New here?
            <Link :href="register()" class="auth-link">Create an account</Link>
        </p>
    </Form>
</template>
