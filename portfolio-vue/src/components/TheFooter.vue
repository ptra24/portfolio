<script setup>
import { RouterLink } from 'vue-router'
</script>

<template>
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Menu Phụ</h5>
                    <ul class="list-unstyled">
                        <li><RouterLink to="/" class="text-white-50 text-decoration-none">Trang Chủ</RouterLink></li>
                        <li><RouterLink to="/skills" class="text-white-50 text-decoration-none">Dự án</RouterLink></li>
                        <li><RouterLink to="/blog" class="text-white-50 text-decoration-none">Bài viết</RouterLink></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Thông tin liên hệ</h5>
                    <p class="text-white-50"><i class="bi bi-envelope me-2"></i> Email: pttra24@gmail.com</p>
                    <p class="text-white-50"><i class="bi bi-phone me-2"></i> Phone: (84) 787743436</p>
                </div>
                <div class="col-md-4">
                    <h5>Liên kết Mạng xã hội</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-github"></i></a>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4 border-top pt-3">
                <p class="small text-white-50 mb-0">&copy; 2025 Thanh Trà Portfolio. All rights reserved.</p>
            </div>
        </div>
    </footer>
</template>