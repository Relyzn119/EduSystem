<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    Award,
    BookOpen,
    BookOpenCheck,
    Building2,
    CalendarDays,
    CheckCircle2,
    ChevronDown,
    Clock,
    FileCheck2,
    GraduationCap,
    Layers,
    Leaf,
    LockKeyhole,
    Mail,
    MapPin,
    Menu,
    PhoneCall,
    Quote,
    Search,
    ShieldCheck,
    Sigma,
    Star,
    Trophy,
    Users,
    X,
    XCircle,
} from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import MathText from '@/components/MathText.vue';
import { dashboard, login, register } from '@/routes';

type SubjectItem = {
    id: number;
    code: string;
    name: string;
    description?: string | null;
    color?: string | null;
};

type RoundItem = {
    id: number;
    name: string;
    round_order: number;
    starts_at: string | null;
    ends_at: string | null;
    description: string | null;
};

type EventItem = {
    id: number;
    title: string;
    slug: string;
    subtitle: string | null;
    description: string | null;
    theme_badge: string | null;
    registration_start: string;
    registration_end: string;
    event_date: string | null;
    quota: number | null;
    fee_amount: number;
    status: string;
    is_featured: boolean;
    registrations_count: number;
    subjects: SubjectItem[];
    rounds?: RoundItem[];
};

type AnnouncementItem = {
    id: number;
    title: string;
    slug: string;
    category: string;
    summary: string;
    is_pinned: boolean;
    published_at: string | null;
};

type SampleQuestion = {
    id: number;
    body: string;
    difficulty: string;
    subject: SubjectItem;
    options: Array<{
        id: number;
        label: string;
        body: string;
    }>;
};

type CertificateResult = {
    certificate_code: string;
    recipient_name: string;
    school_name: string;
    event_title: string;
    subject_name: string;
    achievement: string;
    issued_at: string;
    is_valid: boolean;
};

const props = defineProps<{
    hostSchool: {
        id: number;
        name: string;
        city: string | null;
        address: string | null;
    } | null;
    featuredEvent: EventItem | null;
    events: EventItem[];
    olympiadFields: SubjectItem[];
    announcements: AnnouncementItem[];
    sampleQuestion: SampleQuestion | null;
    stats: {
        participants: number;
        schools: number;
        events: number;
        fields: number;
        questions: number;
    };
}>();

const mobileMenuOpen = ref(false);
const isScrolled = ref(false);
const selectedDemoOption = ref<string | null>(null);
const openFaqIndex = ref<number | null>(0);

const certificateCode = ref('');
const certificateLoading = ref(false);
const certificateError = ref<string | null>(null);
const certificateResult = ref<CertificateResult | null>(null);

const contactName = ref('');
const contactEmail = ref('');
const contactMessage = ref('');
const contactSubmitted = ref(false);

const hostSchoolName = computed(
    () => props.hostSchool?.name ?? 'SMA Negeri 1 Cendekia Nusantara',
);

const navLinks = [
    { label: 'Event', href: '#event' },
    { label: 'Bidang', href: '#bidang' },
    { label: 'Demo Soal', href: '#demo-soal' },
    { label: 'Alur', href: '#alur' },
    { label: 'Pengumuman', href: '#pengumuman' },
    { label: 'Cek Sertifikat', href: '#sertifikat' },
    { label: 'FAQ', href: '#faq' },
];

const heroImage =
    'https://images.unsplash.com/photo-1588072432836-e10032774350?q=80&w=2072&auto=format&fit=crop';
const aboutImage =
    'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=2022&auto=format&fit=crop';

const programImages = [
    'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?q=80&w=2120&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1502086223501-7ea6ecd79368?q=80&w=2038&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=2070&auto=format&fit=crop',
];

const galleryItems = [
    {
        url: 'https://images.unsplash.com/photo-1540479859555-17af45c78602?q=80&w=2070&auto=format&fit=crop',
        caption: 'Pelaksanaan CBT Terpadu',
    },
    {
        url: 'https://images.unsplash.com/photo-1560421683-6856ea585c78?q=80&w=2069&auto=format&fit=crop',
        caption: 'Pembinaan Peserta Olimpiade',
    },
    {
        url: 'https://images.unsplash.com/photo-1596464716127-f2a82984de30?q=80&w=2070&auto=format&fit=crop',
        caption: 'Evaluasi & Analisis Soal',
    },
    {
        url: 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?q=80&w=2070&auto=format&fit=crop',
        caption: 'Penganugerahan Juara & Medali',
    },
];

const announcementAvatars = [
    'https://i.pravatar.cc/150?u=1',
    'https://i.pravatar.cc/150?u=2',
    'https://i.pravatar.cc/150?u=3',
];

const programCards = computed(() => {
    const dbCards = props.events.slice(0, 3).map((event, index) => ({
        id: `event-${event.id}`,
        badge: statusMeta(event.status).label,
        title: event.title,
        description: event.description ?? event.subtitle ?? '',
        meta: `${formatDate(event.event_date)} • ${formatCurrency(event.fee_amount)}`,
        subjects: event.subjects.map((subject) => subject.name),
        quota: `${event.registrations_count} / ${event.quota ?? '∞'} peserta`,
        image: programImages[index % programImages.length],
    }));

    if (dbCards.length < 3) {
        dbCards.push({
            id: 'school-cbt',
            badge: 'Internal Sekolah',
            title: 'Ujian Sekolah Berbasis CBT',
            description:
                'Pelaksanaan Penilaian Tengah Semester (PTS), Penilaian Akhir Semester (PAS), serta tryout terintegrasi berbasis kelas dan mata pelajaran.',
            meta: 'Semester Aktif • Token Sesi',
            subjects: ['Pilihan Ganda', 'Esai LaTeX', 'Monitoring Pengawas'],
            quota: `${props.stats.questions} soal tersedia`,
            image: programImages[2],
        });
    }

    return dbCards;
});

const steps = [
    {
        number: '01',
        title: 'Buat Akun Peserta',
        description:
            'Siswa dari sekolah mana pun cukup mendaftar satu kali secara mandiri melalui tombol Daftar Peserta.',
        icon: Users,
    },
    {
        number: '02',
        title: 'Pilih Event & Bidang',
        description:
            'Tentukan event olimpiade aktif dan bidang lomba yang diminati untuk mendapatkan kode registrasi unik.',
        icon: Trophy,
    },
    {
        number: '03',
        title: 'Ikuti Ujian CBT',
        description:
            'Masuk menggunakan token sesi ke ruang ujian layar penuh dengan dukungan rumus LaTeX & pengawasan langsung.',
        icon: BookOpenCheck,
    },
    {
        number: '04',
        title: 'Raih Peringkat & Sertifikat',
        description:
            'Hasil pilihan ganda otomatis, esai dinilai secara objektif, dan e-sertifikat dapat diverifikasi publik.',
        icon: Award,
    },
];

const features = [
    {
        title: 'Dukungan Rumus LaTeX / KaTeX',
        description:
            'Soal pilihan ganda maupun esai menampilkan persamaan matematika, fisika, dan kimia secara tajam tanpa gambar buram.',
        icon: Sigma,
    },
    {
        title: 'Multi-Role Fleksibel',
        description:
            'Dimulai dengan 4 role inti (Admin, Guru, Pengawas, Siswa) berbasis Spatie Permission. Guru dapat merangkap Pengawas, dan siap ditambah role Juri.',
        icon: Layers,
    },
    {
        title: 'Pengawasan & Anti-Cheat',
        description:
            'Token sesi dinamis, acak soal/opsi, serta pencatatan otomatis perpindahan tab dan keluar mode fullscreen untuk pengawas.',
        icon: ShieldCheck,
    },
    {
        title: 'Olimpiade Lintas Sekolah',
        description:
            'Dirancang agar 1 sekolah penyelenggara dapat menerima pendaftar dari berbagai sekolah lain dalam satu sistem terpadu.',
        icon: Building2,
    },
    {
        title: 'PG Otomatis & Siap Esai',
        description:
            'Skor pilihan ganda dihitung instan dengan aturan fleksibel (+4/-1/0 untuk olimpiade atau KKM untuk ujian sekolah).',
        icon: FileCheck2,
    },
    {
        title: 'Verifikasi Sertifikat Publik',
        description:
            'Setiap e-sertifikat memiliki kode unik sehingga sekolah asal maupun instansi luar dapat memvalidasi keasliannya secara daring.',
        icon: Star,
    },
];

const faqs = [
    {
        question:
            'Apakah siswa dari luar sekolah penyelenggara bisa ikut olimpiade?',
        answer: 'Tentu bisa. Sistem ini dirancang khusus agar peserta dari SMA/SMK/MA mana pun dapat mendaftar secara mandiri, mengisi asal sekolah, dan mengikuti babak olimpiade sesuai jadwal.',
    },
    {
        question: 'Apakah sistem ini juga dipakai untuk ujian sekolah biasa?',
        answer: 'Ya. Platform menggabungkan Ujian Sekolah internal (berbasis kelas & semester) serta Event Olimpiade publik dalam satu engine CBT yang sama, dengan aturan skor yang berbeda.',
    },
    {
        question: 'Tipe soal apa saja yang didukung?',
        answer: 'Tahap awal difokuskan pada Pilihan Ganda (dengan penilaian otomatis) dan soal Esai/Uraian. Keduanya mendukung penulisan rumus matematika, fisika, maupun kimia menggunakan format LaTeX/KaTeX.',
    },
    {
        question: 'Bagaimana cara memverifikasi keaslian e-sertifikat?',
        answer: 'Cukup masukkan kode sertifikat (misalnya OLM-2026-0001) pada kolom Cek Sertifikat di halaman ini. Sistem akan menampilkan nama penerima, asal sekolah, bidang lomba, serta status validitasnya.',
    },
    {
        question: 'Apakah seorang guru bisa merangkap tugas pengawas?',
        answer: 'Ya. Arsitektur hak akses sudah menggunakan multi-role sehingga seorang guru dapat sekaligus memegang peran pengawas, dan ke depannya mudah diperluas untuk peran juri.',
    },
];

function handleScroll(): void {
    isScrolled.value = window.scrollY > 40;
}

onMounted(() => {
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});

function formatDate(dateString: string | null | undefined): string {
    if (!dateString) {
        return 'Segera diumumkan';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(dateString));
}

function formatCurrency(amount: number): string {
    if (amount === 0) {
        return 'Gratis';
    }

    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(amount);
}

function statusMeta(status: string): { label: string; className: string } {
    switch (status) {
        case 'open':
            return {
                label: 'Pendaftaran Dibuka',
                className: 'bg-[#02AE40] text-white',
            };
        case 'ongoing':
            return {
                label: 'Sedang Berlangsung',
                className: 'bg-[#CCDC0A] text-zinc-900',
            };
        case 'completed':
            return {
                label: 'Selesai',
                className: 'bg-zinc-800 text-white',
            };
        default:
            return {
                label: 'Segera Hadir',
                className: 'bg-[#CCDC0A] text-zinc-900',
            };
    }
}

function categoryLabel(category: string): string {
    switch (category) {
        case 'olimpiade':
            return 'Olimpiade';
        case 'ujian':
            return 'Ujian Sekolah';
        default:
            return 'Informasi Umum';
    }
}

function fillSampleCode(code: string): void {
    certificateCode.value = code;
    void verifyCertificate();
}

async function verifyCertificate(): Promise<void> {
    const trimmed = certificateCode.value.trim();

    if (!trimmed) {
        certificateError.value =
            'Silakan masukkan kode sertifikat terlebih dahulu.';
        certificateResult.value = null;
        return;
    }

    certificateLoading.value = true;
    certificateError.value = null;
    certificateResult.value = null;

    try {
        const response = await fetch(
            `/certificates/verify?code=${encodeURIComponent(trimmed)}`,
            {
                headers: {
                    Accept: 'application/json',
                },
            },
        );
        const data = await response.json();

        if (!response.ok || !data.found) {
            certificateError.value =
                data.message ??
                'Sertifikat dengan kode tersebut tidak ditemukan.';
            return;
        }

        certificateResult.value = data.certificate as CertificateResult;
    } catch {
        certificateError.value =
            'Terjadi kendala saat memeriksa kode sertifikat. Silakan coba lagi.';
    } finally {
        certificateLoading.value = false;
    }
}

function submitInquiry(): void {
    if (!contactName.value.trim() || !contactMessage.value.trim()) {
        return;
    }

    contactSubmitted.value = true;
    contactName.value = '';
    contactEmail.value = '';
    contactMessage.value = '';
}
</script>

<template>
    <div
        class="font-inter min-h-screen scroll-smooth bg-white text-zinc-900 antialiased selection:bg-[#02AE40] selection:text-white"
    >
        <Head :title="`Beranda — ${hostSchoolName}`" />

        <!-- SECTION 1: HERO & TRANSPARENT NAV -->
        <section class="relative flex min-h-screen flex-col overflow-hidden">
            <!-- Hero Background Image (z-0) -->
            <img
                :src="heroImage"
                alt="Pelaksanaan Ujian & Olimpiade"
                class="absolute inset-0 z-0 h-full w-full object-cover"
            />
            <!-- Hero Gradient Overlay -->
            <div class="hero-gradient absolute inset-0 z-0" />

            <!-- Sticky / Transitioning Navbar -->
            <header
                class="fixed top-0 right-0 left-0 z-50 transition-all duration-300"
                :class="
                    isScrolled
                        ? 'border-b border-zinc-200/80 bg-white/95 text-zinc-900 shadow-sm backdrop-blur-md'
                        : 'bg-transparent text-white'
                "
            >
                <div
                    class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6 lg:px-12"
                >
                    <Link href="/" class="flex items-center gap-3">
                        <div
                            class="flex size-10 items-center justify-center rounded-2xl bg-[#02AE40] text-white shadow-md transition-all"
                        >
                            <Trophy class="size-5" />
                        </div>
                        <div class="leading-none">
                            <div
                                class="font-fjalla text-2xl tracking-tight uppercase"
                                :class="
                                    isScrolled ? 'text-zinc-900' : 'text-white'
                                "
                            >
                                Cendekia CBT
                            </div>
                            <div
                                class="font-fredoka mt-0.5 text-[10px] font-medium tracking-wider uppercase"
                                :class="
                                    isScrolled
                                        ? 'text-[#02AE40]'
                                        : 'text-[#CCDC0A]'
                                "
                            >
                                Ujian Sekolah &amp; Olimpiade
                            </div>
                        </div>
                    </Link>

                    <nav class="hidden items-center gap-1 lg:flex">
                        <a
                            v-for="link in navLinks"
                            :key="link.href"
                            :href="link.href"
                            class="rounded-full px-3.5 py-2 text-sm font-medium transition-all"
                            :class="
                                isScrolled
                                    ? 'text-zinc-700 hover:bg-[#02AE40]/10 hover:text-[#02AE40]'
                                    : 'text-white/90 hover:bg-white/15 hover:text-[#CCDC0A]'
                            "
                        >
                            {{ link.label }}
                        </a>
                    </nav>

                    <div class="flex items-center gap-2.5">
                        <template v-if="$page.props.auth.user">
                            <Link
                                :href="dashboard()"
                                class="hidden items-center gap-2 rounded-full bg-[#02AE40] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition-all hover:bg-[#029436] sm:inline-flex"
                            >
                                Dashboard
                                <ArrowRight class="size-4" />
                            </Link>
                        </template>
                        <template v-else>
                            <Link
                                :href="login()"
                                class="hidden rounded-full px-4 py-2 text-sm font-semibold transition-all sm:inline-flex"
                                :class="
                                    isScrolled
                                        ? 'text-zinc-800 hover:bg-zinc-100'
                                        : 'text-white hover:bg-white/15'
                                "
                            >
                                Masuk
                            </Link>
                            <Link
                                :href="register()"
                                class="hidden items-center gap-1.5 rounded-full bg-[#02AE40] px-5 py-2.5 text-sm font-semibold text-white shadow-md transition-all hover:bg-[#029436] sm:inline-flex"
                            >
                                Daftar Peserta
                            </Link>
                        </template>

                        <button
                            type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            class="inline-flex size-10 items-center justify-center rounded-xl border transition-all lg:hidden"
                            :class="
                                isScrolled
                                    ? 'border-zinc-200 text-zinc-800'
                                    : 'border-white/30 bg-white/10 text-white'
                            "
                            aria-label="Menu navigasi"
                        >
                            <X v-if="mobileMenuOpen" class="size-5" />
                            <Menu v-else class="size-5" />
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div
                    v-if="mobileMenuOpen"
                    class="border-t border-zinc-200 bg-white px-6 py-4 text-zinc-900 shadow-lg lg:hidden"
                >
                    <div class="flex flex-col gap-1">
                        <a
                            v-for="link in navLinks"
                            :key="link.href"
                            :href="link.href"
                            @click="mobileMenuOpen = false"
                            class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-zinc-700 hover:bg-[#02AE40]/10 hover:text-[#02AE40]"
                        >
                            {{ link.label }}
                        </a>
                    </div>
                    <div
                        class="mt-4 flex flex-col gap-2 border-t border-zinc-200 pt-4"
                    >
                        <Link
                            v-if="$page.props.auth.user"
                            :href="dashboard()"
                            class="inline-flex items-center justify-center rounded-full bg-[#02AE40] px-5 py-2.5 text-sm font-semibold text-white"
                        >
                            Buka Dashboard
                        </Link>
                        <template v-else>
                            <Link
                                :href="login()"
                                class="inline-flex items-center justify-center rounded-full border border-zinc-300 px-5 py-2.5 text-sm font-semibold text-zinc-800"
                            >
                                Masuk
                            </Link>
                            <Link
                                :href="register()"
                                class="inline-flex items-center justify-center rounded-full bg-[#02AE40] px-5 py-2.5 text-sm font-semibold text-white"
                            >
                                Daftar Peserta Olimpiade
                            </Link>
                        </template>
                    </div>
                </div>
            </header>

            <!-- Hero Content (z-10) -->
            <div
                class="relative z-10 mx-auto flex w-full max-w-7xl flex-1 items-center px-6 pt-28 pb-16 lg:px-20"
            >
                <div class="grid w-full items-center gap-12 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <div
                            class="font-fredoka inline-flex flex-wrap items-center gap-2 rounded-full bg-white/15 px-4 py-1.5 text-xs font-medium text-white ring-1 ring-white/25 backdrop-blur-sm"
                        >
                            <Star class="size-3.5 text-[#CCDC0A]" />
                            <span>{{ hostSchoolName }}</span>
                            <span class="opacity-50">&bull;</span>
                            <span>Tahun Ajaran 2025-2026</span>
                        </div>

                        <h1
                            class="font-fjalla mt-6 text-6xl leading-[0.9] tracking-tighter text-white uppercase lg:text-[96px]"
                        >
                            Ujian Sekolah
                            <span class="block text-[#CCDC0A]">
                                &amp; Olimpiade
                            </span>
                        </h1>

                        <p
                            class="font-fredoka mt-6 max-w-xl text-lg leading-relaxed text-white/90 sm:text-xl"
                        >
                            Satu platform CBT modern untuk penilaian akademik
                            internal dan kompetisi sains lintas sekolah dengan
                            dukungan rumus
                            <span class="font-semibold text-[#CCDC0A]"
                                >LaTeX / KaTeX</span
                            >, pengawasan real-time, serta e-sertifikat
                            terverifikasi.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <Link
                                :href="
                                    $page.props.auth.user
                                        ? dashboard()
                                        : register()
                                "
                                class="inline-flex items-center gap-2 rounded-full bg-[#02AE40] px-7 py-4 text-sm font-bold text-white shadow-lg transition-all hover:-translate-y-0.5 hover:bg-[#029436]"
                            >
                                {{
                                    $page.props.auth.user
                                        ? 'Masuk ke Dashboard'
                                        : 'Daftar Peserta Olimpiade'
                                }}
                                <ArrowRight class="size-4" />
                            </Link>
                            <a
                                href="#event"
                                class="inline-flex items-center gap-2 rounded-full border-2 border-white/70 bg-white/10 px-7 py-4 text-sm font-bold text-white backdrop-blur-sm transition-all hover:border-[#CCDC0A] hover:bg-white hover:text-zinc-900"
                            >
                                Lihat Event &amp; Jadwal
                            </a>
                        </div>
                    </div>

                    <!-- Highlight Event Floating Card -->
                    <div class="lg:col-span-5">
                        <div
                            class="rounded-[32px] border border-white/20 bg-white/95 p-7 text-zinc-900 shadow-2xl backdrop-blur-md"
                        >
                            <div
                                class="flex items-center justify-between gap-2"
                            >
                                <span
                                    class="font-fredoka inline-flex items-center gap-1.5 rounded-full bg-[#02AE40] px-3.5 py-1 text-xs font-semibold text-white"
                                >
                                    <Trophy class="size-3.5 text-[#CCDC0A]" />
                                    {{
                                        featuredEvent?.theme_badge ??
                                        'Pendaftaran Dibuka'
                                    }}
                                </span>
                                <span
                                    class="font-fredoka rounded-full bg-[#CCDC0A]/30 px-3 py-1 text-xs font-semibold text-zinc-800"
                                >
                                    {{
                                        formatCurrency(
                                            featuredEvent?.fee_amount ?? 0,
                                        )
                                    }}
                                </span>
                            </div>

                            <h2
                                class="font-fjalla mt-4 text-3xl leading-tight tracking-tight text-zinc-900 uppercase"
                            >
                                {{
                                    featuredEvent?.title ??
                                    'Cendekia Science Olympiad 2027'
                                }}
                            </h2>
                            <p class="mt-2 text-sm text-zinc-600">
                                {{
                                    featuredEvent?.subtitle ??
                                    'Terbuka untuk pelajar SMA/SMK/MA dari berbagai sekolah di seluruh Indonesia.'
                                }}
                            </p>

                            <div
                                class="mt-5 grid grid-cols-2 gap-3 rounded-2xl bg-zinc-50 p-4 text-xs"
                            >
                                <div>
                                    <div class="text-zinc-500">Batas Daftar</div>
                                    <div class="mt-0.5 font-semibold text-zinc-900">
                                        {{
                                            formatDate(
                                                featuredEvent?.registration_end,
                                            )
                                        }}
                                    </div>
                                </div>
                                <div>
                                    <div class="text-zinc-500">Kuota</div>
                                    <div class="mt-0.5 font-semibold text-[#02AE40]">
                                        {{
                                            featuredEvent
                                                ? `${featuredEvent.registrations_count} / ${featuredEvent.quota ?? '∞'} Peserta`
                                                : '500 Peserta'
                                        }}
                                    </div>
                                </div>
                            </div>

                            <div
                                class="mt-4 rounded-2xl border border-[#02AE40]/20 bg-[#FDFEE6] px-4 py-3"
                            >
                                <div
                                    class="flex items-center justify-between text-[11px] font-semibold text-[#02AE40]"
                                >
                                    <span class="inline-flex items-center gap-1">
                                        <Sigma class="size-3.5" />
                                        Support Rumus LaTeX / KaTeX
                                    </span>
                                    <span class="text-zinc-500">Live Render</span>
                                </div>
                                <div class="mt-1 text-sm text-zinc-900">
                                    <MathText
                                        content="$$x = \frac{-b \pm \sqrt{b^2 - 4ac}}{2a}$$"
                                    />
                                </div>
                            </div>

                            <div class="mt-5 flex items-center justify-between">
                                <span class="text-xs text-zinc-500">
                                    Pelaksanaan:
                                    {{ formatDate(featuredEvent?.event_date) }}
                                </span>
                                <Link
                                    :href="
                                        $page.props.auth.user
                                            ? dashboard()
                                            : register()
                                    "
                                    class="inline-flex items-center gap-1 text-xs font-bold text-[#02AE40] transition-all hover:translate-x-0.5"
                                >
                                    Daftar Sekarang
                                    <ArrowRight class="size-3.5" />
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 2: CEK SERTIFIKAT (Floating Card rounded-[32px] on bg-zinc-50) -->
        <section
            id="sertifikat"
            class="scroll-mt-20 bg-zinc-50 px-6 py-12 lg:px-20 lg:py-20"
        >
            <div class="mx-auto max-w-6xl">
                <div
                    class="rounded-[32px] border border-zinc-200/80 bg-white p-8 shadow-xl shadow-zinc-200/60 lg:p-12"
                >
                    <div class="grid items-start gap-8 lg:grid-cols-12">
                        <div class="lg:col-span-5">
                            <span
                                class="font-fredoka inline-flex items-center gap-1.5 rounded-full bg-[#CCDC0A]/30 px-3.5 py-1 text-xs font-semibold text-zinc-900"
                            >
                                <Award class="size-3.5 text-[#02AE40]" />
                                Verifikasi Publik
                            </span>
                            <h2
                                class="font-fjalla mt-3 text-4xl tracking-tight text-zinc-900 uppercase lg:text-5xl"
                            >
                                Cek Keaslian E-Sertifikat
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-zinc-600">
                                Masukkan kode unik pada sertifikat peserta atau
                                pemenang olimpiade untuk memastikan keabsahan
                                dokumen secara langsung dari database resmi.
                            </p>
                            <div
                                class="mt-5 flex flex-wrap items-center gap-2 text-xs text-zinc-500"
                            >
                                <span>Kode contoh:</span>
                                <button
                                    type="button"
                                    @click="fillSampleCode('OLM-2026-0001')"
                                    class="rounded-full bg-[#02AE40]/10 px-3 py-1 font-mono font-semibold text-[#02AE40] transition-all hover:bg-[#02AE40] hover:text-white"
                                >
                                    OLM-2026-0001
                                </button>
                                <button
                                    type="button"
                                    @click="fillSampleCode('OLM-2026-0002')"
                                    class="rounded-full bg-[#02AE40]/10 px-3 py-1 font-mono font-semibold text-[#02AE40] transition-all hover:bg-[#02AE40] hover:text-white"
                                >
                                    OLM-2026-0002
                                </button>
                            </div>
                        </div>

                        <div class="lg:col-span-7">
                            <form
                                @submit.prevent="verifyCertificate"
                                class="grid gap-4 sm:grid-cols-12"
                            >
                                <div class="relative sm:col-span-8">
                                    <Search
                                        class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-[#02AE40]"
                                    />
                                    <input
                                        v-model="certificateCode"
                                        type="text"
                                        placeholder="Masukkan kode, contoh: OLM-2026-0001"
                                        class="custom-input w-full rounded-2xl bg-zinc-50/70 py-4 pr-4 pl-11 text-sm font-medium text-zinc-900"
                                    />
                                </div>
                                <button
                                    type="submit"
                                    :disabled="certificateLoading"
                                    class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#02AE40] px-6 py-4 text-sm font-bold text-white shadow-md transition-all hover:bg-[#029436] disabled:opacity-60 sm:col-span-4"
                                >
                                    {{
                                        certificateLoading
                                            ? 'Memeriksa...'
                                            : 'Verifikasi'
                                    }}
                                    <ArrowRight class="size-4" />
                                </button>
                            </form>

                            <div
                                v-if="certificateError"
                                class="mt-5 flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800"
                            >
                                <XCircle class="size-5 shrink-0 text-rose-600" />
                                <span>{{ certificateError }}</span>
                            </div>

                            <div
                                v-if="certificateResult"
                                class="mt-5 rounded-2xl border-2 border-[#02AE40]/40 bg-[#FDFEE6] p-5"
                            >
                                <div
                                    class="flex flex-wrap items-center justify-between gap-2 border-b border-[#02AE40]/20 pb-3"
                                >
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-[#02AE40] px-3 py-1 text-xs font-bold text-white"
                                    >
                                        <CheckCircle2 class="size-3.5" />
                                        Sertifikat Terverifikasi Asli
                                    </span>
                                    <span
                                        class="font-mono text-xs font-bold text-zinc-600"
                                    >
                                        {{ certificateResult.certificate_code }}
                                    </span>
                                </div>

                                <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                                    <div>
                                        <div class="text-xs text-zinc-500">
                                            Nama Penerima
                                        </div>
                                        <div class="font-bold text-zinc-900">
                                            {{ certificateResult.recipient_name }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-zinc-500">
                                            Asal Sekolah
                                        </div>
                                        <div class="font-semibold text-zinc-900">
                                            {{ certificateResult.school_name }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-zinc-500">
                                            Event &amp; Bidang
                                        </div>
                                        <div class="font-medium text-zinc-800">
                                            {{ certificateResult.event_title }} —
                                            {{ certificateResult.subject_name }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-zinc-500">
                                            Predikat / Penghargaan
                                        </div>
                                        <div class="font-bold text-[#02AE40]">
                                            {{ certificateResult.achievement }}
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 text-xs text-zinc-500">
                                    Diterbitkan pada:
                                    {{ certificateResult.issued_at }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: ABOUT / DUA MODE PLATFORM -->
        <section class="bg-white px-6 py-16 lg:px-20 lg:py-24">
            <div
                class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-2 lg:gap-16"
            >
                <!-- Left Image with Decorative Blobs -->
                <div class="relative">
                    <!-- Top-left green rotated square -->
                    <div
                        class="absolute -top-5 -left-5 z-0 size-24 rotate-12 rounded-3xl bg-[#02AE40]"
                    />
                    <!-- Bottom-right lime blur circle -->
                    <div
                        class="absolute -right-6 -bottom-6 z-0 size-44 rounded-full bg-[#CCDC0A]/60 blur-2xl"
                    />
                    <div
                        class="relative z-10 overflow-hidden rounded-[48px] shadow-2xl"
                    >
                        <img
                            :src="aboutImage"
                            alt="Suasana belajar dan ujian terpadu"
                            class="aspect-[4/3] h-full w-full object-cover transition-transform duration-700 hover:scale-105"
                        />
                    </div>
                </div>

                <!-- Right Text Block -->
                <div class="space-y-6">
                    <span
                        class="font-fredoka inline-flex items-center gap-1.5 rounded-full bg-[#02AE40]/10 px-4 py-1.5 text-xs font-semibold text-[#02AE40]"
                    >
                        <BookOpen class="size-3.5" />
                        Tentang Platform
                    </span>
                    <h2
                        class="font-fjalla text-4xl leading-[0.98] tracking-tight text-zinc-900 uppercase lg:text-6xl"
                    >
                        Dua Fungsi Dalam
                        <span class="text-[#02AE40]">Satu Sistem</span>
                    </h2>
                    <p class="text-base leading-relaxed text-zinc-600">
                        <strong class="text-zinc-900">{{ hostSchoolName }}</strong>
                        mengintegrasikan kebutuhan ujian akademik internal
                        sekolah dengan penyelenggaraan olimpiade sains tingkat
                        lintas sekolah dalam satu arsitektur modern berbasis
                        Laravel &amp; Vue.
                    </p>
                    <p class="text-base leading-relaxed text-zinc-600">
                        Untuk <strong>Olimpiade Lintas Sekolah</strong>, peserta
                        dari SMA/SMK/MA mana pun dapat mendaftar mandiri,
                        mengikuti babak penyisihan hingga final, dan
                        memverifikasi e-sertifikat secara publik. Sedangkan
                        untuk <strong>Ujian Sekolah Internal</strong>, guru dan
                        pengawas mengelola bank soal LaTeX, token ruang ujian,
                        hingga rekap nilai per kelas.
                    </p>

                    <div class="grid gap-4 pt-2 sm:grid-cols-2">
                        <div
                            class="rounded-2xl border border-zinc-200 bg-zinc-50 p-4"
                        >
                            <div class="flex items-center gap-2 text-[#02AE40]">
                                <Trophy class="size-5" />
                                <span class="font-fjalla text-lg uppercase">
                                    Olimpiade Publik
                                </span>
                            </div>
                            <p class="mt-1.5 text-xs text-zinc-600">
                                Multi-babak, skor +4/-1/0, terbuka untuk siswa
                                dari berbagai sekolah.
                            </p>
                        </div>
                        <div
                            class="rounded-2xl border border-zinc-200 bg-[#FDFEE6] p-4"
                        >
                            <div class="flex items-center gap-2 text-[#02AE40]">
                                <GraduationCap class="size-5" />
                                <span class="font-fjalla text-lg uppercase">
                                    Ujian Sekolah
                                </span>
                            </div>
                            <p class="mt-1.5 text-xs text-zinc-600">
                                PTS, PAS, dan tryout berbasis kelas dengan
                                pengawasan token sesi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4: METRICS (Bordered Top & Bottom, Huge Green Fjalla Numbers) -->
        <section class="border-y border-zinc-200 bg-white px-6 py-12 lg:px-20">
            <div
                class="mx-auto grid max-w-7xl grid-cols-2 gap-8 lg:grid-cols-4"
            >
                <div class="text-center">
                    <div
                        class="font-fjalla text-5xl tracking-tight text-[#02AE40] lg:text-6xl"
                    >
                        {{ stats.participants }}+
                    </div>
                    <div
                        class="font-fredoka mt-2 text-sm font-medium text-zinc-600"
                    >
                        Siswa &amp; Peserta
                    </div>
                </div>
                <div class="text-center">
                    <div
                        class="font-fjalla text-5xl tracking-tight text-[#02AE40] lg:text-6xl"
                    >
                        {{ stats.schools }}
                    </div>
                    <div
                        class="font-fredoka mt-2 text-sm font-medium text-zinc-600"
                    >
                        Sekolah Terdaftar
                    </div>
                </div>
                <div class="text-center">
                    <div
                        class="font-fjalla text-5xl tracking-tight text-[#02AE40] lg:text-6xl"
                    >
                        {{ stats.events }}
                    </div>
                    <div
                        class="font-fredoka mt-2 text-sm font-medium text-zinc-600"
                    >
                        Event Olimpiade
                    </div>
                </div>
                <div class="text-center">
                    <div
                        class="font-fjalla text-5xl tracking-tight text-[#02AE40] lg:text-6xl"
                    >
                        {{ stats.fields }}
                    </div>
                    <div
                        class="font-fredoka mt-2 text-sm font-medium text-zinc-600"
                    >
                        Bidang Kompetisi
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 5: WHY CHOOSE / KEUNGGULAN + ALUR & DEMO SOAL -->
        <section id="alur" class="scroll-mt-20 bg-zinc-50 px-6 py-16 lg:px-20 lg:py-24">
            <div class="mx-auto max-w-7xl">
                <div class="mx-auto max-w-2xl text-center">
                    <span
                        class="font-fredoka inline-flex items-center gap-1.5 rounded-full bg-[#CCDC0A]/40 px-4 py-1 text-xs font-semibold text-zinc-900"
                    >
                        Keunggulan Sistem
                    </span>
                    <h2
                        class="font-fjalla mt-3 text-4xl tracking-tight text-zinc-900 uppercase lg:text-6xl"
                    >
                        Kenapa Memilih Platform Ini
                    </h2>
                    <p class="mt-3 text-sm text-zinc-600 sm:text-base">
                        Dibangun dengan arsitektur aman, fleksibel, dan siap
                        dikembangkan mengikuti kebutuhan sekolah maupun panitia
                        olimpiade.
                    </p>
                </div>

                <!-- Features list with white icon boxes and primary green icons -->
                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="feature in features"
                        :key="feature.title"
                        class="flex items-start gap-4 rounded-[28px] border border-zinc-200/70 bg-white/70 p-6 transition-all hover:border-[#02AE40]/40 hover:bg-white hover:shadow-md"
                    >
                        <div
                            class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-white text-[#02AE40] shadow-md ring-1 ring-zinc-100"
                        >
                            <component :is="feature.icon" class="size-6" />
                        </div>
                        <div>
                            <h3 class="font-fjalla text-xl text-zinc-900 uppercase">
                                {{ feature.title }}
                            </h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">
                                {{ feature.description }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 4-Step Timeline -->
                <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="step in steps"
                        :key="step.number"
                        class="rounded-[28px] border border-zinc-200 bg-white p-6 transition-all hover:border-[#02AE40]"
                    >
                        <div class="flex items-center justify-between">
                            <span
                                class="font-fjalla text-3xl text-[#CCDC0A]"
                            >
                                {{ step.number }}
                            </span>
                            <div
                                class="flex size-10 items-center justify-center rounded-xl bg-[#02AE40]/10 text-[#02AE40]"
                            >
                                <component :is="step.icon" class="size-5" />
                            </div>
                        </div>
                        <h3 class="font-fjalla mt-4 text-lg text-zinc-900 uppercase">
                            {{ step.title }}
                        </h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-zinc-600">
                            {{ step.description }}
                        </p>
                    </div>
                </div>

                <!-- Live KaTeX Demo Question Card -->
                <div
                    id="demo-soal"
                    v-if="sampleQuestion"
                    class="mt-14 scroll-mt-24 rounded-[32px] border border-zinc-200 bg-white p-7 shadow-xl shadow-zinc-200/50 lg:p-10"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-100 pb-5"
                    >
                        <div>
                            <span
                                class="font-fredoka inline-flex items-center gap-1.5 rounded-full bg-[#02AE40]/10 px-3 py-1 text-xs font-semibold text-[#02AE40]"
                            >
                                <Sigma class="size-3.5" />
                                Demo Soal CBT (LaTeX / KaTeX)
                            </span>
                            <h3
                                class="font-fjalla mt-2 text-2xl text-zinc-900 uppercase sm:text-3xl"
                            >
                                Pratinjau Bidang {{ sampleQuestion.subject.name }}
                            </h3>
                        </div>
                        <span
                            class="font-fredoka rounded-full bg-[#CCDC0A]/40 px-3.5 py-1 text-xs font-semibold text-zinc-900 capitalize"
                        >
                            Tingkat: {{ sampleQuestion.difficulty }}
                        </span>
                    </div>

                    <div class="mt-6 text-base font-medium text-zinc-900 sm:text-lg">
                        <MathText :content="sampleQuestion.body" />
                    </div>

                    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <button
                            v-for="option in sampleQuestion.options"
                            :key="option.id"
                            type="button"
                            @click="selectedDemoOption = option.label"
                            class="flex items-center gap-3 rounded-2xl border-2 p-4 text-left transition-all"
                            :class="
                                selectedDemoOption === option.label
                                    ? 'border-[#02AE40] bg-[#02AE40]/10'
                                    : 'border-zinc-200 bg-zinc-50 hover:border-[#02AE40]/50 hover:bg-white'
                            "
                        >
                            <span
                                class="font-fjalla flex size-9 shrink-0 items-center justify-center rounded-xl text-base transition-all"
                                :class="
                                    selectedDemoOption === option.label
                                        ? 'bg-[#02AE40] text-white'
                                        : 'bg-white text-zinc-800 ring-1 ring-zinc-200'
                                "
                            >
                                {{ option.label }}
                            </span>
                            <span class="text-sm text-zinc-900">
                                <MathText :content="option.body" inline />
                            </span>
                        </button>
                    </div>

                    <div
                        class="mt-5 flex flex-wrap items-center justify-between gap-2 text-xs text-zinc-500"
                    >
                        <span v-if="selectedDemoOption">
                            Pilihan sementara:
                            <strong class="text-[#02AE40]">
                                Opsi {{ selectedDemoOption }}
                            </strong>
                        </span>
                        <span v-else>
                            Klik salah satu opsi untuk mencoba antarmuka pemilihan
                            jawaban.
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <LockKeyhole class="size-3.5 text-[#02AE40]" />
                            Kunci jawaban disembunyikan pada mode demo
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 6: EVENT & PROGRAM CARDS (3-card grid, group-hover:scale-105) -->
        <section id="event" class="scroll-mt-20 bg-white px-6 py-16 lg:px-20 lg:py-24">
            <div class="mx-auto max-w-7xl">
                <div
                    class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
                >
                    <div>
                        <span
                            class="font-fredoka text-sm font-semibold text-[#02AE40]"
                        >
                            Program &amp; Agenda
                        </span>
                        <h2
                            class="font-fjalla mt-1 text-4xl tracking-tight text-zinc-900 uppercase lg:text-6xl"
                        >
                            Event Olimpiade &amp; Ujian
                        </h2>
                    </div>
                    <Link
                        :href="$page.props.auth.user ? dashboard() : register()"
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#02AE40]/10 px-5 py-2.5 text-sm font-bold text-[#02AE40] transition-all hover:bg-[#02AE40] hover:text-white"
                    >
                        Daftar Sekarang
                        <ArrowRight class="size-4" />
                    </Link>
                </div>

                <div class="mt-10 grid gap-8 md:grid-cols-3">
                    <article
                        v-for="card in programCards"
                        :key="card.id"
                        class="group overflow-hidden rounded-[32px] border border-zinc-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#02AE40] hover:shadow-xl"
                    >
                        <div class="relative aspect-[16/10] overflow-hidden">
                            <img
                                :src="card.image"
                                :alt="card.title"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />
                            <span
                                class="font-fredoka absolute top-4 left-4 rounded-full bg-[#02AE40] px-3.5 py-1 text-xs font-semibold text-white shadow-md"
                            >
                                {{ card.badge }}
                            </span>
                        </div>
                        <div class="p-6">
                            <div
                                class="flex items-center gap-1.5 text-xs font-semibold text-[#02AE40]"
                            >
                                <CalendarDays class="size-3.5" />
                                {{ card.meta }}
                            </div>
                            <h3
                                class="font-fjalla mt-2 text-2xl leading-tight text-zinc-900 uppercase"
                            >
                                {{ card.title }}
                            </h3>
                            <p
                                class="mt-2 line-clamp-3 text-sm leading-relaxed text-zinc-600"
                            >
                                {{ card.description }}
                            </p>
                            <div class="mt-4 flex flex-wrap gap-1.5">
                                <span
                                    v-for="tag in card.subjects.slice(0, 4)"
                                    :key="tag"
                                    class="rounded-full bg-[#FDFEE6] px-2.5 py-1 text-[11px] font-medium text-zinc-800 ring-1 ring-[#CCDC0A]/60"
                                >
                                    {{ tag }}
                                </span>
                            </div>
                            <div
                                class="mt-5 flex items-center justify-between border-t border-zinc-100 pt-4 text-xs"
                            >
                                <span class="font-medium text-zinc-500">
                                    {{ card.quota }}
                                </span>
                                <Link
                                    :href="
                                        $page.props.auth.user
                                            ? dashboard()
                                            : register()
                                    "
                                    class="inline-flex items-center gap-1 font-bold text-[#02AE40]"
                                >
                                    Ikuti
                                    <ArrowRight class="size-3.5" />
                                </Link>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- Rounds Timeline & Bidang Lomba -->
                <div
                    v-if="featuredEvent?.rounds?.length"
                    class="mt-12 rounded-[32px] border border-zinc-200 bg-zinc-50 p-7 lg:p-10"
                >
                    <div class="flex items-center gap-2.5">
                        <Clock class="size-5 text-[#02AE40]" />
                        <h3 class="font-fjalla text-2xl text-zinc-900 uppercase">
                            Tahapan {{ featuredEvent.title }}
                        </h3>
                    </div>
                    <div class="mt-6 grid gap-5 md:grid-cols-3">
                        <div
                            v-for="round in featuredEvent.rounds"
                            :key="round.id"
                            class="rounded-2xl border border-zinc-200 bg-white p-5"
                        >
                            <div
                                class="font-fjalla inline-flex size-9 items-center justify-center rounded-xl bg-[#02AE40] text-lg text-white"
                            >
                                {{ round.round_order }}
                            </div>
                            <h4 class="font-fjalla mt-3 text-xl text-zinc-900 uppercase">
                                {{ round.name }}
                            </h4>
                            <p class="font-fredoka mt-1 text-xs font-semibold text-[#02AE40]">
                                {{ formatDate(round.starts_at) }}
                            </p>
                            <p class="mt-2 text-xs leading-relaxed text-zinc-600">
                                {{ round.description }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Bidang Lomba -->
                <div id="bidang" class="mt-14 scroll-mt-24">
                    <div class="text-center">
                        <span class="font-fredoka text-sm font-semibold text-[#02AE40]">
                            Cabang Kompetisi
                        </span>
                        <h3 class="font-fjalla mt-1 text-3xl text-zinc-900 uppercase lg:text-5xl">
                            Bidang Lomba Olimpiade
                        </h3>
                    </div>
                    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                        <div
                            v-for="field in olympiadFields"
                            :key="field.id"
                            class="rounded-[24px] border border-zinc-200 bg-white p-5 transition-all hover:border-[#02AE40] hover:shadow-md"
                        >
                            <div
                                class="font-fjalla inline-flex size-11 items-center justify-center rounded-2xl bg-[#02AE40] text-base text-white"
                            >
                                {{ field.code }}
                            </div>
                            <h4 class="font-fjalla mt-3 text-lg text-zinc-900 uppercase">
                                {{ field.name }}
                            </h4>
                            <p class="mt-1 text-xs leading-relaxed text-zinc-600">
                                {{ field.description }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 7: PENGUMUMAN RESMI (bg-[#FDFEE6], 3-Card Row, Middle Card Highlighted) -->
        <section
            id="pengumuman"
            class="scroll-mt-20 bg-[#FDFEE6] px-6 py-16 lg:px-20 lg:py-24"
        >
            <div class="mx-auto max-w-7xl">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="font-fredoka text-sm font-semibold text-[#02AE40]">
                        Informasi Resmi
                    </span>
                    <h2
                        class="font-fjalla mt-1 text-4xl tracking-tight text-zinc-900 uppercase lg:text-6xl"
                    >
                        Pengumuman Terbaru
                    </h2>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    <article
                        v-for="(item, index) in announcements"
                        :key="item.id"
                        class="relative flex flex-col justify-between rounded-[32px] p-7 transition-all hover:-translate-y-1 hover:shadow-lg"
                        :class="
                            index === 1
                                ? 'border-2 border-[#02AE40]/50 bg-[#CCDC0A]/10 shadow-md'
                                : 'border border-zinc-200/80 bg-white shadow-sm'
                        "
                    >
                        <Quote
                            class="absolute top-6 right-6 size-10 text-[#02AE40] opacity-40"
                        />

                        <div>
                            <span
                                class="font-fredoka inline-flex rounded-full bg-[#02AE40]/10 px-3 py-1 text-[11px] font-semibold text-[#02AE40]"
                            >
                                {{ categoryLabel(item.category) }}
                                <template v-if="item.is_pinned">
                                    &bull; Penting
                                </template>
                            </span>
                            <h3
                                class="font-fjalla mt-4 pr-10 text-2xl leading-tight text-zinc-900 uppercase"
                            >
                                {{ item.title }}
                            </h3>
                            <p class="mt-3 text-sm leading-relaxed text-zinc-600">
                                {{ item.summary }}
                            </p>
                        </div>

                        <div
                            class="mt-6 flex items-center gap-3 border-t border-zinc-200/70 pt-4"
                        >
                            <img
                                :src="announcementAvatars[index % announcementAvatars.length]"
                                :alt="`Panitia ${index + 1}`"
                                class="size-10 rounded-full object-cover ring-2 ring-[#02AE40]/30"
                            />
                            <div class="text-xs">
                                <div class="font-bold text-zinc-900">
                                    Panitia Akademik
                                </div>
                                <div class="text-zinc-500">
                                    {{ formatDate(item.published_at) }}
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- SECTION 8: GALLERY (4-Column Grid, group-hover:scale-110) -->
        <section class="bg-white px-6 py-16 lg:px-20 lg:py-24">
            <div class="mx-auto max-w-7xl">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="font-fredoka text-sm font-semibold text-[#02AE40]">
                        Dokumentasi Kegiatan
                    </span>
                    <h2
                        class="font-fjalla mt-1 text-4xl tracking-tight text-zinc-900 uppercase lg:text-6xl"
                    >
                        Galeri Ujian &amp; Olimpiade
                    </h2>
                </div>

                <div class="mt-10 grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-6">
                    <div
                        v-for="photo in galleryItems"
                        :key="photo.url"
                        class="group relative aspect-square overflow-hidden rounded-[28px] border border-zinc-200 transition-all hover:border-[#02AE40]"
                    >
                        <img
                            :src="photo.url"
                            :alt="photo.caption"
                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
                        />
                        <div
                            class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 via-black/30 to-transparent p-4"
                        >
                            <p class="font-fredoka text-xs font-medium text-white sm:text-sm">
                                {{ photo.caption }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 9: FAQs (1/3 Green CTA Sidebar vs 2/3 Accordion) -->
        <section id="faq" class="scroll-mt-20 bg-zinc-50 px-6 py-16 lg:px-20 lg:py-24">
            <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-3 lg:gap-12">
                <!-- 1/3 Green CTA Sidebar -->
                <div
                    class="flex flex-col justify-between rounded-[32px] bg-[#02AE40] p-8 text-white shadow-xl"
                >
                    <div>
                        <span
                            class="font-fredoka inline-flex rounded-full bg-white/15 px-3.5 py-1 text-xs font-semibold text-[#CCDC0A]"
                        >
                            Pusat Bantuan
                        </span>
                        <h2
                            class="font-fjalla mt-4 text-4xl leading-none tracking-tight uppercase"
                        >
                            Pertanyaan Umum
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-white/90">
                            Masih bingung tentang alur pendaftaran peserta luar
                            sekolah atau teknis CBT? Tim panitia siap membantu.
                        </p>
                    </div>
                    <div class="mt-8">
                        <Link
                            :href="register()"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#CCDC0A] px-6 py-3.5 text-sm font-bold text-zinc-900 transition-all hover:bg-white"
                        >
                            Daftar Peserta Sekarang
                            <ArrowRight class="size-4" />
                        </Link>
                    </div>
                </div>

                <!-- 2/3 Accordion List -->
                <div class="space-y-3 lg:col-span-2">
                    <div
                        v-for="(faq, index) in faqs"
                        :key="faq.question"
                        class="overflow-hidden rounded-[24px] border bg-white transition-all"
                        :class="
                            openFaqIndex === index
                                ? 'border-[#02AE40] shadow-md'
                                : 'border-zinc-200 hover:border-[#02AE40]/40'
                        "
                    >
                        <button
                            type="button"
                            @click="
                                openFaqIndex =
                                    openFaqIndex === index ? null : index
                            "
                            class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left"
                        >
                            <span class="font-fjalla text-lg text-zinc-900 uppercase">
                                {{ faq.question }}
                            </span>
                            <ChevronDown
                                class="size-5 shrink-0 text-[#02AE40] transition-transform duration-200"
                                :class="
                                    openFaqIndex === index ? 'rotate-180' : ''
                                "
                            />
                        </button>
                        <div
                            v-if="openFaqIndex === index"
                            class="border-t border-zinc-100 px-6 py-4 text-sm leading-relaxed text-zinc-600"
                        >
                            {{ faq.answer }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 10: CONTACT, MAP & GREEN INQUIRY CARD -->
        <section class="bg-white px-6 py-16 lg:px-20 lg:py-24">
            <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-2 lg:gap-12">
                <!-- Left: Contact Info + Grayscale Google Maps -->
                <div class="flex flex-col justify-between gap-6">
                    <div>
                        <span class="font-fredoka text-sm font-semibold text-[#02AE40]">
                            Hubungi Panitia
                        </span>
                        <h2
                            class="font-fjalla mt-1 text-4xl tracking-tight text-zinc-900 uppercase lg:text-5xl"
                        >
                            Sekretariat Penyelenggara
                        </h2>

                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="flex items-start gap-3">
                                <div
                                    class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#02AE40]/10 text-[#02AE40]"
                                >
                                    <PhoneCall class="size-5" />
                                </div>
                                <div class="text-sm">
                                    <div class="font-bold text-zinc-900">Telepon / WA</div>
                                    <div class="text-zinc-600">0812-0000-0001</div>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div
                                    class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#02AE40]/10 text-[#02AE40]"
                                >
                                    <Mail class="size-5" />
                                </div>
                                <div class="text-sm">
                                    <div class="font-bold text-zinc-900">Email Resmi</div>
                                    <div class="text-zinc-600">panitia@ujian.test</div>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div
                                    class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#02AE40]/10 text-[#02AE40]"
                                >
                                    <MapPin class="size-5" />
                                </div>
                                <div class="text-sm">
                                    <div class="font-bold text-zinc-900">Alamat</div>
                                    <div class="text-zinc-600">
                                        {{
                                            hostSchool?.address ??
                                            'Jl. Pendidikan No. 45, Bandung'
                                        }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div
                                    class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#02AE40]/10 text-[#02AE40]"
                                >
                                    <Clock class="size-5" />
                                </div>
                                <div class="text-sm">
                                    <div class="font-bold text-zinc-900">Jam Layanan</div>
                                    <div class="text-zinc-600">Senin–Jumat, 07.30–15.30</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-[32px] border border-zinc-200 shadow-sm">
                        <iframe
                            title="Lokasi Sekretariat"
                            src="https://www.google.com/maps?q=Bandung,Indonesia&output=embed"
                            class="h-64 w-full border-0 grayscale transition-all duration-500 hover:grayscale-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        />
                    </div>
                </div>

                <!-- Right: Green Card with Decorative Translucent Leaf Icon -->
                <div
                    class="relative overflow-hidden rounded-[32px] bg-[#02AE40] p-8 text-white shadow-2xl lg:p-10"
                >
                    <Leaf
                        class="pointer-events-none absolute -top-10 -right-10 size-52 -rotate-45 text-white opacity-10"
                    />

                    <div class="relative z-10">
                        <h3 class="font-fjalla text-3xl uppercase lg:text-4xl">
                            Kirim Pertanyaan Cepat
                        </h3>
                        <p class="mt-2 text-sm text-white/90">
                            Untuk sekolah mitra, pembina, maupun calon peserta
                            yang membutuhkan informasi pendaftaran.
                        </p>

                        <div
                            v-if="contactSubmitted"
                            class="mt-6 flex items-center gap-3 rounded-2xl bg-white/15 p-4 text-sm text-white ring-1 ring-white/25"
                        >
                            <CheckCircle2 class="size-5 shrink-0 text-[#CCDC0A]" />
                            <span>
                                Pesan contoh berhasil dicatat (mode preview).
                                Form ini siap dihubungkan ke email/database
                                setelah revisi bersama dosen.
                            </span>
                        </div>

                        <form
                            @submit.prevent="submitInquiry"
                            class="mt-6 space-y-4"
                        >
                            <input
                                v-model="contactName"
                                type="text"
                                required
                                placeholder="Nama Lengkap / Asal Sekolah"
                                class="custom-input w-full rounded-2xl bg-white px-4 py-3.5 text-sm text-zinc-900 placeholder:text-zinc-400"
                            />
                            <input
                                v-model="contactEmail"
                                type="email"
                                required
                                placeholder="Alamat Email"
                                class="custom-input w-full rounded-2xl bg-white px-4 py-3.5 text-sm text-zinc-900 placeholder:text-zinc-400"
                            />
                            <textarea
                                v-model="contactMessage"
                                required
                                placeholder="Tulis pertanyaan seputar ujian sekolah atau pendaftaran olimpiade..."
                                class="custom-input h-32 w-full resize-none rounded-2xl bg-white px-4 py-3.5 text-sm text-zinc-900 placeholder:text-zinc-400"
                            />
                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#CCDC0A] px-6 py-4 text-sm font-bold text-zinc-900 shadow-md transition-all hover:bg-white"
                            >
                                Kirim Pesan
                                <ArrowRight class="size-4" />
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="border-t border-zinc-200 bg-zinc-950 px-6 py-12 text-white lg:px-20">
            <div class="mx-auto grid max-w-7xl gap-8 md:grid-cols-4">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex size-10 items-center justify-center rounded-2xl bg-[#02AE40] text-white"
                        >
                            <Trophy class="size-5" />
                        </div>
                        <div class="leading-none">
                            <div class="font-fjalla text-2xl uppercase">
                                Cendekia CBT
                            </div>
                            <div
                                class="font-fredoka mt-0.5 text-[10px] tracking-wider text-[#CCDC0A] uppercase"
                            >
                                {{ hostSchoolName }}
                            </div>
                        </div>
                    </div>
                    <p class="mt-4 max-w-md text-xs leading-relaxed text-zinc-400">
                        Sistem ujian sekolah terpadu dan platform olimpiade
                        sains lintas sekolah. Desain visual diadaptasi sesuai
                        referensi pilihan, sementara isi konten masih dapat
                        disesuaikan setelah diskusi bersama dosen pembimbing.
                    </p>
                </div>

                <div>
                    <h4 class="font-fjalla text-base text-[#CCDC0A] uppercase">
                        Navigasi
                    </h4>
                    <ul class="mt-3 space-y-2 text-xs text-zinc-400">
                        <li v-for="link in navLinks" :key="link.href">
                            <a
                                :href="link.href"
                                class="transition-all hover:text-[#CCDC0A]"
                            >
                                {{ link.label }}
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-fjalla text-base text-[#CCDC0A] uppercase">
                        Akses Cepat
                    </h4>
                    <ul class="mt-3 space-y-2 text-xs text-zinc-400">
                        <li>
                            <Link :href="login()" class="hover:text-[#CCDC0A]">
                                Masuk Akun
                            </Link>
                        </li>
                        <li>
                            <Link :href="register()" class="hover:text-[#CCDC0A]">
                                Daftar Peserta Olimpiade
                            </Link>
                        </li>
                        <li>
                            <a href="#sertifikat" class="hover:text-[#CCDC0A]">
                                Cek Keaslian Sertifikat
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div
                class="mx-auto mt-10 max-w-7xl border-t border-zinc-800 pt-6 text-center text-xs text-zinc-500"
            >
                &copy; 2026 {{ hostSchoolName }}. Platform Ujian Sekolah &amp;
                Olimpiade.
            </div>
        </footer>
    </div>
</template>
