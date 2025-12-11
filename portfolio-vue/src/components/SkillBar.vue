<template>
    <div class="skill-bar mb-3">
      <div class="d-flex justify-content-between">
        <span class="fw-bold">{{ name }}</span>
        <span class="small text-muted">{{ percentage }}%</span>
      </div>
      <div class="progress" role="progressbar" :aria-valuenow="percentage" aria-valuemin="0" aria-valuemax="100">
        <div 
          class="progress-bar" 
          :class="`bg-${color}`"
          :style="{ width: percentage + '%' }"
        ></div>
      </div>
    </div>
  </template>
  
  <script setup>
  const props = defineProps({
    name: String,
    percentage: [String, Number],
    color: {
      type: String,
      default: 'primary'
    }
  });
  </script>