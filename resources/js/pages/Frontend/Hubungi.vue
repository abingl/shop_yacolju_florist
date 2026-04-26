<script setup>
import { Head } from '@inertiajs/vue3';
import Navbar from './Navbar.vue';
</script>

<template>
    <Head title="Hubungi Kami - Yacolju Florist" />
    <Navbar />
    <main class="pt-32 pb-20 bg-[#FFF9FA] min-h-screen">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-16">
                <h1 class="text-4xl font-serif text-pink-950">Hubungi Kami</h1>
                <p class="text-pink-900/50 mt-2">Kirimkan pesan atau kunjungi galeri bunga kami.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-10">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-pink-50">
                    <form class="space-y-4">
                        <input type="text" placeholder="Nama Anda" class="w-full border-pink-100 rounded-2xl p-4 focus:ring-pink-500">
                        <input type="email" placeholder="Email Anda" class="w-full border-pink-100 rounded-2xl p-4 focus:ring-pink-500">
                        <textarea placeholder="Pesan Anda" rows="4" class="w-full border-pink-100 rounded-2xl p-4 focus:ring-pink-500"></textarea>
                        <button class="w-full bg-pink-600 text-white py-4 rounded-2xl font-bold">Kirim Pesan</button>
                    </form>
                </div>
                <div class="space-y-6">
                    <div class="bg-pink-600 text-white p-8 rounded-[2.5rem] shadow-xl">
                        <h3 class="text-xl font-bold mb-4">Info Toko</h3>
                        <p class="opacity-90">📍 Jl. Bunga Melati No. 17, Padang</p>
                        <p class="opacity-90">📞 WhatsApp: 0812-3456-7890</p>
                        <p class="opacity-90">✉️ hello@yacolju.com</p>
                    </div>
                    <div class="h-64 bg-gray-200 rounded-[2.5rem] overflow-hidden">
                        <iframe src="https://www.google.com/maps/embed?..." width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>
