<template>
    <div class="flex flex-col items-center justify-center min-h-screen bg-gray-100">
        <transition name="fade" appear>
            <h1 v-if="show" class="text-4xl font-bold text-blue-600 mb-4">
                مرحبًا بك في صفحة الأنيميشن ✨
            </h1>
        </transition>

        <transition name="slide" appear>
            <p v-if="show" class="text-gray-700 text-lg">
                هذه الصفحة تستخدم Vue Transitions بطريقة بسيطة وسلسة 😎
            </p>
        </transition>

        <button @click="toggle" class="mt-8 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            إظهار / إخفاء النص
        </button>
    </div>
</template>

<script setup>
import { ref } from 'vue'

const show = ref(true)

function toggle() {
    show.value = !show.value
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
    transition: opacity 1s;
}
.fade-enter-from, .fade-leave-to {
    opacity: 0;
}

.slide-enter-active, .slide-leave-active {
    transition: all 0.8s ease;
}
.slide-enter-from {
    transform: translateY(30px);
    opacity: 0;
}
.slide-leave-to {
    transform: translateY(-30px);
    opacity: 0;
}
</style>
