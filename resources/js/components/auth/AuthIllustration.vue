<script setup lang="ts">
import CloudMark from '@/components/auth/CloudMark.vue';
</script>

<template>
    <div class="relative h-full w-full overflow-hidden" aria-hidden="true">
        <svg
            viewBox="0 0 400 560"
            class="absolute inset-0 h-full w-full"
            preserveAspectRatio="xMidYMid slice"
            fill="none"
        >
            <circle cx="90" cy="110" r="150" fill="#AFC5B8" opacity="0.35" />
            <circle cx="340" cy="470" r="170" fill="#E7B8A6" opacity="0.35" />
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
        <CloudMark
            :size="96"
            class="auth-float absolute top-[14%] left-[24%]"
        />
        <CloudMark
            :size="48"
            class="auth-float absolute top-[28%] right-[18%] [animation-delay:-3s]"
        />
    </div>
</template>
