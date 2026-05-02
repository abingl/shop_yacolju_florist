<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import Navbar from './Navbar.vue';

const props = defineProps({
    products: Array,
    categories: Array,
    currentCategory: Number
});

// Fitur Tambah ke Keranjang
const buyNow = (productId) => {
    router.post('/cart', {
        product_id: productId
    }, {
        preserveScroll: true,
        onSuccess: () => {
            // Notifikasi sukses
            alert('Bunga pilihanmu sudah masuk keranjang!');
        }
    });
};
</script>

<template>

    <Head title="Yacolju Florist - Hadiah Terbaik untuk yang Tersayang" />
    <Navbar />

    <main class="bg-pink-50 min-h-screen">
        <section class="pt-40 pb-24 px-6">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-16">
                <div class="flex-1 space-y-8">
                    <span
                        class="inline-block px-4 py-1.5 bg-pink-100 text-pink-600 rounded-full text-xs font-bold tracking-widest uppercase">
                        Jl. Raya Nanggalo No.20, Kp. Olo, Kec. Nanggalo, Kota Padang, Sumatera Barat 25143</span>
                    <h1 class="text-5xl md:text-7xl font-serif text-pink-950 leading-[1.1]">
                        Buket Bunga Indah <br>
                        <span class="italic text-pink-500 text-3xl md:text-5xl block mt-2">
                            untuk Setiap Momen Spesial
                        </span>
                    </h1>
                    <div class="flex gap-4">
                        <a href="#koleksi"
                            class="bg-pink-600 text-white px-10 py-4 rounded-2xl font-bold shadow-xl shadow-pink-200 hover:bg-pink-700 transition">Mulai
                            Belanja</a>
                    </div>
                </div>
                <div class="flex-1 relative">
                    <img src="/storage/products/yacoljuflorist.jpg"
                        class="w-full h-[500px] object-cover rounded-[3rem] shadow-2xl rotate-2 hover:rotate-0 transition duration-700 border-8 border-white">
                </div>
            </div>
        </section>
        <br>
        <br>
        <br>
        <br>
        <br>

        <section id="koleksi" class="py-24 max-w-7xl mx-auto px-6">
            <div class="max-w-6xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Buket Bunga</h2>
                <br>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
                <div v-for="product in products" :key="product.id"
                    class="group bg-white rounded-[2.5rem] p-4 border border-pink-50 shadow-sm hover:shadow-xl transition-all">
                    <div class="relative h-80 w-full overflow-hidden rounded-[2rem] mb-6">
                        <img :src="'/storage/' + product.image"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-1000">
                    </div>
                    <div class="px-3 pb-4">
                        <h3 class="text-2xl font-serif text-pink-950 mb-2">{{ product.name }}</h3>
                        <div class="flex items-center justify-between pt-4 border-t border-pink-50">
                            <span class="text-xl font-bold text-pink-600">Rp {{ product.price.toLocaleString() }}</span>
                            <button @click="buyNow(product.id)"
                                class="bg-pink-500 text-white p-4 rounded-2xl hover:bg-pink-600 transition shadow-lg shadow-pink-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <section id="tentang" class="py-16 bg-pink-50">
            <div class="max-w-6xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Tentang Kami</h2>
                <p class="text-lg text-gray-600 leading-relaxed mb-10 max-w-3xl mx-auto">
                    Yacolju Florist adalah toko bunga yang menghadirkan rangkaian buket bunga yang indah dan elegan
                    untuk setiap momen spesial. Kami percaya bahwa setiap bunga memiliki makna, dan setiap rangkaian
                    membawa kebahagiaan. Dapatkan buket terbaik untuk orang tersayang hanya di Yacolju Florist!
                </p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div
                        class="overflow-hidden rounded-2xl shadow-lg aspect-square bg-gray-100 flex items-center justify-center">
                        <img src="/storage/products/logo.jpg" alt="Logo" class="w-full h-full object-cover">
                    </div>
                    <div class="overflow-hidden rounded-2xl shadow-lg aspect-square">
                        <img src="/storage/products/about 1.jpg" alt="Suasana Toko" class="w-full h-full object-cover">
                    </div>
                    <div class="overflow-hidden rounded-2xl shadow-lg aspect-square">
                        <img src="/storage/products/about 2.jpg" alt="Koleksi Bunga" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </section>
        <section id="hubungi" class="py-16 bg-pink-50">
            <div class="max-w-6xl mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Hubungi Kami</h2>
                    <p class="text-gray-600">Apakah kamu memiliki pertanyaan atau ingin memesan buket bunga? Jangan ragu
                        untuk menghubungi kami!</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <span class="text-pink-600 text-xl font-bold"></span>
                            <p class="text-gray-700">Jl. Raya Nanggalo No.20, Kp. Olo, Kec. Nanggalo, Kota Padang,
                                Sumatera Barat 25173</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-pink-600 text-xl font-bold"></span>
                            <p class="text-gray-700">@yacolju_florist</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-pink-600 text-xl font-bold"></span>
                            <p class="text-gray-700">+62 812-7089-6678</p>
                        </div>

                        <div class="w-full h-64 rounded-2xl overflow-hidden shadow-md mt-4 border-2 border-white">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!3m2!1sid!2sid!4v1739177338128!5m2!1sid!2sid!6m8!1m7!1sOSXJsgei1br7kxVu0yG_MA!2m2!1d-0.8973458710332417!2d100.3636036333624!3f149.95522!4f0!5f0.7820865974627469"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                            </iframe>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-3xl shadow-xl">
                        <form class="space-y-4">
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 hover:text-pink-500 transition cursor-pointer">Nama
                                    Anda</label>
                                <input type="text"
                                    class="mt-1 block w-full rounded-xl border-gray-200 shadow-sm focus:border-pink-500 focus:ring-pink-500"
                                    placeholder="Masukkan nama...">
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 hover:text-pink-500 transition cursor-pointer">Email
                                    Anda</label>
                                <input type="email"
                                    class="mt-1 block w-full rounded-xl border-gray-200 shadow-sm focus:border-pink-500 focus:ring-pink-500"
                                    placeholder="email@contoh.com">
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 hover:text-pink-500 transition cursor-pointer">Pesan
                                    Anda</label>
                                <textarea rows="4"
                                    class="mt-1 block w-full rounded-xl border-gray-200 shadow-sm focus:border-pink-500 focus:ring-pink-500"
                                    placeholder="Tulis pesan..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full bg-pink-500 hover:bg-pink-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 transform hover:scale-105">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <footer class="bg-pink-300 py-3 text-center text-white">
        <p>&copy; 2026 Shop Yacolju Florist</p>
    </footer>
</template>
