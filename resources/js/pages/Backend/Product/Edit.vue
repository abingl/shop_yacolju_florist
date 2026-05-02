<template>
    <MainLayout>
        <div class="mx-auto max-w-3xl px-4 py-10">
            <div class="mb-10">
                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">Edit Product</h1>
                <p class="mt-2 text-gray-500">Perbarui informasi produk bunga Anda.</p>
            </div>

            <form @submit.prevent="submit" class="grid grid-cols-1 gap-y-6">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Nama Produk</label>
                    <input type="text" v-model="form.name"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-500" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Kategori</label>
                    <select v-model="form.category_id"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-500">
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Harga (Rp)</label>
                    <input type="number" v-model="form.price"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-500" />
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Deskripsi</label>
                    <textarea v-model="form.description" rows="3"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-500"></textarea>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Stock</label>
                    <input type="number" v-model="form.stock"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-500" />
                </div>

                <div class="group">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Foto Produk (Kosongkan jika tidak
                        diganti)</label>

                    <div v-if="productbyid.image" class="mb-3">
                        <p class="text-xs text-gray-400 mb-1">Foto saat ini:</p>
                        <img :src="`/storage/${productbyid.image}`" class="h-32 w-32 rounded-lg object-cover border" />
                    </div>

                    <input type="file" @input="form.image = $event.target.files[0]"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-500" />
                    <p v-if="form.errors.image" class="mt-2 text-xs text-red-500">{{ form.errors.image }}</p>
                </div>

                <div class="pt-4">
                    <button type="submit" :disabled="form.processing"
                        class="w-full rounded-xl bg-pink-300  py-4 font-bold text-white shadow-lg hover:bg-pink-500 transition">
                        {{ form.processing ? 'Memproses...' : 'Update Product' }}
                    </button>
                    <a href="/product" class="mt-4 block text-center text-sm text-gray-400">Batal</a>
                </div>
            </form>
        </div>
    </MainLayout>
</template>

<script setup lang="ts">
import MainLayout from '@/components/Layout/MainLayout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps<{
    categories: any[];
    productbyid: any;
}>();

const form = useForm({
    _method: 'put', // Trik Laravel: Spoofing method PUT biar bisa upload file
    name: props.productbyid.name,
    category_id: props.productbyid.category_id,
    price: props.productbyid.price,
    description: props.productbyid.description,
    image: null,
    stock: props.productbyid.stock,
});

const submit = () => {
    // Pake POST, tapi Laravel bakal baca sebagai PUT karena ada _method di atas
    form.post(`/product/${props.productbyid.id}`);
};
</script>
