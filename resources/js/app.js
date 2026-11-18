import './bootstrap';
import { createApp } from 'vue';
import OrderTracker from './components/OrderTracker.vue';

const app = createApp({});
app.component('order-tracker', OrderTracker);
app.mount('#app');