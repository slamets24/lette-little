<script setup lang="ts">
import CloudMark from '@/components/auth/CloudMark.vue';
</script>

<template>
    <div class="relative h-full w-full overflow-hidden" aria-hidden="true">
        <div
            class="absolute inset-3.5 rounded-[18px] border-2 border-dashed border-[var(--auth-ink)]/40 lg:inset-9 lg:rounded-[30px]"
        />
        <svg
            viewBox="0 0 400 560"
            class="absolute inset-0 hidden h-full w-full lg:block"
            preserveAspectRatio="xMidYMid meet"
            fill="none"
        >
            <path
                d="M40 360q80-40 160 0t160 0"
                stroke="#5E625B"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-dasharray="2 9"
            />
            <path
                d="M120 300h160"
                stroke="#5E625B"
                stroke-width="2"
                stroke-linecap="round"
            />
            <path
                d="M200 300v-14"
                stroke="#5E625B"
                stroke-width="2"
                stroke-linecap="round"
            />
            <path
                d="M150 318l-18 8 8 44 16-6 4 40h80l4-40 16 6 8-44-18-8q-14 20-50 20t-50-20z"
                fill="#D9C7B8"
                stroke="#5E625B"
                stroke-width="2"
                stroke-linejoin="round"
            />
            <path
                d="M178 390h44"
                stroke="#E7B8A6"
                stroke-width="4"
                stroke-linecap="round"
            />
        </svg>
        <div class="absolute inset-x-0 top-6 flex justify-center lg:top-[14%]">
            <CloudMark :size="96" class="auth-float" />
        </div>
    </div>
</template>
