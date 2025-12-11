<template>
  <div class="blog-detail container my-5">
    
    <div v-if="post.loading" class="text-center py-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Đang tải...</span>
      </div>
      <p class="mt-2">Đang tải nội dung bài viết...</p>
    </div>
    
    <div v-else-if="post.error" class="alert alert-danger text-center">
      {{ post.error }}
    </div>

    <div v-else-if="post.data" class="row justify-content-center">
      <div class="col-lg-10">
        <h1 class="display-5 fw-bold text-primary mb-3">{{ post.data.title }}</h1>
        <div class="mb-4 text-muted border-bottom pb-3">
          <span class="badge bg-info text-dark me-3">{{ post.data.category }}</span>
          <small>Ngày đăng: {{ formatDate(post.data.date) }}</small>
        </div>
        
        <img :src="post.data.image" :alt="post.data.title" class="img-fluid rounded shadow-sm mb-5 blog-image">

        <div class="blog-content lead" v-html="post.data.content"></div>
        
        <hr class="my-5">
        <RouterLink to="/blog" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-2"></i> Quay lại Danh sách Blog
        </RouterLink>
      </div>
    </div>

    <div v-else class="text-center py-5">
      <h2 class="text-danger">404 - Không tìm thấy Bài viết</h2>
      <p class="lead text-muted">Bài viết bạn đang tìm kiếm có thể đã bị xóa hoặc URL không chính xác.</p>
      <RouterLink to="/blog" class="btn btn-primary mt-3">Về trang Blog</RouterLink>
    </div>

  </div>
</template>

<script setup>
import { reactive, onMounted } from 'vue';
import { useRoute, RouterLink } from 'vue-router';
import axios from 'axios';

// Lấy thông tin route hiện tại để lấy slug
const route = useRoute();
const slug = route.params.slug; // Tên tham số phải khớp với định nghĩa trong router/index.js

// Khai báo state để lưu trữ dữ liệu Bài viết
const post = reactive({
    data: null,
    loading: true,
    error: null,
});

const API_BASE_URL = 'http://localhost/ptra/portfolio/api/blog-post.php?slug=';

// Hàm gọi API để lấy dữ liệu Bài viết chi tiết
const fetchPostDetail = async () => {
    post.loading = true;
    post.error = null;
    try {
        const response = await axios.get(`${API_BASE_URL}${slug}`);
        post.data = response.data;
    } catch (err) {
        console.error("Lỗi khi tải chi tiết bài viết:", err);
        if (err.response && err.response.status === 404) {
             post.error = 'Bài viết không tồn tại.';
        } else {
             post.error = "Không thể kết nối đến API PHP. Vui lòng kiểm tra Apache/MySQL và Slug.";
        }
        post.data = null; // Đặt data về null để hiển thị trường hợp không tìm thấy
    } finally {
        post.loading = false;
    }
};

// Hàm định dạng ngày tháng
const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    try {
        const date = new Date(dateString);
        return date.toLocaleDateString('vi-VN', { 
            year: 'numeric', 
            month: '2-digit', 
            day: '2-digit' 
        });
    } catch (e) {
        return dateString;
    }
};

// Chạy hàm fetchPostDetail khi component được mount
onMounted(() => {
    fetchPostDetail();
});
</script>

<style scoped>
.blog-image {
    max-height: 450px;
    width: 100%;
    object-fit: cover;
}

/* Tùy chỉnh định dạng cho nội dung v-html */
.blog-content {
    line-height: 1.8;
}
.blog-content :deep(p) {
    margin-bottom: 1.5rem;
}
/* Thêm style cho thẻ heading nếu nội dung có heading */
.blog-content :deep(h2) {
    color: var(--bs-primary);
    margin-top: 2rem;
    margin-bottom: 1rem;
}
</style>
