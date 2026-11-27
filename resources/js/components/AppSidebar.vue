<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    BarChart3,
    ClipboardList,
    FolderHeart,
    History,
    House,
    LayoutGrid,
    ListTree,
    MessageSquare,
    Package,
    Settings,
    ShoppingCart,
    Tag,
    UsersRound,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard, home } from '@/routes';
import { index as cartsIndex } from '@/routes/admin/carts';
import { index as categoriesIndex } from '@/routes/admin/categories';
import { index as collectionsIndex } from '@/routes/admin/collections';
import { index as homepageIndex } from '@/routes/admin/homepage';
import { index as ordersIndex } from '@/routes/admin/orders';
import { index as productsIndex } from '@/routes/admin/products';
import { index as promosIndex } from '@/routes/admin/promos';
import { sales as salesIndex } from '@/routes/admin/reports';
import { index as restoreIndex } from '@/routes/admin/restore';
import { index as reviewsIndex } from '@/routes/admin/reviews';
import { index as settingsIndex } from '@/routes/admin/settings';
import { index as usersIndex } from '@/routes/admin/users';
import type { NavItem } from '@/types';

const page = usePage();

const navGroups = computed<{ label: string; items: NavItem[] }[]>(() => [
    {
        label: '',
        items: [{ title: 'Dasbor', href: dashboard(), icon: LayoutGrid }],
    },
    {
        label: 'Penjualan',
        items: [
            { title: 'Pesanan', href: ordersIndex(), icon: ClipboardList },
            { title: 'Laporan Penjualan', href: salesIndex(), icon: BarChart3 },
            { title: 'Keranjang', href: cartsIndex(), icon: ShoppingCart },
        ],
    },
    {
        label: 'Katalog',
        items: [
            { title: 'Produk', href: productsIndex(), icon: Package },
            { title: 'Kategori', href: categoriesIndex(), icon: ListTree },
            { title: 'Koleksi', href: collectionsIndex(), icon: FolderHeart },
            { title: 'Promo', href: promosIndex(), icon: Tag },
            { title: 'Ulasan', href: reviewsIndex(), icon: MessageSquare },
        ],
    },
    {
        label: 'Pengaturan',
        items: [
            { title: 'Konten Toko', href: homepageIndex(), icon: House },
            {
                title: 'Pembayaran & Pengiriman',
                href: settingsIndex(),
                icon: Settings,
            },
            ...(page.props.auth?.user?.is_super_admin
                ? [
                      {
                          title: 'Pengguna Admin',
                          href: usersIndex(),
                          icon: UsersRound,
                      },
                      {
                          title: 'Pemulihan Data',
                          href: restoreIndex(),
                          icon: History,
                      },
                  ]
                : []),
        ],
    },
]);

const storeNavItems: NavItem[] = [
    { title: 'Kembali ke Toko', href: home(), icon: House, isActive: false },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent class="gap-4">
            <nav aria-label="Menu admin" class="grid gap-4">
                <NavMain
                    v-for="(group, index) in navGroups"
                    :key="index"
                    :label="group.label"
                    :items="group.items"
                />
            </nav>
        </SidebarContent>

        <SidebarFooter>
            <NavMain label="" :items="storeNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
