<template>
    <div class="relative h-full w-full overflow-hidden" aria-hidden="true">
        <svg
            v-for="cloud in 3"
            :key="cloud"
            viewBox="0 0 120 60"
            fill="none"
            class="auth-cloud absolute text-[var(--lette-brand)] opacity-[0.22]"
            :class="{
                'top-[18%] left-[6%] w-[70px] lg:top-[10%] lg:left-[10%] lg:w-[150px]':
                    cloud === 1,
                'top-[22%] right-[7%] w-[54px] lg:top-[20%] lg:right-[12%] lg:w-[110px]':
                    cloud === 2,
                'right-[16%] bottom-[9%] hidden w-[170px] lg:block':
                    cloud === 3,
            }"
        >
            <path
                d="M18 50h78c14 0 19-20 3-24-4-14-24-17-32-4C56 8 36 10 32 26 16 22 6 44 18 50Z"
                stroke="currentColor"
                stroke-width="3"
            />
        </svg>

        <img
            src="/images/lette/logo-footer.png"
            alt=""
            width="300"
            height="560"
            class="absolute top-1/2 left-1/2 hidden w-[300px] -translate-x-1/2 -translate-y-1/2 lg:block"
        />
        <img
            src="/images/lette/auth/logo-cloud.webp"
            alt=""
            width="128"
            height="85"
            class="absolute top-1/2 left-1/2 w-[128px] -translate-x-1/2 -translate-y-1/2 lg:hidden"
        />
    </div>
</template>
