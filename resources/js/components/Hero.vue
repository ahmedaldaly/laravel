<template>
    <br>
    <br>
    <br>
    <br>
  <section class="hero-section relative min-h-[70vh] flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 overflow-hidden py-8">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
      <div class="absolute top-6 left-6 w-12 h-12 bg-blue-200 rounded-full opacity-20 floating"></div>
      <div class="absolute top-20 right-12 w-10 h-10 bg-purple-200 rounded-full opacity-20 floating" style="animation-delay: 1s;"></div>
      <div class="absolute bottom-12 left-1/4 w-8 h-8 bg-green-200 rounded-full opacity-20 floating" style="animation-delay: 2s;"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
      <div class="grid lg:grid-cols-2 gap-8 items-center">
        <!-- Content Section -->
        <div class="text-center lg:text-right space-y-4">
          <h1 class="text-3xl lg:text-5xl font-bold text-gray-800 leading-tight scroll-reveal">
            مرحباً، أنا
            <span class="text-blue-600 gradient-animation bg-clip-text text-transparent">{{ name || 'أحمد محمد' }}</span>
          </h1>

          <h2 class="text-xl lg:text-2xl text-gray-600 font-medium scroll-reveal-left typing-animation">
            {{ title || 'مطور ويب متخصص' }}
          </h2>

          <p class="text-base text-gray-600 leading-relaxed max-w-xl mx-auto lg:mx-0 scroll-reveal-right">
            {{ description || 'أقوم بتطوير تطبيقات ويب حديثة وسريعة باستخدام أحدث التقنيات' }}
          </p>

          <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start scroll-reveal">
            <button class="bg-blue-600 text-white px-6 py-3 rounded-full font-semibold hover-lift hover-glow transition-all duration-300 transform hover:scale-105 text-sm">
              <i class="fas fa-download ml-2"></i>
              تحميل السيرة الذاتية
            </button>
            <button class="border-2 border-blue-600 text-blue-600 px-6 py-3 rounded-full font-semibold hover:bg-blue-600 hover:text-white transition-all duration-300 hover-scale text-sm">
              <i class="fas fa-envelope ml-2"></i>
              تواصل معي
            </button>
          </div>

          <!-- Social Links -->
          <div class="flex justify-center lg:justify-start space-x-4 pt-4 scroll-reveal">
            <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors duration-300 hover-scale">
              <i class="fab fa-github text-xl"></i>
            </a>
            <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors duration-300 hover-scale">
              <i class="fab fa-linkedin text-xl"></i>
            </a>
            <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors duration-300 hover-scale">
              <i class="fab fa-twitter text-xl"></i>
            </a>
            <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors duration-300 hover-scale">
              <i class="fab fa-instagram text-xl"></i>
            </a>
          </div>
        </div>

        <!-- Image Section -->
        <div class="flex justify-center lg:justify-start scroll-reveal-right">
          <div class="relative">
            <!-- Main Image Container -->
            <div class="w-60 h-60 lg:w-72 lg:h-72 rounded-full bg-gradient-to-br from-blue-400 to-purple-600 p-2 hover-lift">
              <div class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden">
                <!-- SVG Avatar -->
                <svg class="w-48 h-48 text-gray-400" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="100" cy="70" r="35" fill="#3498db" opacity="0.8"/>
                  <circle cx="100" cy="140" r="50" fill="#2ecc71" opacity="0.8"/>
                  <circle cx="100" cy="100" r="80" fill="none" stroke="#e74c3c" stroke-width="2" opacity="0.6"/>
                </svg>
              </div>
            </div>

            <!-- Floating Elements -->
            <div class="absolute -top-2 -right-2 w-6 h-6 bg-yellow-400 rounded-full pulse"></div>
            <div class="absolute -bottom-2 -left-2 w-4 h-4 bg-red-400 rounded-full bounce"></div>
            <div class="absolute top-1/2 -left-6 w-3 h-3 bg-green-400 rounded-full floating"></div>
          </div>
        </div>
      </div>

      <!-- Scroll Indicator -->
      <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 scroll-reveal">
        <div class="flex flex-col items-center text-gray-600">
          <span class="text-xs mb-1">اكتشف المزيد</span>
          <div class="w-5 h-8 border-2 border-gray-400 rounded-full flex justify-center">
            <div class="w-1 h-2 bg-gray-400 rounded-full mt-1 bounce"></div>
          </div>
        </div>
      </div>
    </div>
  </section>
    <br>
    <br>
    <br>
    <br>
</template>

<script setup>
import { onMounted } from 'vue'

const props = defineProps({
  name: {
    type: String,
    default: 'أحمد محمد'
  },
  title: {
    type: String,
    default: 'مطور ويب متخصص'
  },
  description: {
    type: String,
    default: 'أقوم بتطوير تطبيقات ويب حديثة وسريعة باستخدام أحدث التقنيات'
  }
})

onMounted(() => {
  // Add typing animation to title
  const titleElement = document.querySelector('.typing-animation')
  if (titleElement) {
    titleElement.style.width = '0'
    setTimeout(() => {
      titleElement.style.width = '100%'
    }, 1000)
  }
})
</script>

<style scoped>
.hero-section {
  position: relative;
}

.gradient-animation {
  background: linear-gradient(-45deg, #3498db, #e74c3c, #f39c12, #2ecc71);
  background-size: 400% 400%;
  animation: gradientShift 15s ease infinite;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

@keyframes gradientShift {
  0% { background-position: 0% 50% }
  50% { background-position: 100% 50% }
  100% { background-position: 0% 50% }
}

.typing-animation {
  overflow: hidden;
  border-right: 3px solid #3498db;
  white-space: nowrap;
  animation: blink-caret 0.75s step-end infinite;
}

@keyframes blink-caret {
  from, to { border-color: transparent }
  50% { border-color: #3498db }
}

.floating {
  animation: float 6s ease-in-out infinite;
}

.pulse {
  animation: pulse 2s infinite;
}

.bounce {
  animation: bounce 2s infinite;
}

.hover-lift:hover {
  transform: translateY(-10px);
  transition: transform 0.3s ease;
}

.hover-scale:hover {
  transform: scale(1.1);
  transition: transform 0.3s ease;
}

.scroll-reveal {
  opacity: 0;
  transform: translateY(30px);
  animation: fadeInUp 1s ease forwards;
}

.scroll-reveal-left {
  opacity: 0;
  transform: translateX(-30px);
  animation: fadeInLeft 1s ease forwards 0.3s;
}

.scroll-reveal-right {
  opacity: 0;
  transform: translateX(30px);
  animation: fadeInRight 1s ease forwards 0.6s;
}

@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-20px); }
}

@keyframes pulse {
  0%, 100% { transform: scale(1); opacity: 1; }
  50% { transform: scale(1.1); opacity: 0.7; }
}

@keyframes bounce {
  0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
  40% { transform: translateY(-10px); }
  60% { transform: translateY(-5px); }
}

@keyframes fadeInUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes fadeInLeft {
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes fadeInRight {
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .hero-section {
    min-height: 60vh;
    padding: 1rem 0;
  }

  .typing-animation {
    white-space: normal;
    border-right: none;
  }
}
</style>
