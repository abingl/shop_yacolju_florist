<template>
    <MainLayout>
        <div class="mx-auto max-w-5xl px-4 py-10">
            <div class="mb-6">
                <a href="/product"
                    class="group inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-cyan-600">
                    <span class="transition-transform group-hover:-translate-x-1">&larr;</span>
                    Kembali ke Daftar Produk
                </a>
            </div>

            <div class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-xl shadow-gray-100/50">

                <div class="relative w-full bg-gray-50">
                    <div v-if="productbyid.image" class="w-full">
                        <img :src="`/storage/${productbyid.image}`"
                            class="w-full h-auto max-h-[600px] object-contain mx-auto" alt="Foto Produk Bunga" />
                    </div>
                    <div v-else class="flex h-[400px] items-center justify-center bg-gray-100">
                        <div class="text-center">
                            <span class="text-6-xl block">🌸</span>
                            <p class="mt-2 text-gray-400 italic">Foto produk belum tersedia</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 p-10">

                    <div class="md:col-span-2 space-y-6">
                        <div>
                            <span
                                class="inline-block rounded-full bg-pink-50 px-4 py-1 text-xs font-bold uppercase tracking-widest text-pink-500">
                                {{ productbyid.category?.name || 'Tanpa Kategori' }}
                            </span>
                            <h1 class="mt-3 text-4xl font-extrabold text-pink-600 leading-tight">
                                {{ productbyid.name }}
                            </h1>
                        </div>

                        <div class="border-t border-gray-50 pt-6">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-gray-400 mb-3">Deskripsi Produk
                            </h3>
                            <p class="text-lg leading-relaxed text-gray-600 whitespace-pre-line">
                                {{ productbyid.description || `Admin belum memberikan deskripsi lengkap untuk produk
                                cantik ini.` }}
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-gray-50 p-6 h-fit border border-gray-100">
                        <div class="mb-6">
                            <span class="text-xs font-medium uppercase text-gray-400">Harga Terbaik</span>
                            <p class="text-3xl font-black text-pink-600 mt-1">
                                Rp {{ productbyid.price.toLocaleString('id-ID') }}
                            </p>
                        </div>

                        <div class="space-y-3">
                            <a :href="`/product/${productbyid.id}/edit`"
                                class="flex w-full items-center justify-center rounded-xl bg-pink-300 py-4 font-bold text-white transition hover:bg-pink-500 shadow-lg shadow-gray-200">
                                Edit Detail Produk
                            </a>
                            <p class="text-center text-[10px] text-gray-400 uppercase tracking-widest">
                                Terakhir diupdate: {{ new Date(productbyid.updated_at).toLocaleDateString('id-ID') }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup lang="ts">
import MainLayout from '@/components/Layout/MainLayout.vue';

const props = defineProps<{
    productbyid: Product;
}>();

interface Product {
    id: string;
    name: string;
    price: number;
    description: string | null;
    image: string | null;
    updated_at: string;
    category?: {
        name: string;
    };
}
</script>
