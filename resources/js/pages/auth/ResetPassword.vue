<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';
import AuthField from '@/components/auth/AuthField.vue';
import AuthSubmitButton from '@/components/auth/AuthSubmitButton.vue';
import PasswordStrength from '@/components/auth/PasswordStrength.vue';
import {
    parsePasswordRules,
    validateNewPassword,
    validatePasswordConfirmation,
} from '@/lib/authValidation';
import { update } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Choose a new password',
        description: 'Please enter your new password below.',
    },
});

const props = defineProps<{
    token: string;
    email: string;
    passwordRules: string;
}>();

const requirements = computed(() => parsePasswordRules(props.passwordRules));
const values = reactive({ password: '', password_confirmation: '' });

const validatePassword = (value: string) =>
    validateNewPassword(value, requirements.value);
const validateConfirmation = (value: string) =>
    validatePasswordConfirmation(value, values.password);

const canSubmit = () =>
    validatePassword(values.password) === null &&
    validateConfirmation(values.password_confirmation) === null;
</script>

<template>
    <Head title="Reset password" />

    <Form
        v-bind="update.form()"
        :transform="(data) => ({ ...data, token, email })"
        :reset-on-success="['password', 'password_confirmation']"
        :on-before="canSubmit"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-4"
        novalidate
    >
        <AuthField
            id="email"
            :model-value="email"
            name="email"
            type="email"
            label="Email"
            autocomplete="email"
            :server-error="errors.email"
            readonly
        />

        <div>
            <AuthField
                id="password"
                v-model="values.password"
                name="password"
                type="password"
                label="New password"
                autocomplete="new-password"
                :validate="validatePassword"
                :server-error="errors.password"
                autofocus
            />
            <PasswordStrength
                :password="values.password"
                :requirements="requirements"
            />
        </div>

        <AuthField
            id="password_confirmation"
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
            label="Reset password"
            loading-label="Resetting…"
            data-test="reset-password-button"
        />
    </Form>
</template>
