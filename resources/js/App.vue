<template>
  <div class="portfolio-app">
    <Header :name="portfolioData.name" />

    <Hero
      :name="portfolioData.name"
      :title="portfolioData.title"
      :description="portfolioData.description"
    />
    <div class="section-spacing">
      <About
        :name="portfolioData.name"
        :bio="portfolioData.bio"
        :experience="portfolioData.experience"
        :projects="portfolioData.projectsCount"
        :clients="portfolioData.clientsCount"
      />
    </div>
    <div class="section-spacing">
      <Skills />
    </div>
    <div class="section-spacing">
      <Projects />
    </div>
    <div class="section-spacing">
      <Contact
        :email="portfolioData.email"
        :phone="portfolioData.phone"
        :location="portfolioData.location"
      />
    </div>
    <Footer
      :name="portfolioData.name"
      :tagline="portfolioData.title"
      :email="portfolioData.email"
      :phone="portfolioData.phone"
      :location="portfolioData.location"
    />
  </div>
</template>

<script setup>
import { reactive, onMounted } from 'vue'
import Header from './components/Header.vue'
import Hero from './components/Hero.vue'
import About from './components/About.vue'
import Skills from './components/Skills.vue'
import Projects from './components/Projects.vue'
import Contact from './components/Contact.vue'
import Footer from './components/Footer.vue'

const portfolioData = reactive({
  name: 'أحمد محمد',
  title: 'مطور ويب متخصص في Vue.js و Laravel',
  description: 'أقوم بتطوير تطبيقات ويب حديثة وسريعة باستخدام أحدث التقنيات. أحب التحديات التقنية وأسعى دائماً لتقديم حلول مبتكرة تساعد الشركات على تحقيق أهدافها الرقمية.',
  bio: 'مطور ويب شغوف بالتكنولوجيا والابتكار مع خبرة واسعة في تطوير تطبيقات الويب الحديثة. أتخصص في Vue.js و Laravel وأحب العمل على مشاريع تحدي قدراتي التقنية. هدفي هو تقديم حلول تقنية مبتكرة وعملية تساعد العملاء على تحقيق رؤيتهم الرقمية.',
  experience: 3,
  projectsCount: 25,
  clientsCount: 15,
  email: 'ahmed.mohamed@example.com',
  phone: '+20 123 456 7890',
  location: 'القاهرة، مصر'
})

// Ensure data is loaded when component mounts
onMounted(() => {
  console.log('To Digital data loaded:', portfolioData)
})
</script>

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  line-height: 1.6;
  color: #333;
  direction: rtl;
}

.portfolio-app {
  overflow-x: hidden;
}

/* Section spacing */
.section-spacing {
  margin-top: -2rem;
  margin-bottom: -2rem;
}

@media screen and (max-width: 768px) {
  .section-spacing {
    margin-top: -1rem;
    margin-bottom: -1rem;
  }
}

/* Smooth scrolling */
html {
  scroll-behavior: smooth;
}

/* Custom scrollbar */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
  background: #3498db;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #2980b9;
}

/* Selection color */
::selection {
  background: #3498db;
  color: white;
}

/* Focus styles */
*:focus {
  outline: 2px solid #3498db;
  outline-offset: 2px;
}

/* Utility classes */
.text-center {
  text-align: center;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 2rem;
}

/* Animation classes */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes fadeInLeft {
  from {
    opacity: 0;
    transform: translateX(-30px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes fadeInRight {
  from {
    opacity: 0;
    transform: translateX(30px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.fade-in-up {
  animation: fadeInUp 0.6s ease-out;
}

.fade-in-left {
  animation: fadeInLeft 0.6s ease-out;
}

.fade-in-right {
  animation: fadeInRight 0.6s ease-out;
}

/* Responsive typography */
@media screen and (max-width: 768px) {
  body {
    font-size: 13px;
  }

  .container {
    padding: 0 0.75rem;
  }

  h1 {
    font-size: 1.75rem !important;
  }

  h2 {
    font-size: 1.25rem !important;
  }

  h3 {
    font-size: 1.1rem !important;
  }
}

@media screen and (max-width: 480px) {
  body {
    font-size: 12px;
  }

  .container {
    padding: 0 0.5rem;
  }

  h1 {
    font-size: 1.5rem !important;
  }

  h2 {
    font-size: 1.1rem !important;
  }

  h3 {
    font-size: 1rem !important;
  }
}
</style>
