<template>
    <div class="not-found container text-center py-5 my-5">
        <div class="p-5 border rounded-3 bg-light shadow-sm">
            <h1 class="display-1 fw-bold text-danger">404</h1>
            <h2 class="mb-4 text-secondary">Không Tìm Thấy Trang</h2>
            <p class="lead mb-4">
                Xin lỗi, chúng tôi không thể tìm thấy trang mà bạn đang tìm kiếm. Có vẻ như đường dẫn đã bị sai hoặc không tồn tại.
            </p>
            <RouterLink to="/" class="btn btn-primary btn-lg">
                <i class="bi bi-house-door-fill me-2"></i> Quay về Trang Chủ
            </RouterLink>
        </div>
    </div>
</template>

<script setup>
import { RouterLink } from 'vue-router';
</script>

<style scoped>
.not-found {
    min-height: 50vh;
}
</style>