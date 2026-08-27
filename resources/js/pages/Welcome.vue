<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { login } from '@/routes';

const pondHeroImage = `data:image/svg+xml,${encodeURIComponent(`
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 1000">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#e8f6f4"/>
      <stop offset="0.45" stop-color="#8ac7c4"/>
      <stop offset="1" stop-color="#003366"/>
    </linearGradient>
    <linearGradient id="water" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#b8eeec" stop-opacity="0.85"/>
      <stop offset="1" stop-color="#003366" stop-opacity="0.95"/>
    </linearGradient>
  </defs>
  <rect width="1600" height="1000" fill="url(#bg)"/>
  <path d="M0 250 C280 190 470 310 760 245 C1050 180 1260 230 1600 170 L1600 1000 L0 1000 Z" fill="url(#water)"/>
  <g fill="none" stroke="#ffffff" stroke-opacity="0.22">
    <path d="M120 390 C300 350 420 440 610 395 C810 345 940 410 1130 365 C1320 320 1440 355 1560 335" stroke-width="5"/>
    <path d="M90 520 C270 480 410 555 590 520 C815 475 990 545 1190 500 C1370 460 1480 495 1600 480" stroke-width="4"/>
    <path d="M0 670 C245 620 430 710 675 660 C960 600 1130 695 1390 630 C1490 605 1550 610 1600 615" stroke-width="3"/>
  </g>
  <g opacity="0.32" stroke="#ffffff" stroke-width="2" fill="none">
    <rect x="980" y="180" width="360" height="190" rx="22"/>
    <path d="M1015 250 H1300 M1015 300 H1240 M1015 340 H1280"/>
    <circle cx="1290" cy="245" r="28"/>
  </g>
  <g fill="#062f4f" opacity="0.55">
    <path d="M705 570 C785 515 905 525 985 580 C910 640 780 635 705 570 Z"/>
    <circle cx="930" cy="568" r="9" fill="#d7f8f5"/>
    <path d="M710 570 L645 530 L665 585 Z"/>
    <path d="M830 525 C845 490 885 485 910 515" fill="none" stroke="#062f4f" stroke-width="22" stroke-linecap="round"/>
  </g>
  <g fill="#008080" opacity="0.45">
    <path d="M210 785 C255 720 315 700 365 760 C318 820 260 840 210 785 Z"/>
    <path d="M365 760 L425 730 L405 790 Z"/>
    <circle cx="260" cy="765" r="6" fill="#eaffff"/>
  </g>
</svg>
`)}`;
</script>

<template>
    <div>
        <header
            class="w-full top-0 sticky z-50 bg-background border-b border-outline-variant/50 shadow-sm transition-all duration-300"
            id="main-header">
            <nav class="flex justify-between items-center h-16 md:h-20 px-6 md:px-12 max-w-7xl mx-auto">
                <a href="#" class="flex items-center gap-2 md:gap-4 hover:opacity-80 transition-opacity">
                    <AppLogoIcon class="h-8 w-8 md:h-10 md:w-10" aria-label="Logo Montlee" />
                    <span class="font-display font-bold text-xl md:text-2xl text-primary tracking-tight">Montlee</span>
                </a>

                <div class="flex items-center">
                    <Link :href="login()"
                        class="bg-primary text-primary-foreground px-6 py-2 md:px-8 md:py-2.5 rounded-lg font-semibold text-sm md:text-base hover:bg-primary-container hover:text-primary-foreground hover:-translate-y-0.5 transition-all duration-200">
                        Masuk
                    </Link>
                </div>
            </nav>
        </header>

        <section class="relative min-h-[80vh] flex items-center overflow-hidden">
            <div class="absolute inset-0 z-0">
                <div
                    class="absolute inset-0 bg-gradient-to-r from-background/95 via-background/90 to-background/40 md:to-transparent z-10">
                </div>
                <img alt="Fasilitas Kolam Lele Montlee" class="w-full h-full object-cover object-center"
                    :src="pondHeroImage" />
            </div>

            <div class="relative z-20 max-w-7xl mx-auto px-6 md:px-12 w-full py-12 md:py-16">
                <div class="space-y-6 md:space-y-8 animate-on-load max-w-2xl"
                    style="animation: fadeInUp 0.8s ease-out forwards; animation-delay: 0.1s;">
                    <div
                        class="inline-flex items-center gap-2 bg-secondary-container/80 backdrop-blur-sm border border-secondary/20 text-on-secondary-container px-4 py-1.5 rounded-full text-xs font-semibold shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">verified</span>
                        Keunggulan Operasional End-to-End
                    </div>

                    <h1
                        class="font-display font-bold text-4xl md:text-5xl lg:text-[56px] text-primary leading-[1.15] tracking-tight drop-shadow-sm">
                        Kontrol Spektrum Penuh untuk Budidaya Lele Profesional
                    </h1>

                    <p class="text-base md:text-lg text-on-surface-variant font-medium leading-relaxed drop-shadow-sm">
                        Sistem operasi mutakhir untuk budidaya lele. Dari persiapan kolam hingga logistik panen, kelola
                        setiap gram pakan dan setiap tetes air dengan transparansi mutlak.
                    </p>

                    <div class="pt-2">
                        <button
                            class="bg-white/60 backdrop-blur-md border border-primary/20 text-primary px-8 py-3 rounded-lg font-semibold hover:bg-white/80 transition-all duration-300">
                            Eksplorasi Platform
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section id="fitur" class="py-16 md:py-24 bg-surface relative">
            <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
                <div class="text-center mb-12 md:mb-20 animate-on-load"
                    style="animation: fadeInUp 0.8s ease-out forwards; animation-delay: 0.2s;">
                    <h2 class="font-display font-bold text-3xl md:text-4xl text-primary mb-4">Ekosistem Operasional
                        Lengkap</h2>
                    <p class="text-base md:text-lg text-on-surface-variant max-w-2xl mx-auto">
                        Lebih dari sekadar sensor—Montlee menyediakan infrastruktur data yang diperlukan untuk
                        menskalakan bisnis akuakultur Anda secara menguntungkan.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                    <div
                        class="bg-white p-6 md:p-8 border border-outline-variant/40 rounded-xl hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] transition-all duration-300 hover:-translate-y-1">
                        <div
                            class="w-12 h-12 bg-secondary-container/50 text-secondary flex items-center justify-center rounded-lg mb-6">
                            <span class="material-symbols-outlined text-[24px]">restaurant</span>
                        </div>
                        <h3 class="font-bold text-lg text-primary mb-3">Catatan Pakan Tervalidasi</h3>
                        <p class="text-on-surface-variant leading-relaxed text-sm">Mencegah pemborosan dan kebocoran
                            pakan. Pencatatan staf mencakup bukti foto dan validasi GPS untuk memastikan setiap karung
                            digunakan dengan benar.</p>
                    </div>

                    <div
                        class="bg-white p-6 md:p-8 border border-outline-variant/40 rounded-xl hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] transition-all duration-300 hover:-translate-y-1">
                        <div
                            class="w-12 h-12 bg-secondary-container/50 text-secondary flex items-center justify-center rounded-lg mb-6">
                            <span class="material-symbols-outlined text-[24px]">person_pin_circle</span>
                        </div>
                        <h3 class="font-bold text-lg text-primary mb-3">Akuntabilitas Lapangan</h3>
                        <p class="text-on-surface-variant leading-relaxed text-sm">Lacak validasi lokasi staf selama
                            pemeriksaan rutin. Ketahui secara pasti siapa yang mengunjungi kolam mana dan kapan
                            waktunya.</p>
                    </div>

                    <div
                        class="bg-white p-6 md:p-8 border border-outline-variant/40 rounded-xl hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] transition-all duration-300 hover:-translate-y-1">
                        <div
                            class="w-12 h-12 bg-secondary-container/50 text-secondary flex items-center justify-center rounded-lg mb-6">
                            <span class="material-symbols-outlined text-[24px]">monitoring</span>
                        </div>
                        <h3 class="font-bold text-lg text-primary mb-3">Mortalitas & Prediksi Hasil</h3>
                        <p class="text-on-surface-variant leading-relaxed text-sm">Entri data mortalitas yang akurat
                            memungkinkan AI kami memprediksi hasil panen akhir dan menyesuaikan rasio pakan secara
                            real-time.</p>
                    </div>

                    <div
                        class="bg-white p-6 md:p-8 border border-outline-variant/40 rounded-xl hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] transition-all duration-300 hover:-translate-y-1">
                        <div
                            class="w-12 h-12 bg-secondary-container/50 text-secondary flex items-center justify-center rounded-lg mb-6">
                            <span class="material-symbols-outlined text-[24px]">water_drop</span>
                        </div>
                        <h3 class="font-bold text-lg text-primary mb-3">Pemantauan Multi-Parameter</h3>
                        <p class="text-on-surface-variant leading-relaxed text-sm">Pelacakan berkelanjutan untuk pH,
                            Suhu, Oksigen Terlarut (DO), dan Warna Air untuk visibilitas kesehatan kolam yang holistik.
                        </p>
                    </div>

                    <div
                        class="bg-white p-6 md:p-8 border border-outline-variant/40 rounded-xl hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] transition-all duration-300 hover:-translate-y-1">
                        <div
                            class="w-12 h-12 bg-secondary-container/50 text-secondary flex items-center justify-center rounded-lg mb-6">
                            <span class="material-symbols-outlined text-[24px]">inventory</span>
                        </div>
                        <h3 class="font-bold text-lg text-primary mb-3">Manajemen Siklus Budidaya</h3>
                        <p class="text-on-surface-variant leading-relaxed text-sm">Kelola seluruh siklus hidup batch.
                            Lacak benih dari kedatangan melalui fase pertumbuhan hingga pengemasan akhir dan penjualan.
                        </p>
                    </div>

                    <div
                        class="bg-white p-6 md:p-8 border border-outline-variant/40 rounded-xl hover:shadow-[0_8px_30px_rgb(0,0,0,0.04)] transition-all duration-300 hover:-translate-y-1">
                        <div
                            class="w-12 h-12 bg-secondary-container/50 text-secondary flex items-center justify-center rounded-lg mb-6">
                            <span class="material-symbols-outlined text-[24px]">notifications_active</span>
                        </div>
                        <h3 class="font-bold text-lg text-primary mb-3">Peringatan Otomatis Cerdas</h3>
                        <p class="text-on-surface-variant leading-relaxed text-sm">Notifikasi push instan untuk
                            pemberian pakan yang terlewat, anomali kualitas air, dan tonggak kesiapan panen.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="dashboard" class="py-16 md:py-24 bg-surface-container-low relative">
            <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 lg:gap-16 items-center">
                    <div class="lg:col-span-2 space-y-6">
                        <h2 class="font-display font-bold text-3xl md:text-4xl text-primary leading-tight">
                            Profitabilitas Berbasis Data</h2>
                        <p class="text-base md:text-lg text-on-surface-variant leading-relaxed">
                            Berhenti menebak-nebak. Dasbor eksekutif kami menerjemahkan data mentah peternakan menjadi
                            KPI finansial yang penting bagi laba Anda.
                        </p>

                        <div class="grid grid-cols-2 gap-y-5 gap-x-4 pt-6">
                            <div class="flex items-center gap-2 font-medium text-on-surface-variant text-sm">
                                <span class="material-symbols-outlined text-secondary text-[20px]">trending_up</span>
                                Tingkat Kelangsungan Hidup (SR)
                            </div>
                            <div class="flex items-center gap-2 font-medium text-on-surface-variant text-sm">
                                <span class="material-symbols-outlined text-secondary text-[20px]">calculate</span>
                                Analisis FCR
                            </div>
                            <div class="flex items-center gap-2 font-medium text-on-surface-variant text-sm">
                                <span class="material-symbols-outlined text-secondary text-[20px]">payments</span>
                                Pelacakan Laba/Rugi
                            </div>
                            <div class="flex items-center gap-2 font-medium text-on-surface-variant text-sm">
                                <span class="material-symbols-outlined text-secondary text-[20px]">speed</span> Metrik
                                Produktivitas
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-3">
                        <div
                            class="bg-white rounded-2xl shadow-[0_20px_50px_rgb(0,0,0,0.07)] p-6 md:p-8 border border-outline-variant/20">
                            <div class="flex justify-between items-center mb-6 pb-4 border-b border-outline-variant/30">
                                <div class="flex items-center gap-3">
                                    <h3 class="font-bold text-sm text-primary uppercase tracking-wide">Analitik Tambak
                                    </h3>
                                    <span
                                        class="bg-secondary/10 text-secondary text-[10px] px-2 py-0.5 rounded font-bold uppercase tracking-wider">Live</span>
                                </div>
                                <div class="flex gap-2 items-center">
                                    <button
                                        class="text-[11px] font-bold bg-primary text-white px-3 py-1.5 rounded-md">Batch
                                        B-24</button>
                                    <button
                                        class="p-1 rounded text-on-surface-variant hover:bg-surface-variant transition-colors">
                                        <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-3 md:gap-4 mb-4">
                                <div
                                    class="p-4 rounded-xl border border-outline-variant/40 hover:border-secondary/30 transition-colors">
                                    <p
                                        class="text-[10px] md:text-[11px] text-on-surface-variant uppercase font-bold tracking-wider mb-1">
                                        SR (Kelangsungan Hidup)</p>
                                    <p class="text-2xl font-bold text-primary">94.2%</p>
                                    <p class="text-[10px] text-on-surface-variant mt-1">↑ 2.1% vs rata-rata</p>
                                </div>
                                <div
                                    class="p-4 rounded-xl border border-outline-variant/40 hover:border-secondary/30 transition-colors">
                                    <p
                                        class="text-[10px] md:text-[11px] text-on-surface-variant uppercase font-bold tracking-wider mb-1">
                                        FCR (Rasio Pakan)</p>
                                    <p class="text-2xl font-bold text-primary">1.28</p>
                                    <p class="text-[10px] text-secondary mt-1">Rentang Optimal</p>
                                </div>
                                <div
                                    class="p-4 rounded-xl border border-outline-variant/40 hover:border-secondary/30 transition-colors">
                                    <p
                                        class="text-[10px] md:text-[11px] text-on-surface-variant uppercase font-bold tracking-wider mb-1">
                                        Hasil Panen (MT)</p>
                                    <p class="text-2xl font-bold text-primary">12.5</p>
                                    <p class="text-[10px] text-on-surface-variant mt-1">Estimasi Panen</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-3 md:gap-4 mb-8">
                                <div class="p-4 rounded-xl border border-outline-variant/40 bg-surface/50">
                                    <p class="text-[10px] text-on-surface-variant uppercase font-semibold mb-1">
                                        Pendapatan</p>
                                    <p class="text-sm font-bold text-primary">Rp 45.200k</p>
                                </div>
                                <div class="p-4 rounded-xl border border-outline-variant/40 bg-surface/50">
                                    <p class="text-[10px] text-on-surface-variant uppercase font-semibold mb-1">Total
                                        Biaya</p>
                                    <p class="text-sm font-bold text-error">Rp 31.400k</p>
                                </div>
                                <div class="p-4 rounded-xl border border-outline-variant/40 bg-surface/50">
                                    <p class="text-[10px] text-secondary uppercase font-bold mb-1">Laba</p>
                                    <p class="text-sm font-bold text-secondary">+Rp 13.800k</p>
                                </div>
                            </div>

                            <div class="h-28 w-full flex items-end justify-between gap-6 px-4">
                                <div
                                    class="w-full bg-secondary/20 rounded-t-sm h-[30%] hover:bg-secondary/40 transition-colors">
                                </div>
                                <div
                                    class="w-full bg-secondary/30 rounded-t-sm h-[45%] hover:bg-secondary/50 transition-colors">
                                </div>
                                <div
                                    class="w-full bg-secondary/50 rounded-t-sm h-[60%] hover:bg-secondary/70 transition-colors">
                                </div>
                                <div
                                    class="w-full bg-secondary/70 rounded-t-sm h-[80%] hover:bg-secondary/90 transition-colors">
                                </div>
                                <div
                                    class="w-full bg-secondary rounded-t-sm h-[100%] hover:opacity-80 transition-opacity">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="alur" class="py-16 md:py-24 bg-surface relative">
            <div class="max-w-7xl mx-auto px-6 md:px-12">
                <h2 class="font-display font-bold text-3xl md:text-4xl text-primary text-center mb-16 md:mb-24">Siklus
                    Efisiensi</h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 md:gap-8 relative">
                    <div class="hidden md:block absolute top-6 left-[12%] right-[12%] h-px bg-outline-variant z-0">
                    </div>

                    <div class="flex flex-col items-center text-center relative z-10 group">
                        <div
                            class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center mb-6 font-bold text-lg ring-8 ring-surface group-hover:scale-110 transition-transform duration-300">
                            1</div>
                        <h3 class="font-bold text-base text-primary mb-2">Persiapan Kolam</h3>
                        <p class="text-xs text-on-surface-variant px-4 leading-relaxed">Verifikasi sterilisasi dan
                            kualitas persiapan air awal.</p>
                    </div>

                    <div class="flex flex-col items-center text-center relative z-10 group">
                        <div
                            class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center mb-6 font-bold text-lg ring-8 ring-surface group-hover:scale-110 transition-transform duration-300">
                            2</div>
                        <h3 class="font-bold text-base text-primary mb-2">Penebaran Benih</h3>
                        <p class="text-xs text-on-surface-variant px-4 leading-relaxed">Catat spesies, jumlah benih, dan
                            metrik berat awal.</p>
                    </div>

                    <div class="flex flex-col items-center text-center relative z-10 group">
                        <div
                            class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center mb-6 font-bold text-lg ring-8 ring-surface group-hover:scale-110 transition-transform duration-300">
                            3</div>
                        <h3 class="font-bold text-base text-primary mb-2">Pemantauan Harian</h3>
                        <p class="text-xs text-on-surface-variant px-4 leading-relaxed">Lacak pemberian pakan,
                            pergantian air, dan log staf.</p>
                    </div>

                    <div class="flex flex-col items-center text-center relative z-10 group">
                        <div
                            class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center mb-6 font-bold text-lg ring-8 ring-surface group-hover:scale-110 transition-transform duration-300">
                            4</div>
                        <h3 class="font-bold text-base text-primary mb-2">Laporan Panen</h3>
                        <p class="text-xs text-on-surface-variant px-4 leading-relaxed">Rekonsiliasi otomatis total
                            hasil vs prediksi.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 md:py-24 bg-primary text-primary-foreground">
            <div class="max-w-7xl mx-auto px-6 md:px-12">
                <div class="text-center mb-12 md:mb-16">
                    <h2 class="font-display font-bold text-3xl md:text-4xl mb-4">Disesuaikan untuk Setiap Pemangku
                        Kepentingan</h2>
                    <p class="text-sm md:text-base text-white/80 max-w-2xl mx-auto">Platform terpadu yang menghubungkan
                        lapangan hingga ke ruang rapat.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                    <div
                        class="bg-white/5 p-8 rounded-2xl border border-white/10 hover:bg-white/10 transition-colors duration-300">
                        <span class="material-symbols-outlined text-secondary text-[36px] mb-6 block">leaderboard</span>
                        <h3 class="font-bold text-xl mb-3">Untuk Pemilik</h3>
                        <p class="text-white/70 text-sm leading-relaxed">Dapatkan transparansi 100% ke dalam operasi
                            tambak. Lacak profitabilitas secara real-time dan pastikan investasi Anda dilindungi oleh
                            pertumbuhan berbasis data.</p>
                    </div>

                    <div
                        class="bg-white/5 p-8 rounded-2xl border border-white/10 hover:bg-white/10 transition-colors duration-300">
                        <span class="material-symbols-outlined text-secondary text-[36px] mb-6 block">groups</span>
                        <h3 class="font-bold text-xl mb-3">Untuk Pengawas</h3>
                        <p class="text-white/70 text-sm leading-relaxed">Kelola beberapa lokasi kolam dan tim staf
                            dengan mudah. Gunakan laporan terverifikasi GPS untuk memastikan SOP diikuti dengan sempurna
                            setiap hari.</p>
                    </div>

                    <div
                        class="bg-white/5 p-8 rounded-2xl border border-white/10 hover:bg-white/10 transition-colors duration-300">
                        <span class="material-symbols-outlined text-secondary text-[36px] mb-6 block">smartphone</span>
                        <h3 class="font-bold text-xl mb-3">Untuk Pekerja Lapangan</h3>
                        <p class="text-white/70 text-sm leading-relaxed">Alat seluler yang disederhanakan untuk
                            pencatatan cepat. Tidak ada lagi dokumen kertas—cukup ambil foto, catat pakan, dan kembali
                            mengelola kolam.</p>
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-surface-container-low w-full pt-16 pb-8 border-t border-outline-variant/30">
            <div
                class="flex flex-col md:flex-row justify-between items-start gap-12 px-6 md:px-12 max-w-7xl mx-auto mb-12">
                <div class="flex flex-col gap-4 max-w-xs">
                    <div class="flex items-center gap-2">
                        <AppLogoIcon class="h-6 w-6" aria-label="Logo Montlee" />
                        <span class="font-display font-bold text-lg text-primary">Montlee</span>
                    </div>
                    <p class="text-xs text-on-surface-variant leading-relaxed mt-2">
                        Memberdayakan akuakultur dengan data presisi, akuntabilitas staf, dan otomasi finansial yang
                        cerdas.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-8 w-full md:w-auto text-sm">
                    <div class="flex flex-col gap-3">
                        <h4 class="font-bold text-primary mb-2">Platform</h4>
                        <a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Manajemen
                            Kolam</a>
                        <a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Log Staf</a>
                        <a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Analitik</a>
                    </div>
                    <div class="flex flex-col gap-3">
                        <h4 class="font-bold text-primary mb-2">Perusahaan</h4>
                        <a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Hubungi
                            Kami</a>
                        <a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Kisah
                            Kami</a>
                        <a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Dukungan</a>
                    </div>
                    <div class="flex flex-col gap-3 col-span-2 md:col-span-1">
                        <h4 class="font-bold text-primary mb-2">Legal</h4>
                        <a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Kebijakan
                            Privasi</a>
                        <a class="text-on-surface-variant hover:text-secondary transition-colors" href="#">Syarat &
                            Ketentuan</a>
                    </div>
                </div>
            </div>

            <div
                class="max-w-7xl mx-auto px-6 md:px-12 pt-8 border-t border-outline-variant/40 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-[11px] md:text-xs text-on-surface-variant text-center md:text-left">
                    © 2024 Montlee Technology. Hak cipta dilindungi undang-undang. Presisi untuk Masa Depan
                    Berkelanjutan.
                </p>
                <div class="flex gap-4 text-on-surface-variant">
                    <a class="hover:text-primary transition-colors" href="#" aria-label="Globe">
                        <span class="material-symbols-outlined text-[18px]">public</span>
                    </a>
                    <a class="hover:text-primary transition-colors" href="#" aria-label="Web">
                        <span class="material-symbols-outlined text-[18px]">language</span>
                    </a>
                </div>
            </div>
        </footer>
    </div>
</template>
