<template>
  <section id="projects" class="projects">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">مشاريعي</h2>
        <p class="section-subtitle">مجموعة من أفضل أعمالي</p>
      </div>
      
      <div class="projects-filter">
        <button 
          v-for="category in categories" 
          :key="category"
          @click="filterProjects(category)"
          :class="{ active: activeFilter === category }"
          class="filter-btn"
        >
          {{ category }}
        </button>
      </div>
      
      <div class="projects-grid">
        <div 
          v-for="project in filteredProjects" 
          :key="project.id"
          class="project-card"
        >
          <div class="project-image">
            <div class="image-placeholder" :style="{ backgroundColor: project.color }">
              <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="10" y="20" width="80" height="60" rx="5" fill="white" opacity="0.3"/>
                <rect x="15" y="25" width="70" height="5" rx="2" fill="white" opacity="0.6"/>
                <rect x="15" y="35" width="50" height="3" rx="1" fill="white" opacity="0.4"/>
                <rect x="15" y="42" width="60" height="3" rx="1" fill="white" opacity="0.4"/>
                <circle cx="75" cy="65" r="8" fill="white" opacity="0.5"/>
              </svg>
            </div>
            <div class="project-overlay">
              <div class="project-links">
                <a :href="project.demo" class="project-link" target="_blank">
                  <span>معاينة</span>
                </a>
                <a :href="project.github" class="project-link" target="_blank">
                  <span>الكود</span>
                </a>
              </div>
            </div>
          </div>
          
          <div class="project-content">
            <h3>{{ project.title }}</h3>
            <p>{{ project.description }}</p>
            
            <div class="project-tech">
              <span 
                v-for="tech in project.technologies" 
                :key="tech"
                class="tech-tag"
              >
                {{ tech }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed } from 'vue'

const activeFilter = ref('الكل')

const categories = ref(['الكل', 'تطبيقات ويب', 'مواقع إلكترونية', 'تطبيقات موبايل'])

const projects = ref([
  {
    id: 1,
    title: 'متجر إلكتروني متكامل',
    description: 'منصة تجارة إلكترونية شاملة مع نظام إدارة المنتجات والطلبات',
    category: 'تطبيقات ويب',
    technologies: ['Vue.js', 'Laravel', 'MySQL', 'Stripe'],
    demo: '#',
    github: '#',
    color: '#3498db'
  },
  {
    id: 2,
    title: 'نظام إدارة المحتوى',
    description: 'نظام CMS مخصص لإدارة المحتوى والمقالات مع لوحة تحكم متقدمة',
    category: 'تطبيقات ويب',
    technologies: ['Laravel', 'Vue.js', 'TinyMCE', 'Bootstrap'],
    demo: '#',
    github: '#',
    color: '#e74c3c'
  },
  {
    id: 3,
    title: 'موقع شركة تقنية',
    description: 'موقع عرض احترافي لشركة تقنية مع تصميم متجاوب وحديث',
    category: 'مواقع إلكترونية',
    technologies: ['Vue.js', 'Nuxt.js', 'Tailwind CSS', 'GSAP'],
    demo: '#',
    github: '#',
    color: '#2ecc71'
  },
  {
    id: 4,
    title: 'تطبيق إدارة المهام',
    description: 'تطبيق لإدارة المهام والمشاريع مع إمكانية التعاون الجماعي',
    category: 'تطبيقات ويب',
    technologies: ['Vue.js', 'Node.js', 'Socket.io', 'MongoDB'],
    demo: '#',
    github: '#',
    color: '#f39c12'
  },
  {
    id: 5,
    title: 'موقع مطعم',
    description: 'موقع مطعم مع نظام حجز الطاولات وعرض قائمة الطعام',
    category: 'مواقع إلكترونية',
    technologies: ['HTML5', 'CSS3', 'JavaScript', 'PHP'],
    demo: '#',
    github: '#',
    color: '#9b59b6'
  },
  {
    id: 6,
    title: 'تطبيق الطقس',
    description: 'تطبيق موبايل لعرض حالة الطقس مع توقعات لعدة أيام',
    category: 'تطبيقات موبايل',
    technologies: ['React Native', 'API Integration', 'AsyncStorage'],
    demo: '#',
    github: '#',
    color: '#1abc9c'
  }
])

const filteredProjects = computed(() => {
  if (activeFilter.value === 'الكل') {
    return projects.value
  }
  return projects.value.filter(project => project.category === activeFilter.value)
})

const filterProjects = (category) => {
  activeFilter.value = category
}
</script>

<style scoped>
.projects {
  padding: 100px 0;
  background: #f8f9fa;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 2rem;
}

.section-header {
  text-align: center;
  margin-bottom: 3rem;
}

.section-title {
  font-size: 3rem;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 1rem;
}

.section-subtitle {
  font-size: 1.2rem;
  color: #7f8c8d;
  max-width: 600px;
  margin: 0 auto;
}

.projects-filter {
  display: flex;
  justify-content: center;
  gap: 1rem;
  margin-bottom: 3rem;
  flex-wrap: wrap;
}

.filter-btn {
  padding: 0.8rem 1.5rem;
  border: 2px solid #3498db;
  background: transparent;
  color: #3498db;
  border-radius: 25px;
  cursor: pointer;
  transition: all 0.3s ease;
  font-weight: 600;
}

.filter-btn:hover,
.filter-btn.active {
  background: #3498db;
  color: white;
  transform: translateY(-2px);
}

.projects-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 2rem;
}

.project-card {
  background: white;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.project-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

.project-image {
  position: relative;
  height: 200px;
  overflow: hidden;
}

.image-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.3s ease;
}

.project-card:hover .image-placeholder {
  transform: scale(1.1);
}

.project-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.8);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.project-card:hover .project-overlay {
  opacity: 1;
}

.project-links {
  display: flex;
  gap: 1rem;
}

.project-link {
  padding: 0.8rem 1.5rem;
  background: #3498db;
  color: white;
  text-decoration: none;
  border-radius: 25px;
  transition: all 0.3s ease;
}

.project-link:hover {
  background: #2980b9;
  transform: translateY(-2px);
}

.project-content {
  padding: 1.5rem;
}

.project-content h3 {
  font-size: 1.3rem;
  color: #2c3e50;
  margin-bottom: 0.8rem;
}

.project-content p {
  color: #7f8c8d;
  line-height: 1.6;
  margin-bottom: 1rem;
}

.project-tech {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.tech-tag {
  padding: 0.3rem 0.8rem;
  background: #ecf0f1;
  color: #2c3e50;
  border-radius: 15px;
  font-size: 0.8rem;
  font-weight: 500;
}

@media screen and (max-width: 768px) {
  .section-title {
    font-size: 2.5rem;
  }
  
  .projects-grid {
    grid-template-columns: 1fr;
  }
  
  .projects-filter {
    flex-direction: column;
    align-items: center;
  }
}
</style>