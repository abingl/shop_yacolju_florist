<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const isOpen = ref(false);
</script>

<template class="bg-pink-300">
    <div class="sidebar" :class="{ open: isOpen }" @mouseenter="isOpen = true" @mouseleave="isOpen = false">
        <h3 v-if="isOpen">Menu</h3>

        <ul>
            <li>
                <Link href="/dashboard" class="menu-item">
                    <span></span>
                    <span v-if="isOpen">Dashboard</span>
                </Link>
            </li>
            <li>
                <Link href="/category">
                    <span></span>
                    <span v-if="isOpen">Category</span>
                </Link>
            </li>
            <li>
                <Link href="/product">
                    <span></span>
                    <span v-if="isOpen">Product</span>
                </Link>
            </li>
            <li>
                <Link href="/order">
                    <span></span>
                    <span v-if="isOpen">Order</span>
                </Link>
            </li>
        </ul>
    </div>
</template>

<style scoped>
.sidebar {
    width: 60px;
    height: 100vh;
    background-color: #ff85c2;
    color: white;
    transition: 0.3s;
    padding: 10px;
}

.sidebar.open {
    width: 200px;
}

ul {
    list-style: none;
    padding: 0;
}

li {
    margin: 20px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
</style>
