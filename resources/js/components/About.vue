<template>
  <section id="about" class="about">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">نبذة عني</h2>
        <p class="section-subtitle">تعرف على خلفيتي وخبراتي</p>
      </div>
      
      <div class="about-content">
        <div class="about-text">
          <h3>مرحباً! أنا {{ name }}</h3>
          <p>{{ bio }}</p>
          
          <div class="stats">
            <div class="stat-item">
              <h4>{{ experience }}+</h4>
              <p>سنوات خبرة</p>
            </div>
            <div class="stat-item">
              <h4>{{ projects }}+</h4>
              <p>مشروع مكتمل</p>
            </div>
            <div class="stat-item">
              <h4>{{ clients }}+</h4>
              <p>عميل راضي</p>
            </div>
          </div>
          
          <div class="about-buttons">
            <a href="#" class="btn btn-primary">تحميل السيرة الذاتية</a>
            <a href="#contact" class="btn btn-outline">تواصل معي</a>
          </div>
        </div>
        
        <div class="about-image">
          <div class="image-container">
            <svg width="400" height="400" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
              <!-- Background circles -->
              <circle cx="200" cy="200" r="180" fill="#3498db" opacity="0.1"/>
              <circle cx="200" cy="200" r="150" fill="#2ecc71" opacity="0.1"/>
              <circle cx="200" cy="200" r="120" fill="#e74c3c" opacity="0.1"/>
              
              <!-- Person illustration -->
              <circle cx="200" cy="160" r="50" fill="#f4d1ae"/>
              <circle cx="185" cy="145" r="5" fill="#2c3e50"/>
              <circle cx="215" cy="145" r="5" fill="#2c3e50"/>
              <path d="M180 170 Q200 185 220 170" stroke="#2c3e50" stroke-width="2" fill="none"/>
              
              <!-- Body -->
              <rect x="160" y="210" width="80" height="100" rx="15" fill="#3498db"/>
              
              <!-- Arms -->
              <rect x="120" y="220" width="40" height="15" rx="7" fill="#f4d1ae"/>
              <rect x="240" y="220" width="40" height="15" rx="7" fill="#f4d1ae"/>
              
              <!-- Laptop -->
              <rect x="170" y="250" width="60" height="40" rx="5" fill="#2c3e50"/>
              <rect x="175" y="255" width="50" height="30" rx="2" fill="#ecf0f1"/>
              
              <!-- Code lines -->
              <line x1="180" y1="265" x2="210" y2="265" stroke="#3498db" stroke-width="2"/>
              <line x1="180" y1="270" x2="200" y2="270" stroke="#2ecc71" stroke-width="2"/>
              <line x1="180" y1="275" x2="220" y2="275" stroke="#e74c3c" stroke-width="2"/>
            </svg>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
const props = defineProps({
  name: {
    type: String,
    default: 'أحمد محمد'
  },
  bio: {
    type: String,
    default: 'مطور ويب شغوف بالتكنولوجيا والابتكار. أتخصص في تطوير تطبيقات الويب الحديثة باستخدام Vue.js و Laravel. أحب التعلم المستمر ومواكبة أحدث التطورات في عالم البرمجة. هدفي هو تقديم حلول تقنية مبتكرة تساعد الشركات على تحقيق أهدافها الرقمية.'
  },
  experience: {
    type: Number,
    default: 3
  },
  projects: {
    type: Number,
    default: 25
  },
  clients: {
    type: Number,
    default: 15
  }
})
</script>

<style scoped>
.about {
  padding: 60px 0;
  background: #f8f9fa;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.section-header {
  text-align: center;
  margin-bottom: 2.5rem;
}

.section-title {
  font-size: 2.2rem;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 0.5rem;
}

.section-subtitle {
  font-size: 1rem;
  color: #7f8c8d;
  max-width: 500px;
  margin: 0 auto;
}

.about-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 2.5rem;
  align-items: center;
}

.about-text h3 {
  font-size: 1.6rem;
  color: #2c3e50;
  margin-bottom: 1rem;
}

.about-text p {
  font-size: 0.95rem;
  line-height: 1.6;
  color: #5a6c7d;
  margin-bottom: 1.5rem;
}

.stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
  margin: 2rem 0;
}

.stat-item {
  text-align: center;
  padding: 1rem;
  background: white;
  border-radius: 12px;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
  transition: transform 0.3s ease;
}

.stat-item:hover {
  transform: translateY(-3px);
}

.stat-item h4 {
  font-size: 1.8rem;
  font-weight: 700;
  color: #3498db;
  margin-bottom: 0.3rem;
}

.stat-item p {
  color: #7f8c8d;
  margin: 0;
  font-size: 0.85rem;
}

.about-buttons {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.btn {
  padding: 0.75rem 1.5rem;
  text-decoration: none;
  border-radius: 50px;
  font-weight: 600;
  transition: all 0.3s ease;
  display: inline-block;
  font-size: 0.9rem;
}

.btn-primary {
  background: #3498db;
  color: white;
}

.btn-primary:hover {
  background: #2980b9;
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
}

.btn-outline {
  background: transparent;
  color: #3498db;
  border: 2px solid #3498db;
}

.btn-outline:hover {
  background: #3498db;
  color: white;
  transform: translateY(-2px);
}

.about-image {
  display: flex;
  justify-content: center;
  align-items: center;
}

.image-container {
  position: relative;
  animation: float 6s ease-in-out infinite;
}

@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-20px); }
}

@media screen and (max-width: 768px) {
  .about {
    padding: 40px 0;
  }
  
  .about-content {
    grid-template-columns: 1fr;
    text-align: center;
    gap: 1.5rem;
  }
  
  .section-title {
    font-size: 1.8rem;
  }
  
  .section-header {
    margin-bottom: 1.5rem;
  }
  
  .stats {
    grid-template-columns: 1fr;
    gap: 0.75rem;
    margin: 1.5rem 0;
  }
  
  .about-buttons {
    justify-content: center;
  }
}
</style>