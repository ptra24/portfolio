<script setup>
import { RouterLink } from 'vue-router'
</script>

<template>
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <RouterLink class="navbar-brand fw-bold text-primary" to="/">Thanh Trà Portfolio</RouterLink>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <RouterLink class="nav-link" active-class="fw-bold text-primary" to="/">Trang Chủ</RouterLink>
                    </li>
                    <li class="nav-item">
                        <RouterLink class="nav-link" active-class="fw-bold text-primary" to="/about">Thông tin chi tiết</RouterLink>
                    </li>
                    <li class="nav-item">
                        <RouterLink class="nav-link" active-class="fw-bold text-primary" to="/skills">Kỹ năng & Dự án</RouterLink>
                    </li>
                    <li class="nav-item">
                        <RouterLink class="nav-link" active-class="fw-bold text-primary" to="/blog">Bài viết</RouterLink>
                    </li>
                    <li class="nav-item">
                        <RouterLink class="btn btn-warning ms-lg-3" to="/contact">Liên hệ</RouterLink>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</template>