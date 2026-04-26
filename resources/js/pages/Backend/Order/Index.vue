<template>
    <!-- utk heading -->
    <MainLayout>
        <h1 class="text-gray-8 00 my-10 text-3xl font-bold">Order List</h1>

        <!-- utk body/content -->
        <div class="mx-20">
            <table class="w-full border-collapse border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-2">Customer</th>
                        <th class="border p-2">Total Price</th>
                        <th class="border p-2">Status</th>
                        <th class="border p-2">Address</th>
                        <th class="border p-2">Delivery Date</th>
                        <th class="border p-2">greeting_card</th>
                        <th class="border p-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="order in orders" :key="order.id">
                        <td class="border p-3 text-sm">
                            <div class="font-bold text-gray-900">{{ order.user.name }}</div>
                            <div class="text-[10px] text-gray-400">{{ order.user.email }}</div>
                            <div class="mt-1 flex items-center gap-1">
                                <span class="text-[10px] bg-cyan-100 text-cyan-700 px-1.5 py-0.5 rounded font-mono">
                                    📞 {{ order.user.phone ?? 'No Phone' }}
                                </span>
                            </div>
                        </td>
                        <td class="border p-2 text-center">
                            Rp {{ order.total_price.toLocaleString('id-ID') }}
                        </td>
                        <td class="border p-2">
                            <span :class="statusClass(order.status)">
                                {{ order.status }}
                            </span>
                        </td>
                        <td class="border p-2">{{ order.address }}</td>
                        <td class="border p-2">{{ order.delivery_date }}</td>

                        <td class="p-4">
                            <div v-if="order.greeting_card" class="group relative flex items-center gap-2 cursor-help">
                                <span class="text-xl">💌</span>
                                <span class="text-xs text-gray-500 truncate w-24 block">
                                    {{ order.greeting_card }}
                                </span>

                                <div
                                    class="absolute bottom-full left-0 hidden group-hover:block bg-gray-800 text-white text-[10px] p-2 rounded shadow-lg w-40 z-10 mb-1">
                                    {{ order.greeting_card }}
                                </div>
                            </div>
                            <span v-else class="text-gray-300 text-xs italic">No card</span>
                        </td>

                        <td class="border p-2">
                            <div class="flex items-center justify-center gap-2">
                                <a :href="`/order/${order.id}/edit`"
                                    class="inline-flex items-center rounded border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-600 transition hover:bg-amber-100">
                                    Edit
                                </a>

                                <a :href="`/order/${order.id}`"
                                    class="inline-flex items-center rounded border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-xs font-medium text-blue-600 transition hover:bg-blue-100">
                                    Lihat
                                </a>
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
import { usePage } from '@inertiajs/vue3';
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

interface User {
    name: string
    email: string
    phone: string
}
const props = defineProps<{
    orders: Order[];
}>();

interface Order {
    id: string;
    user: User;
    total_price: number;
    status: string;
    address: string;
    delivery_date: string;
    greeting_card: string;
}

const statusClass = (status: string) => {
    const base = "px-2.5 py-0.5 rounded-full text-xs font-medium capitalize ";
    switch (status) {
        case 'pending': return base + "bg-yellow-100 text-yellow-800";
        case 'processing': return base + "bg-blue-100 text-blue-800";
        case 'completed': return base + "bg-green-100 text-green-800";
        case 'cancelled': return base + "bg-red-100 text-red-800";
        default: return base + "bg-gray-100 text-gray-800";
    }
};



</script>
