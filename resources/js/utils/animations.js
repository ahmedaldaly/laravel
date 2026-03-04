// Animation Utilities for Portfolio

// Scroll Reveal Animation
export function initScrollReveal() {
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed')
        observer.unobserve(entry.target)
      }
    })
  }, observerOptions)

  // Observe all elements with scroll reveal classes
  const scrollElements = document.querySelectorAll('.scroll-reveal, .scroll-reveal-left, .scroll-reveal-right')
  scrollElements.forEach(el => observer.observe(el))
}

// Typing Animation
export function typeWriter(element, text, speed = 100) {
  let i = 0
  element.innerHTML = ''
  
  function type() {
    if (i < text.length) {
      element.innerHTML += text.charAt(i)
      i++
      setTimeout(type, speed)
    }
  }
  
  type()
}

// Progress Bar Animation
export function animateProgressBar(element, targetWidth, duration = 2000) {
  const startTime = performance.now()
  
  function animate(currentTime) {
    const elapsed = currentTime - startTime
    const progress = Math.min(elapsed / duration, 1)
    
    const currentWidth = progress * targetWidth
    element.style.width = `${currentWidth}%`
    
    if (progress < 1) {
      requestAnimationFrame(animate)
    }
  }
  
  requestAnimationFrame(animate)
}

// Stagger Animation
export function staggerAnimation(elements, delay = 100) {
  elements.forEach((element, index) => {
    setTimeout(() => {
      element.classList.add('stagger-item')
    }, index * delay)
  })
}

// Particle Background
export function createParticles(container, count = 50) {
  for (let i = 0; i < count; i++) {
    const particle = document.createElement('div')
    particle.className = 'particle'
    
    // Random size
    const size = Math.random() * 5 + 2
    particle.style.width = `${size}px`
    particle.style.height = `${size}px`
    
    // Random position
    particle.style.left = `${Math.random() * 100}%`
    
    // Random animation delay
    particle.style.animationDelay = `${Math.random() * 20}s`
    
    // Random animation duration
    particle.style.animationDuration = `${Math.random() * 10 + 15}s`
    
    container.appendChild(particle)
  }
}

// Smooth Scroll to Element
export function smoothScrollTo(elementId, offset = 0) {
  const element = document.getElementById(elementId)
  if (element) {
    const targetPosition = element.offsetTop - offset
    window.scrollTo({
      top: targetPosition,
      behavior: 'smooth'
    })
  }
}

// Counter Animation
export function animateCounter(element, start, end, duration = 2000) {
  const startTime = performance.now()
  const range = end - start
  
  function updateCounter(currentTime) {
    const elapsed = currentTime - startTime
    const progress = Math.min(elapsed / duration, 1)
    
    const current = Math.floor(start + (range * progress))
    element.textContent = current
    
    if (progress < 1) {
      requestAnimationFrame(updateCounter)
    }
  }
  
  requestAnimationFrame(updateCounter)
}

// Parallax Effect
export function initParallax() {
  const parallaxElements = document.querySelectorAll('.parallax')
  
  function updateParallax() {
    const scrollTop = window.pageYOffset
    
    parallaxElements.forEach(element => {
      const speed = element.dataset.speed || 0.5
      const yPos = -(scrollTop * speed)
      element.style.transform = `translateY(${yPos}px)`
    })
  }
  
  window.addEventListener('scroll', updateParallax)
}

// Loading Animation
export function showLoading(container) {
  const spinner = document.createElement('div')
  spinner.className = 'spinner'
  spinner.id = 'loading-spinner'
  container.appendChild(spinner)
}

export function hideLoading() {
  const spinner = document.getElementById('loading-spinner')
  if (spinner) {
    spinner.remove()
  }
}

// Text Reveal Animation
export function textReveal(elements) {
  elements.forEach((element, index) => {
    setTimeout(() => {
      element.classList.add('text-reveal')
    }, index * 200)
  })
}

// Mouse Follow Effect
export function initMouseFollow() {
  const cursor = document.createElement('div')
  cursor.className = 'custom-cursor'
  cursor.style.cssText = `
    position: fixed;
    width: 20px;
    height: 20px;
    background: rgba(52, 152, 219, 0.5);
    border-radius: 50%;
    pointer-events: none;
    z-index: 9999;
    transition: transform 0.1s ease;
  `
  document.body.appendChild(cursor)
  
  document.addEventListener('mousemove', (e) => {
    cursor.style.left = `${e.clientX - 10}px`
    cursor.style.top = `${e.clientY - 10}px`
  })
  
  // Add hover effects
  const hoverElements = document.querySelectorAll('a, button, .hover-target')
  hoverElements.forEach(element => {
    element.addEventListener('mouseenter', () => {
      cursor.style.transform = 'scale(2)'
      cursor.style.background = 'rgba(52, 152, 219, 0.8)'
    })
    
    element.addEventListener('mouseleave', () => {
      cursor.style.transform = 'scale(1)'
      cursor.style.background = 'rgba(52, 152, 219, 0.5)'
    })
  })
}

// Initialize all animations
export function initAllAnimations() {
  // Wait for DOM to be ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
      initScrollReveal()
      initParallax()
      
      // Create particles for hero section
      const heroSection = document.querySelector('.hero-section')
      if (heroSection) {
        const particlesContainer = document.createElement('div')
        particlesContainer.className = 'particles'
        heroSection.appendChild(particlesContainer)
        createParticles(particlesContainer, 30)
      }
      
      // Initialize mouse follow effect
      initMouseFollow()
    })
  } else {
    initScrollReveal()
    initParallax()
    
    // Create particles for hero section
    const heroSection = document.querySelector('.hero-section')
    if (heroSection) {
      const particlesContainer = document.createElement('div')
      particlesContainer.className = 'particles'
      heroSection.appendChild(particlesContainer)
      createParticles(particlesContainer, 30)
    }
    
    // Initialize mouse follow effect
    initMouseFollow()
  }
}

// Export default initialization
export default {
  initScrollReveal,
  typeWriter,
  animateProgressBar,
  staggerAnimation,
  createParticles,
  smoothScrollTo,
  animateCounter,
  initParallax,
  showLoading,
  hideLoading,
  textReveal,
  initMouseFollow,
  initAllAnimations
}