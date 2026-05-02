<template>
    <MainLayout>
        <div class="mx-auto max-w-3xl px-4 py-10">
            <div class="mb-10">
                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">
                    Tambah Product
                </h1>
                <p class="mt-2 text-gray-500">
                    Lengkapi data di bawah untuk mempublikasikan produk bunga baru.
                </p>
            </div>

            <form @submit.prevent="submit" class="grid grid-cols-1 gap-y-6">
                <div class="group">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Nama Produk</label>
                    <input type="text" v-model="form.name" placeholder="Masukkan Nama Produk..."
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 transition-all outline-none focus:border-transparent focus:bg-white focus:ring-2 focus:ring-cyan-500" />
                    <p v-if="form.errors.name" class="mt-2 text-xs text-red-500">{{ form.errors.name }}</p>
                </div>

                <div class="group">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Kategori</label>
                    <select v-model="form.category_id"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 transition-all outline-none focus:border-transparent focus:bg-white focus:ring-2 focus:ring-cyan-500">
                        <option value="" disabled selected>Pilih Kategori Bunga</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                            {{ cat.name }}
                        </option>
                    </select>
                    <p v-if="form.errors.category_id" class="mt-2 text-xs text-red-500">{{ form.errors.category_id }}
                    </p>
                </div>

                <div class="group">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Harga (Rp)</label>
                    <input type="number" v-model="form.price" placeholder="Contoh: 50000"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 transition-all outline-none focus:border-transparent focus:bg-white focus:ring-2 focus:ring-cyan-500" />
                    <p v-if="form.errors.price" class="mt-2 text-xs text-red-500">{{ form.errors.price }}</p>
                </div>

                <div class="group">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Deskripsi</label>
                    <textarea v-model="form.description" rows="3" placeholder="Jelaskan detail bunga..."
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 transition-all outline-none focus:border-transparent focus:bg-white focus:ring-2 focus:ring-cyan-500"></textarea>
                    <p v-if="form.errors.description" class="mt-2 text-xs text-red-500">{{ form.errors.description }}
                    </p>
                </div>

                <div class="group">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Stock</label>
                    <input type="number" v-model="form.stock" placeholder="Contoh: 10"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 transition-all outline-none focus:border-transparent focus:bg-white focus:ring-2 focus:ring-cyan-500" />
                    <p v-if="form.errors.stock" class="mt-2 text-xs text-red-500">{{ form.errors.stock }}</p>
                </div>
                <div class="group">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Foto Produk</label>
                    <input type="file" @input="form.image = $event.target.files[0]"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-500" />
                    <progress v-if="form.progress" :value="form.progress.percentage" max="100">
                        {{ form.progress.percentage }}%
                    </progress>
                    <p v-if="form.errors.image" class="mt-2 text-xs text-red-500">{{ form.errors.image }}</p>
                </div>

                <div class="pt-4">
                    <button type="submit" :disabled="form.processing"
                        class="w-full rounded-xl bg-pink-300  py-4 font-bold text-white shadow-lg shadow-gray-200 transition-colors hover:bg-pink-500 active:scale-[0.98]">
                        {{ form.processing ? 'Memproses...' : 'Simpan Product' }}
                    </button>

                    <a href="/product" class="mt-4 block text-center text-sm text-gray-400 hover:text-gray-600">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </MainLayout>
</template>

<script setup lang="ts">
import MainLayout from '@/components/Layout/MainLayout.vue';
import { useForm } from '@inertiajs/vue3';

// GABUNGIN DISINI BRO
const props = defineProps<{
    categories: any[];
    productbyid?: any; // Pake tanda tanya (?) karena pas Create ini biasanya kosong
}>();

const form = useForm({
    name: '',
    category_id: '',
    price: '',
    description: '',
    image: null, // Jangan lupa field image-nya
    stock: '',
});

const submit = () => {
    form.post('/product', {
        onSuccess: () => form.reset(),
    });
};
</script>
