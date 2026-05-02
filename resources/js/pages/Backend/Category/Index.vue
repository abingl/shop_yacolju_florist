<template>
    <!-- utk heading -->
    <MainLayout>
        <h1 class="text-gray-8 00 my-10 text-3xl font-bold">Category</h1>
        <a href="/category/create" class="mb-4 inline-block rounded bg-pink-300 px-4 py-2 text-white hover:bg-pink-500">
            Tambah Category</a>
        <!-- utk body/content -->
        <div class="mx-20">
            <table class="w-full border-collapse border">
                <thead>
                    <tr class="bg-pink-100">
                        <th class="border p-2">Nama Kategori Bunga</th>
                        <th class="border p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="category in categories" :key="category.id">
                        <td class="border p-2">{{ category.name }}</td>

                        <td class="border p-2">
                            <div class="flex items-center justify-center gap-2">
                                <a :href="`/category/${category.id}/edit`"
                                    class="inline-flex items-center rounded border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-600 transition hover:bg-amber-100">
                                    Edit
                                </a>

                                <a :href="`/category/${category.id}`"
                                    class="inline-flex items-center rounded border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-xs font-medium text-blue-600 transition hover:bg-blue-100">
                                    Lihat
                                </a>

                                <button type="button" @click="hapus(category.id)"
                                    class="inline-flex items-center rounded border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-600 hover:text-white">
                                    Hapus
                                </button>
                            </div>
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

// 1. Buat fungsinya dulu supaya bisa dipanggil berulang kali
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

// 2. Jalankan saat halaman pertama kali dimuat (Create/Update redirect)
onMounted(() => {
    tampilkanNotif(page.props.flash?.success);
});

// 3. Pantau perubahan data secara real-time (Penting untuk Delete!)
watch(
    () => page.props.flash?.success,
    (newVal) => {
        tampilkanNotif(newVal);
    },
);

const props = defineProps<{
    categories: Category[];
}>();

interface Category {
    id: string;
    name: string;
}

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
            router.delete(`/category/${id}`);
        }
    });
};
</script>
