<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Navbar from './Navbar.vue';

defineProps({
    product: Object
});
</script>

<template>

    <Head :title="product.name + ' - Yacolju Florist'" />
    <Navbar />

    <div class="pt-32 pb-20 max-w-5xl mx-auto px-4">
        <div class="bg-white rounded-3xl shadow-sm border p-8 grid md:grid-cols-2 gap-12">
            <img :src="'/storage/' + product.image" class="w-full rounded-2xl shadow-lg" />
            <div class="flex flex-col justify-center">
                <Link href="/" class="text-emerald-600 text-sm font-bold mb-4 flex items-center gap-1">
                    ← Kembali ke Katalog
                </Link>
                <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ product.name }}</h1>
                <p class="text-2xl font-bold text-pink-500 mb-6">Rp {{ product.price.toLocaleString() }}</p>
                <div class="prose prose-sm text-gray-600 mb-8">
                    {{ product.description }}
                </div>
                <button
                    class="w-full bg-emerald-600 text-white py-4 rounded-2xl font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-100">
                    Pesan via WhatsApp
                </button>
            </div>
        </div>
    </div>
</template>
