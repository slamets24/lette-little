<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Plus, ShieldCheck, UserCog } from '@lucide/vue';
import { nextTick, reactive, ref } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { dashboard } from '@/routes';
import {
    create as usersCreate,
    password as updatePassword,
    index as usersIndex,
} from '@/routes/admin/users';

type AdminUser = {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'superadmin';
    email_verified_at: string | null;
    created_at: string | null;
};

type AdminUserStats = {
    admins: number;
    superadmins: number;
};

const props = defineProps<{
    users: AdminUser[];
    stats: AdminUserStats;
    filters: { type: 'admin' | 'customer'; search: string };
    customers: {
        data: {
            id: number;
            name: string;
            email: string;
            orders_count: number;
            email_verified: boolean;
            created_at: string | null;
        }[];
        total: number;
        current_page: number;
        last_page: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    } | null;
}>();
const filtersForm = reactive({ ...props.filters });
function searchUsers(): void {
    router.get(usersIndex.url(), filtersForm, {
        preserveState: true,
        replace: true,
    });
}

const resetUser = ref<AdminUser | null>(null);
const passwordForm = useForm({ password: '', password_confirmation: '' });
async function selectPasswordUser(user: AdminUser): Promise<void> {
    resetUser.value = user;
    passwordForm.resetAndClearErrors();
    await nextTick();
    document.getElementById('admin-new-password')?.focus();
}
function savePassword(): void {
    if (!resetUser.value) {
        return;
    }

    passwordForm.patch(updatePassword.url(resetUser.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            resetUser.value = null;
            passwordForm.reset();
        },
    });
}

const dateFormatter = new Intl.DateTimeFormat('id-ID', {
    dateStyle: 'medium',
});

function formatDate(value: string | null): string {
    return value ? dateFormatter.format(new Date(value)) : 'No date';
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
            {
                title: 'Pengguna',
                href: usersIndex(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Pengguna" />

    <div class="flex h-full min-w-0 flex-1 flex-col gap-5 p-4 md:p-6">
        <div
            class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between"
        >
            <div class="grid gap-1">
                <h1
                    class="text-2xl font-semibold tracking-normal text-foreground"
                >
                    Pengguna
                </h1>
                <p class="text-sm text-muted-foreground">
                    Kelola akses admin dan lihat pelanggan yang terdaftar.
                </p>
            </div>
            <Button as-child>
                <Link :href="usersCreate()">
                    <Plus />
                    Buat admin
                </Link>
            </Button>
        </div>

        <nav class="flex flex-wrap gap-2" aria-label="Jenis pengguna">
            <Button
                as-child
                :variant="filters.type === 'admin' ? 'default' : 'outline'"
                ><Link
                    :href="usersIndex({ query: { type: 'admin' } })"
                    :aria-current="
                        filters.type === 'admin' ? 'page' : undefined
                    "
                    >Admin</Link
                ></Button
            >
            <Button
                as-child
                :variant="filters.type === 'customer' ? 'default' : 'outline'"
                ><Link
                    :href="usersIndex({ query: { type: 'customer' } })"
                    :aria-current="
                        filters.type === 'customer' ? 'page' : undefined
                    "
                    >Pelanggan</Link
                ></Button
            >
        </nav>
        <form
            class="flex max-w-xl flex-wrap items-end gap-3"
            @submit.prevent="searchUsers"
        >
            <label for="users-search" class="grid min-w-0 flex-1 gap-2 text-sm"
                >Cari nama atau email<Input
                    id="users-search"
                    v-model="filtersForm.search"
                    type="search"
                    maxlength="120"
            /></label>
            <Button type="submit">Cari</Button>
        </form>

        <section
            v-if="filters.type === 'customer' && customers"
            class="space-y-4"
        >
            <h2 class="text-lg font-semibold">
                Pelanggan terdaftar ({{ customers.total }})
            </h2>
            <div
                class="overflow-x-auto rounded-lg border bg-card"
                role="region"
                aria-label="Daftar pelanggan"
                tabindex="0"
            >
                <table class="w-full min-w-[620px] text-left text-sm">
                    <thead class="border-b bg-muted/40">
                        <tr>
                            <th class="p-3">Nama</th>
                            <th class="p-3">Email</th>
                            <th class="p-3 text-right">Pesanan</th>
                            <th class="p-3">Verifikasi email</th>
                            <th class="p-3">Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr
                            v-for="customer in customers.data"
                            :key="customer.id"
                        >
                            <td class="p-3 font-medium">{{ customer.name }}</td>
                            <td class="p-3">{{ customer.email }}</td>
                            <td class="p-3 text-right">
                                {{ customer.orders_count }}
                            </td>
                            <td class="p-3">
                                {{
                                    customer.email_verified
                                        ? 'Terverifikasi'
                                        : 'Belum terverifikasi'
                                }}
                            </td>
                            <td class="p-3">
                                {{ formatDate(customer.created_at) }}
                            </td>
                        </tr>
                        <tr v-if="!customers.data.length">
                            <td
                                colspan="5"
                                class="p-8 text-center text-muted-foreground"
                            >
                                Tidak ada pelanggan yang cocok dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <nav
                class="flex flex-wrap items-center justify-between gap-3 text-sm"
                aria-label="Halaman pelanggan"
            >
                <p>
                    Halaman {{ customers.current_page }} dari
                    {{ customers.last_page }}
                </p>
                <div class="flex gap-2">
                    <Button
                        v-if="customers.prev_page_url"
                        as-child
                        variant="outline"
                        ><Link :href="customers.prev_page_url"
                            >Sebelumnya</Link
                        ></Button
                    ><Button
                        v-if="customers.next_page_url"
                        as-child
                        variant="outline"
                        ><Link :href="customers.next_page_url"
                            >Berikutnya</Link
                        ></Button
                    >
                </div>
            </nav>
        </section>

        <div v-if="filters.type === 'admin'" class="grid gap-4 md:grid-cols-2">
            <Card>
                <CardHeader
                    class="flex flex-row items-center justify-between gap-3 pb-2"
                >
                    <CardTitle
                        class="text-sm font-medium text-muted-foreground"
                    >
                        Admin Accounts
                    </CardTitle>
                    <UserCog class="size-4 text-muted-foreground" />
                </CardHeader>
                <CardContent>
                    <div
                        class="text-2xl font-semibold tracking-normal text-foreground"
                    >
                        {{ stats.admins }}
                    </div>
                    <p class="mt-1 text-xs text-muted-foreground">
                        Operational dashboard users created by superadmin.
                    </p>
                </CardContent>
            </Card>

            <Card>
                <CardHeader
                    class="flex flex-row items-center justify-between gap-3 pb-2"
                >
                    <CardTitle
                        class="text-sm font-medium text-muted-foreground"
                    >
                        Superadmins
                    </CardTitle>
                    <ShieldCheck class="size-4 text-muted-foreground" />
                </CardHeader>
                <CardContent>
                    <div
                        class="text-2xl font-semibold tracking-normal text-foreground"
                    >
                        {{ stats.superadmins }}
                    </div>
                    <p class="mt-1 text-xs text-muted-foreground">
                        Seeded owners who can create admin accounts.
                    </p>
                </CardContent>
            </Card>
        </div>

        <section
            v-if="resetUser"
            class="grid max-w-xl gap-4 rounded-lg border bg-card p-5"
            aria-labelledby="reset-admin-title"
        >
            <h2 id="reset-admin-title" class="text-lg font-semibold">
                Ubah kata sandi {{ resetUser.name }}
            </h2>
            <form class="grid gap-4" @submit.prevent="savePassword">
                <label class="grid gap-2 text-sm" for="admin-new-password"
                    >Kata sandi baru<Input
                        id="admin-new-password"
                        v-model="passwordForm.password"
                        type="password"
                        autocomplete="new-password"
                        required
                /></label>
                <label
                    class="grid gap-2 text-sm"
                    for="admin-password-confirmation"
                    >Konfirmasi kata sandi<Input
                        id="admin-password-confirmation"
                        v-model="passwordForm.password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        required
                /></label>
                <p
                    v-if="passwordForm.errors.password"
                    role="alert"
                    class="text-sm text-destructive"
                >
                    {{ passwordForm.errors.password }}
                </p>
                <div class="flex gap-2">
                    <Button type="submit" :disabled="passwordForm.processing">{{
                        passwordForm.processing
                            ? 'Menyimpan…'
                            : 'Simpan kata sandi'
                    }}</Button
                    ><Button
                        type="button"
                        variant="outline"
                        :disabled="passwordForm.processing"
                        @click="
                            resetUser = null;
                            passwordForm.resetAndClearErrors();
                        "
                        >Batal</Button
                    >
                </div>
            </form>
        </section>

        <Card v-if="filters.type === 'admin'">
            <CardHeader>
                <CardTitle class="text-base">Dashboard Access</CardTitle>
            </CardHeader>
            <CardContent>
                <div v-if="users.length" class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-sm">
                        <thead
                            class="border-b text-xs text-muted-foreground uppercase"
                        >
                            <tr>
                                <th class="py-3 pr-4 font-medium">Name</th>
                                <th class="px-4 py-3 font-medium">Email</th>
                                <th class="px-4 py-3 font-medium">Role</th>
                                <th class="py-3 pl-4 text-right font-medium">
                                    Created
                                </th>
                                <th class="py-3 pl-4 text-right font-medium">
                                    Tindakan
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr
                                v-for="user in users"
                                :key="user.id"
                                class="align-middle"
                            >
                                <td
                                    class="py-3 pr-4 font-medium text-foreground"
                                >
                                    {{ user.name }}
                                </td>
                                <td class="px-4 py-3 text-muted-foreground">
                                    {{ user.email }}
                                </td>
                                <td class="px-4 py-3">
                                    <Badge
                                        :variant="
                                            user.role === 'superadmin'
                                                ? 'default'
                                                : 'secondary'
                                        "
                                    >
                                        {{
                                            user.role === 'superadmin'
                                                ? 'Superadmin'
                                                : 'Admin'
                                        }}
                                    </Badge>
                                </td>
                                <td
                                    class="py-3 pl-4 text-right text-muted-foreground"
                                >
                                    {{ formatDate(user.created_at) }}
                                </td>
                                <td class="py-3 pl-4 text-right">
                                    <Button
                                        v-if="user.role === 'admin'"
                                        variant="outline"
                                        size="sm"
                                        @click="selectPasswordUser(user)"
                                        >Ubah kata sandi</Button
                                    >
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div
                    v-else
                    class="rounded-md border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    No admin users yet.
                </div>
            </CardContent>
        </Card>
    </div>
</template>
