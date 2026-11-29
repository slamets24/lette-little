<script setup lang="ts">
import { Form, Head, setLayoutProps } from '@inertiajs/vue3';
import { computed, nextTick, onUnmounted, ref, watchEffect } from 'vue';
import InputError from '@/components/InputError.vue';
import LetteButton from '@/components/lette/LetteButton.vue';
import { Input } from '@/components/ui/input';
import {
    InputOTP,
    InputOTPGroup,
    InputOTPSlot,
} from '@/components/ui/input-otp';
import { store } from '@/routes/two-factor/login';
import type { TwoFactorConfigContent } from '@/types';

const showRecoveryInput = ref<boolean>(false);
const code = ref<string>('');
let focusOtp = false;
let focusRecovery = false;
let active = true;
onUnmounted(() => {
    active = false;
});

const handleOtpError = (errors: Record<string, string>): void => {
    code.value = '';
    focusOtp = !!errors.code;
};

const finishRecovery = async (): Promise<void> => {
    if (!focusRecovery) {
        return;
    }

    focusRecovery = false;
    await nextTick();

    if (active && showRecoveryInput.value) {
        document.getElementById('recovery_code')?.focus();
    }
};

const finishOtp = async (): Promise<void> => {
    if (!focusOtp) {
        return;
    }

    focusOtp = false;
    await nextTick();

    if (active && !showRecoveryInput.value) {
        document.getElementById('otp')?.focus();
    }
};

const authConfigContent = computed<TwoFactorConfigContent>(() => {
    if (showRecoveryInput.value) {
        return {
            title: 'Recovery code',
            description:
                'Please confirm access to your account by entering one of your emergency recovery codes.',
            buttonText: 'login using an authentication code',
        };
    }

    return {
        title: 'Authentication code',
        description:
            'Enter the authentication code provided by your authenticator application.',
        buttonText: 'login using a recovery code',
    };
});

watchEffect(() => {
    setLayoutProps({
        title: authConfigContent.value.title,
        description: authConfigContent.value.description,
    });
});

const toggleRecoveryMode = (clearErrors: () => void): void => {
    showRecoveryInput.value = !showRecoveryInput.value;
    clearErrors();
    code.value = '';
};
</script>

<template>
    <Head title="Two-factor authentication" />

    <div class="space-y-6">
        <template v-if="!showRecoveryInput">
            <Form
                v-bind="store.form()"
                class="space-y-4"
                reset-on-error
                @error="handleOtpError"
                @finish="finishOtp"
                #default="{ errors, processing, clearErrors }"
            >
                <input type="hidden" name="code" :value="code" />
                <div
                    class="flex flex-col items-center justify-center space-y-3 text-center"
                >
                    <div class="flex w-full items-center justify-center">
                        <InputOTP
                            id="otp"
                            v-model="code"
                            :aria-invalid="errors.code ? 'true' : undefined"
                            :aria-describedby="
                                errors.code ? 'otp-error' : undefined
                            "
                            :maxlength="6"
                            :disabled="processing"
                            autofocus
                        >
                            <InputOTPGroup>
                                <InputOTPSlot
                                    v-for="index in 6"
                                    :key="index"
                                    :index="index - 1"
                                />
                            </InputOTPGroup>
                        </InputOTP>
                    </div>
                    <InputError
                        id="otp-error"
                        role="alert"
                        :message="errors.code"
                    />
                </div>
                <LetteButton type="submit" block :disabled="processing"
                    >Continue</LetteButton
                >
                <div class="text-center text-sm text-muted-foreground">
                    <span>or you can </span>
                    <button
                        type="button"
                        class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                        @click="() => toggleRecoveryMode(clearErrors)"
                    >
                        {{ authConfigContent.buttonText }}
                    </button>
                </div>
            </Form>
        </template>

        <template v-else>
            <Form
                v-bind="store.form()"
                class="space-y-4"
                reset-on-error
                @error="(errors) => (focusRecovery = !!errors.recovery_code)"
                @finish="finishRecovery"
                #default="{ errors, processing, clearErrors }"
            >
                <Input
                    id="recovery_code"
                    :aria-invalid="errors.recovery_code ? 'true' : undefined"
                    :aria-describedby="
                        errors.recovery_code ? 'recovery_code-error' : undefined
                    "
                    name="recovery_code"
                    type="text"
                    placeholder="Enter recovery code"
                    :autofocus="showRecoveryInput"
                    required
                />
                <InputError
                    id="recovery_code-error"
                    role="alert"
                    :message="errors.recovery_code"
                />
                <LetteButton type="submit" block :disabled="processing"
                    >Continue</LetteButton
                >

                <div class="text-center text-sm text-muted-foreground">
                    <span>or you can </span>
                    <button
                        type="button"
                        class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                        @click="() => toggleRecoveryMode(clearErrors)"
                    >
                        {{ authConfigContent.buttonText }}
                    </button>
                </div>
            </Form>
        </template>
    </div>
</template>
