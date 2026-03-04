<template>
  <section id="skills" class="skills">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">مهاراتي التقنية</h2>
        <p class="section-subtitle">التقنيات والأدوات التي أتقنها</p>
      </div>
      
      <div class="skills-content">
        <div class="skills-categories">
          <div class="category">
            <h3>Frontend Development</h3>
            <div class="skills-grid">
              <div v-for="skill in frontendSkills" :key="skill.name" class="skill-item">
                <div class="skill-icon">
                  <div class="icon-placeholder" :style="{ backgroundColor: skill.color }">
                    {{ skill.name.charAt(0) }}
                  </div>
                </div>
                <div class="skill-info">
                  <h4>{{ skill.name }}</h4>
                  <div class="skill-bar">
                    <div class="skill-progress" :style="{ width: skill.level + '%', backgroundColor: skill.color }"></div>
                  </div>
                  <span class="skill-percentage">{{ skill.level }}%</span>
                </div>
              </div>
            </div>
          </div>
          
          <div class="category">
            <h3>Backend Development</h3>
            <div class="skills-grid">
              <div v-for="skill in backendSkills" :key="skill.name" class="skill-item">
                <div class="skill-icon">
                  <div class="icon-placeholder" :style="{ backgroundColor: skill.color }">
                    {{ skill.name.charAt(0) }}
                  </div>
                </div>
                <div class="skill-info">
                  <h4>{{ skill.name }}</h4>
                  <div class="skill-bar">
                    <div class="skill-progress" :style="{ width: skill.level + '%', backgroundColor: skill.color }"></div>
                  </div>
                  <span class="skill-percentage">{{ skill.level }}%</span>
                </div>
              </div>
            </div>
          </div>
          
          <div class="category">
            <h3>Tools & Others</h3>
            <div class="skills-grid">
              <div v-for="skill in toolsSkills" :key="skill.name" class="skill-item">
                <div class="skill-icon">
                  <div class="icon-placeholder" :style="{ backgroundColor: skill.color }">
                    {{ skill.name.charAt(0) }}
                  </div>
                </div>
                <div class="skill-info">
                  <h4>{{ skill.name }}</h4>
                  <div class="skill-bar">
                    <div class="skill-progress" :style="{ width: skill.level + '%', backgroundColor: skill.color }"></div>
                  </div>
                  <span class="skill-percentage">{{ skill.level }}%</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref } from 'vue'

const frontendSkills = ref([
  { name: 'Vue.js', level: 90, color: '#4FC08D' },
  { name: 'JavaScript', level: 85, color: '#F7DF1E' },
  { name: 'HTML5', level: 95, color: '#E34F26' },
  { name: 'CSS3', level: 90, color: '#1572B6' },
  { name: 'Bootstrap', level: 80, color: '#7952B3' },
  { name: 'Tailwind CSS', level: 75, color: '#06B6D4' }
])

const backendSkills = ref([
  { name: 'Laravel', level: 85, color: '#FF2D20' },
  { name: 'PHP', level: 80, color: '#777BB4' },
  { name: 'MySQL', level: 75, color: '#4479A1' },
  { name: 'Node.js', level: 70, color: '#339933' },
  { name: 'MongoDB', level: 65, color: '#47A248' },
  { name: 'REST APIs', level: 85, color: '#FF6B35' }
])

const toolsSkills = ref([
  { name: 'Git', level: 85, color: '#F05032' },
  { name: 'Docker', level: 70, color: '#2496ED' },
  { name: 'VS Code', level: 90, color: '#007ACC' },
  { name: 'Figma', level: 75, color: '#F24E1E' },
  { name: 'Postman', level: 80, color: '#FF6C37' },
  { name: 'Linux', level: 70, color: '#FCC624' }
])
</script>

<style scoped>
.skills {
  padding: 100px 0;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 2rem;
}

.section-header {
  text-align: center;
  margin-bottom: 4rem;
}

.section-title {
  font-size: 3rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.section-subtitle {
  font-size: 1.2rem;
  opacity: 0.9;
  max-width: 600px;
  margin: 0 auto;
}

.skills-categories {
  display: grid;
  gap: 3rem;
}

.category h3 {
  font-size: 1.8rem;
  margin-bottom: 2rem;
  text-align: center;
  color: #f39c12;
}

.skills-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
}

.skill-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  background: rgba(255, 255, 255, 0.1);
  padding: 1.5rem;
  border-radius: 15px;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.skill-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.skill-icon {
  flex-shrink: 0;
}

.icon-placeholder {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  font-size: 1.2rem;
  color: white;
}

.skill-info {
  flex: 1;
}

.skill-info h4 {
  margin: 0 0 0.5rem 0;
  font-size: 1.1rem;
}

.skill-bar {
  width: 100%;
  height: 8px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 4px;
  overflow: hidden;
  margin-bottom: 0.5rem;
}

.skill-progress {
  height: 100%;
  border-radius: 4px;
  transition: width 1s ease-in-out;
  animation: fillBar 2s ease-in-out;
}

.skill-percentage {
  font-size: 0.9rem;
  opacity: 0.8;
}

@keyframes fillBar {
  from { width: 0%; }
}

@media screen and (max-width: 768px) {
  .section-title {
    font-size: 2.5rem;
  }
  
  .skills-grid {
    grid-template-columns: 1fr;
  }
  
  .skill-item {
    padding: 1rem;
  }
}
</style>