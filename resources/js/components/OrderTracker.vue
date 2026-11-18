<template>
  <div class="halcon-container">
    <!-- Header / Branding -->
    <header class="halcon-header">
      <div class="brand-logo">HALCON</div>
      <span class="brand-subtitle">Construction Materials & Distribution</span>
    </header>

    <!-- Main Tracking Card -->
    <main class="tracker-card">
      <h1 class="tracker-title">Track Your Order</h1>
      <p class="tracker-instruction">
        Enter your Customer Number and Invoice Number below to check the real-time status of your material delivery.
      </p>

      <!-- Search Form -->
      <form @submit.prevent="checkOrderStatus" class="tracker-form">
        <div class="form-group">
          <label for="customerNumber">Customer Number</label>
          <input
            id="customerNumber"
            v-model.trim="customerNumber"
            type="text"
            placeholder="e.g., CUST-1042"
            required
          />
        </div>

        <div class="form-group">
          <label for="invoiceNumber">Invoice Number</label>
          <input
            id="invoiceNumber"
            v-model.trim="invoiceNumber"
            type="text"
            placeholder="e.g., INV-8891"
            required
          />
        </div>

        <button type="submit" class="btn-submit" :disabled="loading">
          {{ loading ? 'Searching...' : 'Check Order Status' }}
        </button>
      </form>

      <!-- Error Alert -->
      <div v-if="errorMessage" class="alert-error">
        {{ errorMessage }}
      </div>

      <!-- Dynamic Order Result -->
      <section v-if="order" class="order-result">
        <div class="result-header">
          <h2>Order Details</h2>
          <span :class="['status-badge', statusClass]">
            {{ order.status }}
          </span>
        </div>

        <div class="result-grid">
          <div class="detail-item">
            <span class="label">Invoice Number:</span>
            <span class="value">{{ order.invoice_number }}</span>
          </div>
          <div class="detail-item">
            <span class="label">Customer Number:</span>
            <span class="value">{{ order.customer_number }}</span>
          </div>
          <div class="detail-item">
            <span class="label">Order Date:</span>
            <span class="value">{{ order.order_date }}</span>
          </div>
          <div class="detail-item">
            <span class="label">Delivery Address:</span>
            <span class="value">{{ order.delivery_address }}</span>
          </div>
        </div>

        <div v-if="order.notes" class="order-notes">
          <strong>Status Notes:</strong> {{ order.notes }}
        </div>
      </section>
    </main>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import axios from 'axios';

const customerNumber = ref('');
const invoiceNumber = ref('');
const order = ref(null);
const errorMessage = ref('');
const loading = ref(false);

const statusClass = computed(() => {
  if (!order.value) return '';
  const s = order.value.status.toLowerCase();
  if (s.includes('delivered')) return 'status-delivered';
  if (s.includes('route')) return 'status-route';
  if (s.includes('process')) return 'status-process';
  return 'status-ordered';
});

const checkOrderStatus = async () => {
  loading.value = true;
  errorMessage.value = '';
  order.value = null;

  try {
    const response = await axios.post('/api/orders/track', {
      customer_number: customerNumber.value,
      invoice_number: invoiceNumber.value,
    });
    order.value = response.data.order;
  } catch (error) {
    if (error.response && error.response.status === 404) {
      errorMessage.value = error.response.data.message;
    } else {
      errorMessage.value = 'Unable to retrieve order status right now. Please verify your details and try again.';
    }
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.halcon-container {
  min-height: 100vh;
  background-color: #f4f6f9;
  font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
  color: #1f2937;
  padding-bottom: 3rem;
}

.halcon-header {
  background-color: #1e3a8a;
  color: #ffffff;
  padding: 1.5rem 2rem;
  display: flex;
  align-items: baseline;
  gap: 1rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.brand-logo {
  font-size: 1.85rem;
  font-weight: 800;
  letter-spacing: 2px;
}

.brand-subtitle {
  font-size: 0.9rem;
  color: #cbd5e1;
}

.tracker-card {
  max-width: 600px;
  margin: 2.5rem auto;
  background: #ffffff;
  padding: 2rem;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.tracker-title {
  margin: 0 0 0.5rem 0;
  font-size: 1.6rem;
  color: #111827;
}

.tracker-instruction {
  margin: 0 0 1.5rem 0;
  color: #4b5563;
  font-size: 0.95rem;
  line-height: 1.4;
}

.tracker-form {
  display: flex;
  flex-direction: column;
  gap: 1.15rem;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
}

.form-group label {
  font-weight: 600;
  font-size: 0.9rem;
  color: #374151;
}

.form-group input {
  padding: 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 1rem;
  transition: border-color 0.2s;
}

.form-group input:focus {
  outline: none;
  border-color: #1e3a8a;
}

.btn-submit {
  margin-top: 0.5rem;
  padding: 0.85rem;
  background-color: #d97706;
  color: #ffffff;
  font-weight: 700;
  font-size: 1rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.2s;
}

.btn-submit:hover:not(:disabled) {
  background-color: #b45309;
}

.btn-submit:disabled {
  opacity: 0.65;
  cursor: not-allowed;
}

.alert-error {
  margin-top: 1.5rem;
  padding: 0.9rem;
  background-color: #fee2e2;
  color: #991b1b;
  border-left: 4px solid #dc2626;
  border-radius: 4px;
  font-size: 0.92rem;
}

.order-result {
  margin-top: 2rem;
  padding-top: 1.5rem;
  border-top: 1px solid #e5e7eb;
}

.result-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.2rem;
}

.result-header h2 {
  margin: 0;
  font-size: 1.25rem;
}

.status-badge {
  padding: 0.35rem 0.85rem;
  border-radius: 999px;
  font-size: 0.85rem;
  font-weight: 700;
  text-transform: uppercase;
}

.status-ordered { background: #e0e7ff; color: #1e40af; }
.status-process { background: #fef3c7; color: #92400e; }
.status-route   { background: #dbeafe; color: #1d4ed8; }
.status-delivered { background: #dcfce7; color: #166534; }

.result-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-bottom: 1rem;
}

.detail-item {
  display: flex;
  flex-direction: column;
}

.detail-item .label {
  font-size: 0.8rem;
  color: #6b7280;
}

.detail-item .value {
  font-weight: 600;
  font-size: 0.95rem;
}

.order-notes {
  background: #f9fafb;
  padding: 0.85rem;
  border-radius: 6px;
  font-size: 0.9rem;
  color: #374151;
}
</style>