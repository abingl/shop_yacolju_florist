<script setup>
import { useForm, Link, Head } from '@inertiajs/vue3';
import Navbar from './Navbar.vue';

const props = defineProps({
    carts: Array // Ini data bunga dari Controller
});

const form = useForm({
    recipient_name: '',
    recipient_phone: '',
    address: '',
    delivery_date: '',
    greeting_card: '',
});

const submit = () => {
    // Gunakan URL string jika route() tidak terdeteksi
    form.post('/checkout', {
        onSuccess: () => alert('Pesanan berhasil dibuat!'),
    });
};
</script>

<template>

    <Head title="Keranjang Saya - Yacolju Florist" />
    <Navbar />

    <main class="pt-32 pb-20 bg-[#FFF9FA] min-h-screen px-6">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12">

            <div class="space-y-6">
                <h2 class="text-3xl font-serif text-pink-950">Isi Keranjang</h2>

                <div v-if="carts.length > 0" class="space-y-4">
                    <div v-for="item in carts" :key="item.id"
                        class="flex items-center gap-4 bg-white p-4 rounded-3xl shadow-sm border border-pink-50">
                        <img :src="'/storage/' + item.product.image" class="w-24 h-24 object-cover rounded-2xl">
                        <div class="flex-1">
                            <h4 class="font-bold text-pink-950">{{ item.product.name }}</h4>
                            <p class="text-pink-600 font-bold">Rp {{ item.product.price.toLocaleString() }}</p>
                            <p class="text-xs text-gray-400">Jumlah: {{ item.quantity }}</p>
                        </div>
                        <Link :href="'/cart/' + item.id" method="delete" as="button"
                            class="text-red-300 hover:text-red-500 px-4">
                            Hapus
                        </Link>
                    </div>
                </div>

                <div v-else class="bg-white p-12 rounded-[3rem] text-center border-2 border-dashed border-pink-100">
                    <p class="text-gray-400 italic">Keranjangmu masih kosong nih...</p>
                    <Link href="/" class="text-pink-600 font-bold mt-4 inline-block">Cari Bunga Sekarang</Link>
                </div>
            </div>

            <div class="space-y-6">
                <h2 class="text-3xl font-serif text-pink-950">Data Pengiriman</h2>
                <form @submit.prevent="submit"
                    class="bg-white p-8 rounded-[3rem] border border-pink-100 shadow-xl space-y-4">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-pink-400 uppercase ml-2">Nama Penerima</label>
                        <input v-model="form.recipient_name" type="text" placeholder="Masukkan nama lengkap"
                            class="w-full border-pink-100 rounded-2xl p-4 focus:ring-pink-500 shadow-sm" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-pink-400 uppercase ml-2">Nomor HP Penerima</label>
                        <input v-model="form.recipient_phone" type="text" placeholder="Contoh: 0812..."
                            class="w-full border-pink-100 rounded-2xl p-4 focus:ring-pink-500 shadow-sm" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-pink-400 uppercase ml-2">Alamat Pengiriman</label>
                        <textarea v-model="form.address" placeholder="Alamat lengkap tujuan"
                            class="w-full border-pink-100 rounded-2xl p-4 focus:ring-pink-500 shadow-sm" rows="3"
                            required></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-pink-400 uppercase ml-2">Kalimat Ucapan</label>
                        <textarea v-model="form.greeting_card"
                            placeholder="Kalimat ucapan untuk buket bunga, contoh : Selamat wisuda! Teruslah mekar seperti bunga yang indah."
                            class="w-full border-pink-100 rounded-2xl p-4 focus:ring-pink-500 shadow-sm" rows="3"
                            required></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-pink-400 uppercase ml-2">Tanggal Kirim</label>
                        <input v-model="form.delivery_date" type="date"
                            class="w-full border-pink-100 rounded-2xl p-4 focus:ring-pink-500 shadow-sm" required>
                    </div>

                    <div class="pt-4">
                        <button type="submit" :disabled="form.processing || carts.length === 0"
                            class="w-full bg-pink-500 text-white py-5 rounded-[2rem] font-bold text-lg shadow-lg shadow-pink-100 hover:bg-pink-600 transition disabled:bg-gray-200 disabled:shadow-none">
                            {{ form.processing ? 'Sedang Memproses...' : 'Buat Pesanan Sekarang' }}
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </main>
</template>
