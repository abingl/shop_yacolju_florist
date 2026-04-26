<script setup>
import { Link, usePage } from '@inertiajs/vue3';
const { auth, categories } = usePage().props;
</script>

<template>
    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-pink-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <Link href="/" class="flex items-center gap-2">
                <span class="text-2xl font-serif font-bold text-pink-600">Yacolju Florist</span>
            </Link>

            <div class="hidden md:flex items-center space-x-8 text-gray-600 font-medium text-sm">
                <Link href="/" class="hover:text-pink-500 transition">Beranda</Link>
                <a href="#tentang" class="hover:text-pink-500 transition">Tentang Kami</a>

                <div class="relative group cursor-pointer py-2">
                    <span class="hover:text-pink-500 transition">Koleksi Bunga ▾</span>
                    <div
                        class="absolute hidden group-hover:block top-full -left-4 w-48 bg-white shadow-xl rounded-2xl border border-pink-50 p-2">
                        <Link v-for="cat in categories" :key="cat.id" :href="'/?category=' + cat.id"
                            class="block px-4 py-2 hover:bg-pink-50 rounded-xl transition">
                            {{ cat.name }}
                        </Link>
                    </div>
                </div>

                <Link v-if="auth.user" href="/cart" class="hover:text-pink-500 transition relative">
                    Keranjang
                </Link>
                <Link v-if="auth.user" href="/orders" class="hover:text-pink-500 transition">Riwayat</Link>
                <a href="#hubungi" class="hover:text-pink-500 transition">Hubungi Kami</a>
            </div>

            <div class="flex items-center gap-4">
                <template v-if="!auth.user">
                    <Link href="/login" class="text-pink-600 font-bold">Masuk</Link>
                    <Link href="/register"
                        class="bg-pink-500 text-white px-6 py-2 rounded-full font-bold hover:bg-pink-600 transition shadow-lg shadow-pink-100">
                        Daftar</Link>
                </template>
                <template v-else>
                    <Link v-if="auth.user.role === 'admin'" href="/dashboard"
                        class="text-xs bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full font-bold">ADMIN</Link>
                    <Link href="/logout" method="post" as="button" class="text-gray-400 text-xs hover:text-red-500">
                        Logout</Link>
                </template>
            </div>
        </div>
    </nav>
</template>
