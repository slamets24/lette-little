<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AuthField from '@/components/auth/AuthField.vue';
import AuthSubmitButton from '@/components/auth/AuthSubmitButton.vue';
import { validateEmail } from '@/lib/authValidation';
import { login } from '@/routes';
import { email } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Forgot your password?',
        description: "Enter your email and we'll send you a reset link.",
    },
});

defineProps<{
    status?: string;
}>();

const values = reactive({ email: '' });
</script>

<template>
    <Head title="Forgot password" />

    <Form
        v-bind="email.form()"
        :on-before="() => validateEmail(values.email) === null"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-4"
        novalidate
    >
        <AuthField
            id="email"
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

        <AuthSubmitButton
            :processing="processing"
            label="Email password reset link"
            loading-label="Sending link…"
            data-test="email-password-reset-link-button"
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
            Or, return to
            <Link :href="login()" class="auth-link">log in</Link>
        </p>
    </Form>
</template>
