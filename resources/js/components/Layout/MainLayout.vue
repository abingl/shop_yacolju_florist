<template>
    <div class="flex min-h-screen">
        <div class="flex-shrink-0 bg-slate-800">
            <Sidebar class="sticky top-0 h-screen" />
        </div>

        <div class="flex flex-1 flex-col bg-gray-50 overflow-hidden">
            <Navbar />

            <main class="flex-1 p-6">
                <slot />
            </main>

            <Footer />
        </div>
    </div>
</template>
<script setup>
import Navbar from './Navbar.vue';
import Sidebar from './Sidebar.vue';
import Footer from './Footer.vue';
</script>

<style>
.main {
    display: flex;
}

.content {
    flex: 1;
    padding: 20px;
}
</style>
