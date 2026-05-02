<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Navbar from './Navbar.vue';

defineProps({
    orders: Array
});
</script>

<template>

    <Head title="Riwayat Pesanan - Yacolju Florist" />
    <Navbar />
    <main class="pt-32 pb-20 bg-[#FFF9FA] min-h-screen px-6">
        <div class="max-w-6xl mx-auto">
            <div class="mb-10">
                <h1 class="text-4xl font-serif text-pink-950">Riwayat Pesanan</h1>
                <p class="text-pink-900/40">Terima kasih sudah mempercayakan momen spesialmu pada kami.</p>
            </div>

            <div v-if="orders.length > 0" class="space-y-6">
                <div v-for="order in orders" :key="order.id"
                    class="bg-white rounded-[2.5rem] p-8 border border-pink-50 shadow-sm">
                    <div class="flex flex-wrap justify-between items-start gap-4 mb-6 border-b border-pink-50 pb-6">
                        <div>
                            <p class="text-xs font-bold text-pink-400 uppercase tracking-widest">Nomor Pesanan</p>
                            <h3 class="text-xl font-mono text-pink-950">#{{ order.id.substring(0, 8).toUpperCase() }}
                            </h3>
                        </div>
                        <div class="text-right">
                            <span :class="{
                                'bg-amber-100 text-amber-600': order.status === 'pending',
                                'bg-emerald-100 text-emerald-600': order.status === 'success'
                            }" class="px-6 py-2 rounded-full text-xs font-bold uppercase tracking-tighter">
                                {{ order.status }}
                            </span>
                            <p class="text-sm text-gray-400 mt-2">{{ new
                                Date(order.created_at).toLocaleDateString('id-ID') }}</p>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="space-y-4">
                            <h4 class="font-bold text-pink-950">Bunga yang Dipesan:</h4>
                            <div v-for="item in order.order_items" :key="item.id" class="flex gap-4 items-center">
                                <div class="w-16 h-16 bg-pink-50 rounded-xl overflow-hidden">
                                    <img :src="'/storage/' + item.product.image" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <p class="font-medium text-pink-950">{{ item.product.name }}</p>
                                    <p class="text-sm text-gray-400">{{ item.quantity }} x Rp {{
                                        item.price_at_buy.toLocaleString() }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-[#FFF9FA] p-6 rounded-3xl space-y-3">
                            <h4 class="font-bold text-pink-950">Info Pengiriman:</h4>
                            <p class="text-sm text-pink-900/70"><span class="font-bold">Penerima:</span> {{
                                order.recipient_name }} ({{ order.recipient_phone }})</p>
                            <p class="text-sm text-pink-900/70"><span class="font-bold">Alamat:</span> {{ order.address
                                }}</p>
                            <p class="text-sm text-pink-900/70 italic"><span
                                    class="font-bold font-normal">Ucapan:</span> "{{ order.greeting_card }}"</p>
                            <div class="pt-4 border-t border-pink-100 mt-4 flex justify-between items-center">
                                <span class="font-bold text-pink-950">Total Bayar</span>
                                <span class="text-2xl font-bold text-pink-600">Rp {{ order.total_price.toLocaleString()
                                    }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="bg-white rounded-[3rem] p-20 text-center border-2 border-dashed border-pink-100">
                <div class="text-6xl mb-6">📦</div>
                <h3 class="text-2xl font-serif text-pink-950">Belum ada pesanan</h3>
                <p class="text-gray-400 mt-2 mb-8">Sepertinya lo belum belanja apa-apa hari ini.</p>
                <Link href="/"
                    class="bg-pink-500 text-white px-10 py-4 rounded-2xl font-bold hover:bg-pink-600 transition">
                    Mulai Belanja
                </Link>
            </div>
        </div>
    </main>
</template>
