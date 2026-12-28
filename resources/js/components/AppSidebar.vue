<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Award,
    BookOpenCheck,
    Building2,
    CalendarCheck2,
    ClipboardCheck,
    FileQuestion,
    Globe,
    GraduationCap,
    LayoutGrid,
    Megaphone,
    MonitorCheck,
    Trophy,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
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
import type { NavGroup, NavItem } from '@/types';

const page = usePage();
const roles = computed<string[]>(() => page.props.auth?.roles ?? []);

const hasRole = (role: string): boolean => roles.value.includes(role);
const isAdmin = computed(() => hasRole('admin'));

const navGroups = computed<NavGroup[]>(() => {
    const groups: NavGroup[] = [
        {
            label: 'Utama',
            items: [
                {
                    title: 'Dashboard',
                    href: dashboard(),
                    icon: LayoutGrid,
                },
            ],
        },
    ];

    if (isAdmin.value) {
        groups.push({
            label: 'Admin',
            items: [
                {
                    title: 'Pengguna & Role',
                    href: '/admin/users',
                    icon: Users,
                },
                {
                    title: 'Data Master',
                    href: '/admin/master',
                    icon: Building2,
                },
                {
                    title: 'Event Olimpiade',
                    href: '/admin/olympiads',
                    icon: Trophy,
                },
                {
                    title: 'Pengumuman & Sertifikat',
                    href: '/admin/announcements',
                    icon: Megaphone,
                },
                {
                    title: 'Pengaturan Sertifikat',
                    href: '/admin/certificates/settings',
                    icon: Award,
                },
            ],
        });
    }

    if (hasRole('guru') || isAdmin.value) {
        groups.push({
            label: 'Guru',
            items: [
                {
                    title: 'Bank Soal (LaTeX)',
                    href: '/guru/questions',
                    icon: FileQuestion,
                },
                {
                    title: 'Paket & Jadwal Ujian',
                    href: '/guru/exams',
                    icon: CalendarCheck2,
                },
                {
                    title: 'Koreksi & Hasil',
                    href: '/guru/grading',
                    icon: ClipboardCheck,
                },
            ],
        });
    }

    if (hasRole('pengawas') || isAdmin.value) {
        groups.push({
            label: 'Pengawas',
            items: [
                {
                    title: 'Sesi, Token & Monitor',
                    href: '/pengawas/sessions',
                    icon: MonitorCheck,
                },
            ],
        });
    }

    if (hasRole('siswa') || isAdmin.value) {
        groups.push({
            label: 'Siswa / Peserta',
            items: [
                {
                    title: 'Ujian Sekolah',
                    href: '/siswa/exams',
                    icon: BookOpenCheck,
                },
                {
                    title: 'Olimpiade & Sertifikat',
                    href: '/siswa/olympiads',
                    icon: GraduationCap,
                },
            ],
        });
    }

    return groups;
});

const footerNavItems: NavItem[] = [
    {
        title: 'Halaman Publik',
        href: home(),
        icon: Globe,
    },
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

        <SidebarContent>
            <NavMain
                v-for="group in navGroups"
                :key="group.label"
                :label="group.label"
                :items="group.items"
            />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
