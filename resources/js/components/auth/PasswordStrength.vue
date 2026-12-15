<script setup lang="ts">
import { computed } from 'vue';
import { passwordCriteria, passwordStrength } from '@/lib/authValidation';
import type { PasswordRequirements } from '@/lib/authValidation';

const props = defineProps<{
    password: string;
    requirements: PasswordRequirements;
}>();

const STRENGTH_LABELS = [
    '',
    'Add a little more strength',
    'Getting stronger',
    'Strong enough to continue',
] as const;

const level = computed(() =>
    passwordStrength(props.password, props.requirements),
);
const criteria = computed(() =>
    passwordCriteria(props.password, props.requirements),
);
</script>

<template>
    <div v-if="password !== ''" class="auth-strength" :data-level="level">
        <div class="flex gap-1.5" aria-hidden="true">
            <span
                v-for="step in 3"
                :key="step"
                class="auth-strength-bar"
                :class="{ 'is-on': step <= level }"
            />
        </div>
        <p class="auth-strength-label" role="status" aria-live="polite">
            {{ STRENGTH_LABELS[level] }}
        </p>
        <ul class="auth-criteria">
            <li v-for="criterion in criteria" :key="criterion.label">
                <span aria-hidden="true">{{ criterion.met ? '✓' : '○' }}</span>
                {{ criterion.label }}
                <span class="sr-only">{{
                    criterion.met ? '(done)' : '(not yet)'
                }}</span>
            </li>
        </ul>
    </div>
</template>
