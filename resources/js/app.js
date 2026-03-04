import './bootstrap';
import { createApp } from 'vue';
import App from './App.vue';
import { initAllAnimations } from './utils/animations.js';

const app = createApp(App);
app.mount('#app');

// Initialize animations after Vue app is mounted
initAllAnimations();
