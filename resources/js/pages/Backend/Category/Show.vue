<template>
    <MainLayout>
        <div class="mx-auto max-w-3xl px-4 py-10">
            <div class="mb-10">
                <h1
                    class="text-3xl font-extrabold tracking-tight text-gray-900"
                >
                    Detail Category
                </h1>
                <p class="mt-2 text-gray-500">
                    Melihat informasi detail untuk kategori bunga yang dipilih.
                </p>
            </div>

            <div
                class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
            >
                <div class="border-b border-gray-50 bg-gray-50/50 px-6 py-4">
                    <h2
                        class="text-sm font-semibold tracking-wider text-gray-400 uppercase"
                    >
                        Informasi Utama
                    </h2>
                </div>
                <div class="p-8">
                    <div class="space-y-1">
                        <span
                            class="text-xs font-medium text-gray-400 uppercase"
                            >Nama Category Bunga</span
                        >
                        <p class="text-2xl font-bold text-cyan-700">
                            {{ categorybyid.name }}
                        </p>
                    </div>
                </div>
            </div>

            <div
                class="mt-8 flex items-center justify-between border-t border-gray-100 pt-6"
            >
                <a
                    href="/category"
                    class="flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-gray-700"
                >
                    <span>&larr;</span> Kembali ke Daftar
                </a>

                <a
                    :href="`/category/${categorybyid.id}/edit`"
                    class="rounded-xl bg-gray-900 px-6 py-2.5 text-sm font-bold text-white transition hover:bg-cyan-600"
                >
                    Edit Kategori
                </a>
            </div>
        </div>
    </MainLayout>
</template>

<script setup lang="ts">
import MainLayout from '@/components/Layout/MainLayout.vue';

const props = defineProps<{
    categorybyid: Category;
}>();

interface Category {
    id: string;
    name: string;
}
</script>
