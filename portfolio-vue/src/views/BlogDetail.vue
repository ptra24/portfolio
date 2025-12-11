<script setup>
import { ref, watch, onMounted } from 'vue';
import { useRoute, RouterLink } from 'vue-router';
import axios from 'axios';

const route = useRoute();

const post = ref(null);
const isLoading = ref(false);
const error = ref(null);

const API_BASE_URL = 'http://127.0.0.1:8000/api/blog-posts';

// Hàm định dạng ngày tháng từ timestamp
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

// Thay đổi tham số từ postId thành postSlug
const fetchPostDetail = async (postSlug) => {
  if (!postSlug) return;

  isLoading.value = true;
  error.value = null;
  post.value = null;

  try {
    // Gọi API bằng slug: /api/blog-posts/{{slug}}
    const response = await axios.get(`${API_BASE_URL}/${postSlug}`);
    post.value = response.data;
  } catch (err) {
    console.error(`Lỗi khi fetch chi tiết bài viết ${postSlug}:`, err);
    if (err.response && err.response.status === 404) {
      error.value = 'Bài viết không tồn tại.';
    } else {
      error.value = 'Không thể kết nối đến server Backend.';
    }
  } finally {
    isLoading.value = false;
  }
};

// 1. Chạy hàm ngay khi component được tạo
onMounted(() => {
  // Lấy tham số theo tên đã cấu hình trong router/index.js (Nên là 'slug')
  fetchPostDetail(route.params.slug);
});

// 2. Theo dõi sự thay đổi của SLUG trên URL
watch(() => route.params.slug, (newSlug) => {
  fetchPostDetail(newSlug);
});
</script>

<template>
  <div class="blog-detail container my-5">
    <div v-if="isLoading" class="text-center py-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <p class="mt-2">Đang tải chi tiết bài viết...</p>
    </div>

    <div v-else-if="error" class="text-center py-5">
      <h2 class="text-danger">{{ error }}</h2>
      <p class="lead">Vui lòng kiểm tra lại đường dẫn bài viết hoặc trạng thái Backend.</p>
      <RouterLink to="/blog" class="btn btn-outline-dark">Về trang Blog</RouterLink>
    </div>
    <div v-else-if="post" class="row justify-content-center">
      <div class="col-lg-10">
        <h1 class="display-5 fw-bold text-primary mb-3">{{ post.title }}</h1>
        <div class="text-muted small mb-4 border-bottom pb-2">
          <span>Ngày đăng: {{ formatDate(post.published_at) }}</span>
          |
          <span class="badge bg-secondary">{{ post.category }}</span>
        </div>
        <img :src="post.image" class="img-fluid rounded shadow-sm mb-4" :alt="post.title">
        <div class="content">
          <p class="lead">{{ post.excerpt }}</p>
          <div v-html="post.content"></div>

          <div class="mt-5 text-center">
            <RouterLink to="/blog" class="btn btn-outline-dark me-2"><i class="bi bi-arrow-left"></i> Quay
              lại Danh sách</RouterLink>
            <RouterLink to="/contact" class="btn btn-warning">Liên hệ với tác giả</RouterLink>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<style scoped>
.blog-detail img {
  max-height: 400px;
  object-fit: cover;
  width: 100%;
}

/* Thêm style để v-html hiển thị đúng format */
.content :deep(p) {
  line-height: 1.7;
  margin-bottom: 1.5rem;
}
</style>