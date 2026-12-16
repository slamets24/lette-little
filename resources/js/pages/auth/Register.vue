<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { computed, reactive, useTemplateRef } from 'vue';
import AuthField from '@/components/auth/AuthField.vue';
import AuthSubmitButton from '@/components/auth/AuthSubmitButton.vue';
import GoogleSignIn from '@/components/auth/GoogleSignIn.vue';
import PasswordStrength from '@/components/auth/PasswordStrength.vue';
import {
    parsePasswordRules,
    validateEmail,
    validateName,
    validateNewPassword,
    validatePasswordConfirmation,
} from '@/lib/authValidation';
import { login } from '@/routes';
import { store } from '@/routes/register';

const props = defineProps<{
    passwordRules: string;
    googleEnabled: boolean;
}>();

defineOptions({
    layout: {
        title: 'Create your account',
        description:
            'Save favourites and check out faster. New here? Google creates your account in one tap.',
    },
});

const requirements = computed(() => parsePasswordRules(props.passwordRules));
const values = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});
const fieldNames = ['name', 'email', 'password', 'confirmation'] as const;
const fields = {
    name: useTemplateRef('nameField'),
    email: useTemplateRef('emailField'),
    password: useTemplateRef('passwordField'),
    confirmation: useTemplateRef('confirmationField'),
};

const validatePassword = (value: string) =>
    validateNewPassword(value, requirements.value);
const validateConfirmation = (value: string) =>
    validatePasswordConfirmation(value, values.password);

function validateAll(): boolean {
    fieldNames.forEach((name) => {
        fields[name].value?.markTouched();
        fields[name].value?.runValidation();
    });

    return (
        validateName(values.name) === null &&
        validateEmail(values.email) === null &&
        validatePassword(values.password) === null &&
        validateConfirmation(values.password_confirmation) === null
    );
}
</script>

<template>
    <Head title="Register" />

    <GoogleSignIn :enabled="googleEnabled" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        :on-before="validateAll"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-4"
        novalidate
    >
        <AuthField
            id="name"
            ref="nameField"
            v-model="values.name"
            name="name"
            label="Name"
            autocomplete="name"
            placeholder="Your name"
            :validate="validateName"
            :server-error="errors.name"
            autofocus
        />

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
        />

        <div>
            <AuthField
                id="password"
                ref="passwordField"
                v-model="values.password"
                name="password"
                type="password"
                label="Password"
                autocomplete="new-password"
                :validate="validatePassword"
                :server-error="errors.password"
            />
            <PasswordStrength
                :password="values.password"
                :requirements="requirements"
            />
        </div>

        <AuthField
            id="password_confirmation"
            ref="confirmationField"
            v-model="values.password_confirmation"
            name="password_confirmation"
            type="password"
            label="Confirm password"
            autocomplete="new-password"
            :validate="validateConfirmation"
            :server-error="errors.password_confirmation"
        />

        <AuthSubmitButton
            :processing="processing"
            label="Create account"
            loading-label="Creating your account…"
            data-test="register-user-button"
        />

        <p class="auth-status" aria-live="polite" :aria-busy="processing" />

        <p class="text-center">
            Already have an account?
            <Link :href="login()" class="auth-link">Log in</Link>
        </p>
    </Form>
</template>
