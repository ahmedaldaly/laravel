<template>
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <div class="footer-section">
          <h3>{{ name }}</h3>
          <p>{{ tagline }}</p>
          <div class="social-links">
            <a href="#" class="social-link">LinkedIn</a>
            <a href="#" class="social-link">GitHub</a>
            <a href="#" class="social-link">Twitter</a>
          </div>
        </div>
        
        <div class="footer-section">
          <h4>روابط سريعة</h4>
          <ul class="footer-links">
            <li><a href="#home">الرئيسية</a></li>
            <li><a href="#about">نبذة عني</a></li>
            <li><a href="#skills">المهارات</a></li>
            <li><a href="#projects">المشاريع</a></li>
            <li><a href="#contact">تواصل معي</a></li>
          </ul>
        </div>
        
        <div class="footer-section">
          <h4>خدماتي</h4>
          <ul class="footer-links">
            <li>تطوير مواقع الويب</li>
            <li>تطوير تطبيقات الويب</li>
            <li>تصميم واجهات المستخدم</li>
            <li>استشارات تقنية</li>
          </ul>
        </div>
        
        <div class="footer-section">
          <h4>تواصل معي</h4>
          <div class="contact-info">
            <p>{{ email }}</p>
            <p>{{ phone }}</p>
            <p>{{ location }}</p>
          </div>
        </div>
      </div>
      
      <div class="footer-bottom">
        <p>&copy; {{ currentYear }} {{ name }}. جميع الحقوق محفوظة.</p>
        <p>صُنع بـ ❤️ باستخدام Vue.js و Laravel</p>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  name: {
    type: String,
    default: 'أحمد محمد'
  },
  tagline: {
    type: String,
    default: 'مطور ويب متخصص في Vue.js و Laravel'
  },
  email: {
    type: String,
    default: 'ahmed@example.com'
  },
  phone: {
    type: String,
    default: '+20 123 456 7890'
  },
  location: {
    type: String,
    default: 'القاهرة، مصر'
  }
})

const currentYear = computed(() => new Date().getFullYear())
</script>

<style scoped>
.footer {
  background: #2c3e50;
  color: white;
  padding: 3rem 0 1rem;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 2rem;
}

.footer-content {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 2rem;
  margin-bottom: 2rem;
}

.footer-section h3 {
  color: #f39c12;
  margin-bottom: 1rem;
  font-size: 1.5rem;
}

.footer-section h4 {
  color: #3498db;
  margin-bottom: 1rem;
  font-size: 1.2rem;
}

.footer-section p {
  line-height: 1.6;
  opacity: 0.9;
  margin-bottom: 1rem;
}

.social-links {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
}

.social-link {
  padding: 0.5rem 1rem;
  background: rgba(255, 255, 255, 0.1);
  color: white;
  text-decoration: none;
  border-radius: 20px;
  transition: all 0.3s ease;
  font-size: 0.9rem;
}

.social-link:hover {
  background: #3498db;
  transform: translateY(-2px);
}

.footer-links {
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-links li {
  margin-bottom: 0.5rem;
}

.footer-links a {
  color: rgba(255, 255, 255, 0.8);
  text-decoration: none;
  transition: color 0.3s ease;
}

.footer-links a:hover {
  color: #3498db;
}

.contact-info p {
  margin-bottom: 0.5rem;
  font-size: 0.9rem;
}

.footer-bottom {
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  padding-top: 2rem;
  text-align: center;
}

.footer-bottom p {
  margin: 0.5rem 0;
  opacity: 0.7;
  font-size: 0.9rem;
}

@media screen and (max-width: 768px) {
  .footer-content {
    grid-template-columns: 1fr;
    text-align: center;
  }
  
  .social-links {
    justify-content: center;
  }
}
</style>