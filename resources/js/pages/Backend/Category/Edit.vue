<template>
    <MainLayout>
        <div class="mx-auto max-w-3xl px-4 py-10">
            <div class="mb-10">
                <h1
                    class="text-3xl font-extrabold tracking-tight text-gray-900"
                >
                    Edit Category
                </h1>
                <p class="mt-2 text-gray-500">
                    Lengkapi data di bawah untuk mempublikasikan Caategory baru.
                </p>
            </div>

            <form @submit.prevent="submit" class="grid grid-cols-1 gap-y-6">
                <div class="group">
                    <label
                        class="mb-2 block text-sm font-semibold text-gray-700"
                        >Nama Category</label
                    >
                    <input
                        type="text"
                        v-model="form.name"
                        placeholder="Masukkan Nama Category..."
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 transition-all outline-none focus:border-transparent focus:bg-white focus:ring-2 focus:ring-cyan-500"
                    />
                    <p
                        v-if="form.errors.name"
                        class="mt-2 text-xs text-red-500"
                    >
                        {{ form.errors.name }}
                    </p>
                </div>

                <div class="pt-4">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full rounded-xl bg-gray-900 py-4 font-bold text-white shadow-lg shadow-gray-200 transition-colors hover:bg-cyan-600 active:scale-[0.98]"
                    >
                        {{
                            form.processing ? 'Memproses...' : 'Simpan Category'
                        }}
                    </button>

                    <a
                        href="/category"
                        class="mt-4 block text-center text-sm text-gray-400 hover:text-gray-600"
                    >
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </MainLayout>
</template>

<script setup lang="ts">
import MainLayout from '@/components/Layout/MainLayout.vue';
import Category from '@/routes/Backend/Category';
import { useForm } from '@inertiajs/vue3';

const props = defineProps<{
    categorybyid: Category;
}>();

interface Category {
    id: string;
    name: string;
}

const form = useForm({
    id: props.categorybyid.id,
    name: props.categorybyid.name,
});

const submit = () => {
    form.transform((data) => ({
        ...data,
        _method: 'PUT',
    })).post(`/category/${form.id}`, {
        onSuccess: () => {
            // form.reset(); // Seringnya untuk edit tidak perlu reset jika redirect
        },
    });
};
</script>
