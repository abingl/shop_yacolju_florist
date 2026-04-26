<template>
    <MainLayout>
        <div class="mx-auto max-w-5xl px-4 py-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                <div>
                    <Link href="/order" class="text-sm text-cyan-600 hover:underline flex items-center gap-1 mb-2">
                        ← Kembali ke Daftar
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-800">Detail Pesanan</h1>
                    <p class="text-sm text-gray-500 font-mono">ID: {{ order.id }}</p>
                </div>

                <div class="flex gap-2">
                    <Link :href="`/order/${order.id}/edit`"
                        class="bg-amber-500 text-white px-5 py-2 rounded-lg font-medium hover:bg-amber-600 transition">
                        Edit Status
                    </Link>
                    <button @click="window.print()"
                        class="bg-gray-800 text-white px-5 py-2 rounded-lg font-medium hover:bg-gray-900 transition">
                        Cetak Invoice
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">

                    <div class="bg-white rounded-xl border shadow-sm overflow-hidden">
                        <div class="bg-gray-50 px-6 py-4 border-b">
                            <h2 class="font-bold text-gray-700">Daftar Bunga</h2>
                        </div>
                        <table class="w-full text-left text-sm">
                            <thead class="bg-white border-b">
                                <tr>
                                    <th class="px-6 py-4 font-bold text-gray-900">Produk</th>
                                    <th class="px-6 py-4 text-center font-bold text-gray-900">Jumlah</th>
                                    <th class="px-6 py-4 text-right font-bold text-gray-900">Harga Satuan</th>
                                    <th class="px-6 py-4 text-right font-bold text-gray-900">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr v-for="item in order.items" :key="item.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">{{ item.product.name }}</div>
                                        <div class="text-xs text-gray-500">UUID: {{ item.product.id.substring(0, 8)
                                        }}...
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center font-semibold">{{ item.quantity }}x</td>
                                    <td class="px-6 py-4 text-right">Rp {{ item.price_at_buy.toLocaleString('id-ID') }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-cyan-700">
                                        Rp {{ (item.quantity * item.price_at_buy).toLocaleString('id-ID') }}
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-gray-50">
                                <tr>
                                    <td colspan="3"
                                        class="px-6 py-4 text-right font-bold text-gray-900 text-lg uppercase">Total
                                        Bayar</td>
                                    <td class="px-6 py-4 text-right font-extrabold text-2xl text-cyan-600">
                                        Rp {{ order.total_price.toLocaleString('id-ID') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="bg-white rounded-xl border shadow-sm p-6">
                        <h2 class="font-bold text-gray-800 border-b pb-3 mb-4">Informasi Transaksi & Pengiriman</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div class="border-l-4 border-blue-500 bg-blue-50 p-4">
                                    <h3 class="text-blue-700 font-bold uppercase text-[10px] tracking-widest">Pembeli
                                        (Pemilik Akun)</h3>
                                    <p class="text-sm font-bold text-gray-900">{{ order.user.name }}</p>
                                    <p class="text-xs text-gray-600">{{ order.user.email }}</p>
                                </div>

                                <div class="border-l-4 border-green-500 bg-green-50 p-4">
                                    <h3 class="text-green-700 font-bold uppercase text-[10px] tracking-widest">Penerima
                                        (Tujuan)</h3>
                                    <p class="text-sm font-bold text-gray-900">{{ order.recipient_name }}</p>
                                    <p class="text-xs text-gray-600">{{ order.recipient_phone }}</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase">Alamat Lengkap Tujuan</p>
                                    <p class="mt-1 text-sm text-gray-700 leading-relaxed">{{ order.address }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase">Jadwal Pengiriman</p>
                                    <p class="mt-1 text-sm text-gray-900 font-semibold">{{ order.delivery_date }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <div class="bg-white rounded-xl border shadow-sm p-6">
                            <h2 class="font-bold text-gray-800 mb-4">Status Pesanan</h2>
                            <div :class="statusClass(order.status)"
                                class="text-center py-3 rounded-lg font-bold text-lg">
                                {{ order.status.toUpperCase() }}
                            </div>
                        </div>

                        <div class="bg-pink-50 rounded-xl border-2 border-dashed border-pink-200 p-6">
                            <h2 class="font-bold text-pink-700 mb-3 flex items-center gap-2">
                                <span>💌</span> Kartu Ucapan
                            </h2>
                            <div
                                class="bg-white p-4 rounded-lg shadow-inner italic text-gray-700 text-center border border-pink-100">
                                <span v-if="order.greeting_card">"{{ order.greeting_card }}"</span>
                                <span v-else class="text-gray-400 text-sm italic">Pembeli tidak meninggalkan
                                    pesan.</span>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border shadow-sm p-6">
                            <h2 class="font-bold text-gray-800 mb-4">Informasi Pemesan</h2>
                            <div class="space-y-3">
                                <p class="text-sm"><strong>Nama:</strong> {{ order.user.name }}</p>
                                <p class="text-sm"><strong>Email:</strong> {{ order.user.email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup lang="ts">
import MainLayout from '@/components/Layout/MainLayout.vue';
import { Link } from '@inertiajs/vue3';

interface Product {
    id: string;
    name: string;
}

interface OrderItem {
    id: string;
    product: Product;
    quantity: number;
    price_at_buy: number;
}

interface User {
    name: string;
    email: string;
}

interface Order {
    id: string;
    user: User;
    recipient_name: string;   // Tambahkan ini
    recipient_phone: string;  // Tambahkan ini
    items: OrderItem[];
    total_price: number;
    status: string;
    address: string;
    delivery_date: string;
    greeting_card: string | null;
}

const props = defineProps<{
    order: Order;
}>();

const statusClass = (status: string) => {
    switch (status) {
        case 'pending': return "bg-yellow-100 text-yellow-800 border border-yellow-200";
        case 'processing': return "bg-blue-100 text-blue-800 border border-blue-200";
        case 'completed': return "bg-green-100 text-green-800 border border-green-200";
        case 'cancelled': return "bg-red-100 text-red-800 border border-red-200";
        default: return "bg-gray-100 text-gray-800";
    }
};
</script>
