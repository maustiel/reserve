<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    ClipboardCheck,
    FileText,
    Home,
    LayoutGrid,
    Package,
    RotateCcw,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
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
import { type NavItem } from '@/types';
import AppLogo from './AppLogo.vue';

interface AuthUser {
    name: string;
    role?: string;
}

const page = usePage<{ auth?: { user?: AuthUser | null } }>();
const isManager = computed(() => page.props.auth?.user?.role === 'manager');

const homeHref = computed(() =>
    isManager.value ? '/manager/dashboard' : '/borrower/catalog',
);

const mainNavItems = computed<NavItem[]>(() => {
    if (isManager.value) {
        return [
            {
                title: 'Tableau de bord',
                href: '/manager/dashboard',
                icon: LayoutGrid,
            },
            {
                title: 'Inventaire',
                href: '/manager/equipment',
                icon: Package,
            },
            {
                title: 'Remises',
                href: '/manager/handovers',
                icon: ClipboardCheck,
            },
            {
                title: 'Retours',
                href: '/manager/returns',
                icon: RotateCcw,
            },
            {
                title: 'Fiches de prêt',
                href: '/manager/loans',
                icon: FileText,
            },
            {
                title: 'Emprunteurs',
                href: '/manager/borrowers',
                icon: Users,
            },
        ];
    }

    return [
        {
            title: 'Catalogue',
            href: '/borrower/catalog',
            icon: Package,
        },
        {
            title: 'Mes prêts',
            href: '/borrower/loans',
            icon: FileText,
        },
    ];
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="homeHref">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton as-child>
                        <Link href="/">
                            <Home />
                            <span>Retour au site</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
