<template>
    <MainLayout>
        <div class="mx-auto max-w-4xl px-4 py-10">
            <Link href="/order" class="text-sm text-cyan-600 hover:underline flex items-center gap-1 mb-4">
                ← Kembali ke Daftar Order
            </Link>

            <h1 class="text-gray-800 mb-8 text-3xl font-bold">Edit Status Order</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="md:col-span-1">
                    <div class="rounded-lg border bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-bold mb-4 border-b pb-2">Update Status</h2>

                        <form @submit.prevent="submit">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Status</label>
                                <select v-model="form.status"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                                    <option value="pending">Pending (Menunggu)</option>
                                    <option value="processing">Processing (Dirangkai)</option>
                                    <option value="shipped">Shipped (Dikirim)</option>
                                    <option value="completed">Completed (Selesai)</option>
                                    <option value="cancelled">Cancelled (Batal)</option>
                                </select>
                                <div v-if="form.errors.status" class="text-red-500 text-xs mt-1">{{ form.errors.status
                                }}</div>
                            </div>

                            <button type="submit" :disabled="form.processing"
                                class="w-full inline-flex justify-center items-center rounded-md border border-transparent bg-cyan-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-cyan-700 focus:outline-none disabled:opacity-50 transition">
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <div class="rounded-lg border bg-white shadow-sm overflow-hidden">
                        <div class="p-6 bg-gray-50 border-b">
                            <h2 class="font-bold text-gray-800">Ringkasan Pesanan</h2>
                            <p class="text-xs text-gray-500 mt-1 uppercase tracking-widest">ID: {{ order.id }}</p>
                        </div>

                        <div class="p-6 space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-gray-400 uppercase font-bold">Customer</p>
                                    <p class="text-sm font-medium">{{ order.user.name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 uppercase font-bold">Total Pembayaran</p>
                                    <p class="text-sm font-bold text-cyan-600">Rp {{
                                        order.total_price.toLocaleString('id-ID') }}</p>
                                </div>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold">Alamat Pengiriman</p>
                                <p class="text-sm text-gray-700">{{ order.address }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold">Isi Kartu Ucapan</p>
                                <div v-if="order.greeting_card"
                                    class="mt-1 p-3 bg-pink-50 border border-pink-100 rounded italic text-sm text-pink-700">
                                    "{{ order.greeting_card }}"
                                </div>
                                <p v-else class="text-sm text-gray-400 italic">Tidak ada kartu ucapan.</p>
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
import { useForm, Link } from '@inertiajs/vue3';

// Definisikan tipe data props yang diterima dari Controller
interface User {
    name: string;
}

interface Order {
    id: string;
    user: User;
    total_price: number;
    status: string;
    address: string;
    greeting_card: string | null;
}

const props = defineProps<{
    order: Order;
}>();

// Inisialisasi Form Inertia
const form = useForm({
    status: props.order.status,
});

// Fungsi Submit
const submit = () => {
    // Kita arahkan ke OrderController@update
    form.put(`/order/${props.order.id}`, {
        onSuccess: () => {
            // Notifikasi sukses biasanya sudah dihandle oleh flash message di MainLayout
        },
    });
};
</script>
