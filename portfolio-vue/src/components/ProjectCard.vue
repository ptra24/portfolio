<template>
    <div class="card h-100 shadow-sm border-top border-5" :class="`border-${color}`">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title fw-bold text-primary">{{ title }}</h5>
        <p class="card-subtitle mb-2 text-muted small">{{ tech }}</p>
        <p class="card-text">{{ desc }}</p>
        <div class="mt-auto pt-3">
          <a :href="link" target="_blank" class="btn btn-outline-primary btn-sm me-2">
            Xem Code <i class="bi bi-github"></i>
          </a>
          <a href="#" class="btn btn-outline-secondary btn-sm">
            Xem Demo
          </a>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  const props = defineProps({
    title: String,
    tech: String,
    desc: String,
    link: String,
    color: {
      type: String,
      default: 'primary'
    }
  });
  </script>