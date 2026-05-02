<template>
    <MainLayout>
        <h1 class="text-gray-800 my-10 text-3xl font-bold">Product</h1>
        <a href="/product/create" class="mb-4 inline-block rounded bg-pink-300 px-4 py-2 text-white hover:bg-pink-500">
            Tambah Produk
        </a>

        <div class="mx-20">
            <table class="w-full border-collapse border text-left">
                <thead>
                    <tr class="bg-pink-100">
                        <th class="border p-2">Nama Produk Bunga</th>
                        <th class="border p-2">Kategori</th>
                        <th class="border p-2">Deskripsi</th>
                        <th class="border p-2">Harga</th>
                        <th class="border p-2">Stock</th>
                        <th class="border p-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="product in products" :key="product.id">
                        <td class="border p-2">{{ product.name }}</td>
                        <td class="border p-2">
                            {{ product.category?.name || 'Tanpa Kategori' }}
                        </td>
                        <td class="border p-2">{{ product.description }}</td>
                        <td class="border p-2 text-center">
                            Rp {{ product.price.toLocaleString('id-ID') }}
                        </td>
                        <td class="border p-2 text-center">
                            {{ product.stock }}
                        </td>

                        <td class="border p-2">
                            <div class="flex items-center justify-center gap-2">
                                <a :href="`/product/${product.id}/edit`"
                                    class="inline-flex items-center rounded border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-600 transition hover:bg-amber-100">
                                    Edit
                                </a>

                                <a :href="`/product/${product.id}`"
                                    class="inline-flex items-center rounded border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-xs font-medium text-blue-600 transition hover:bg-blue-100">
                                    Lihat
                                </a>

                                <button type="button" @click="hapus(product.id)"
                                    class="inline-flex items-center rounded border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-600 hover:text-white">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="products.length === 0">
                        <td colspan="4" class="border p-10 text-center text-gray-400">
                            Belum ada data produk.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </MainLayout>
</template>

<script setup lang="ts">
import MainLayout from '@/components/Layout/MainLayout.vue';
import { router, usePage } from '@inertiajs/vue3';
import { onMounted, watch } from 'vue';
import Swal from 'sweetalert2';

const page = usePage();

const tampilkanNotif = (pesan: any) => {
    if (pesan) {
        Swal.fire({
            title: 'Berhasil!',
            text: pesan as string,
            icon: 'success',
            timer: 2000,
            showConfirmButton: false,
            position: 'top-end',
            toast: true,
            timerProgressBar: true,
        });
    }
};

onMounted(() => {
    tampilkanNotif(page.props.flash?.success);
});

watch(() => page.props.flash?.success, (newVal) => {
    tampilkanNotif(newVal);
});

const props = defineProps<{
    products: Product[];
}>();

interface Product {
    id: string;
    name: string;
    description: string;
    price: number;
    stock: number;
    image: string;
    category: {
        id: string;
        name: string;
    };
}

//     $table -> string('name');
// $table -> text('description') -> nullable();
// $table -> integer('price');
// $table -> integer('stock');
// $table -> string('image') -> nullable(); // Untuk foto bunga

const hapus = (id: string) => {
    Swal.fire({
        title: 'Yakin ingin hapus?',
        text: "Data produk akan hilang permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ff85c2',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/product/${id}`);
        }
    });
};
</script>
