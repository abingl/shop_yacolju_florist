<script setup>
import { Head } from '@inertiajs/vue3';
import Navbar from './Navbar.vue';
</script>

<template>
    <Head title="Tentang Kami - Yacolju Florist" />
    <Navbar />
    <main class="pt-32 pb-20 bg-[#FFF9FA] min-h-screen">
        <div class="max-w-5xl mx-auto px-6">
            <h1 class="text-4xl font-serif text-pink-950 mb-10 text-center">Cerita Yacolju Florist</h1>
            <div class="grid md:grid-cols-2 gap-12 items-center bg-white p-8 rounded-[3rem] shadow-sm">
                <img src="/assets/about-img.jpg" class="rounded-[2rem] shadow-lg">
                <div class="space-y-6">
                    <p class="text-pink-900/70 leading-relaxed">
                        Yacolju Florist didirikan di Padang dengan misi sederhana: menghadirkan senyum melalui keindahan bunga segar.
                    </p>
                    <p class="text-pink-900/70 leading-relaxed">
                        Kami bekerja sama dengan petani lokal untuk memastikan setiap kelopak bunga yang sampai ke tangan Anda adalah yang terbaik.
                    </p>
                    <div class="pt-4 border-t border-pink-50">
                        <h4 class="font-bold text-pink-600">Visi Kami</h4>
                        <p class="text-sm text-gray-500 italic">Menjadi florist pilihan utama di Sumatera Barat yang mengedepankan kualitas dan ketulusan.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>
