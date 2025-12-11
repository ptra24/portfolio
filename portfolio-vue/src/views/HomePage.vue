<template>
  <div class="homepage container my-5">

      <div v-if="profile && posts && projects">
          <div v-if="loadError" class="alert alert-warning text-center">{{ loadError }}</div>
          
          <section class="hero-section text-center py-5 mb-5 bg-light rounded shadow-lg">
              <img src="/src/assets/avatar.png" alt="Ảnh cá nhân" class="avatar mb-3">
              <h1 class="display-4 fw-bold text-primary">{{ profile.full_name }}</h1>
              <p class="lead text-muted">{{ profile.job_title }}</p>
              <div class="d-flex justify-content-center gap-3 mt-4">
                  <RouterLink to="/contact" class="btn btn-warning btn-lg fw-bold">Liên hệ & Hợp tác</RouterLink>
                  <RouterLink to="/projects" class="btn btn-outline-secondary btn-lg">Xem Dự án</RouterLink> 
              </div>
          </section>

          <section id="summary" class="row mb-5">
              <div class="col-md-6">
                  <h3 class="border-bottom pb-2 mb-3 text-secondary">Mục tiêu & Học vấn</h3>
                  <p class="mb-3">{{ profile.career_goal }}</p>
                  <p class="mb-1 fw-bold">Thông tin học vấn:</p>
                  <p class="small text-muted mb-3">{{ profile.education }}</p>
              </div>
              <div class="col-md-6">
                  <h3 class="border-bottom pb-2 mb-3 text-secondary">Thông tin cơ bản</h3>
                  <p><strong>Ngày sinh:</strong> {{ profile.date_of_birth }}</p>
                  <p><strong>Địa chỉ:</strong> {{ profile.address }}</p>
                  <p><strong>Email:</strong> {{ profile.email }}</p>
                  <p><strong>Điện thoại:</strong> {{ profile.phone }}</p>
                  <p><strong>GitHub:</strong> <a :href="profile.github_link" target="_blank">{{ profile.github_link }}</a></p>
              </div>
          </section>

          <section id="experience" class="mb-5">
              <h2 class="border-bottom pb-2 mb-4 text-primary">Dự án nổi bật</h2>
              
              <div v-for="project in projects.slice(0, 2)" :key="project.title" class="card p-4 mb-3 shadow-sm">
                  <h4 class="fw-bold mb-1">{{ project.title }}</h4>
                  <p class="text-muted mb-1">
                      <i class="bi bi-gear-fill me-1"></i> 
                      Công nghệ: <strong>{{ project.tech }}</strong>
                  </p>
                  <p>{{ project.desc }}</p>
                  <a :href="project.link" target="_blank" class="small">Xem chi tiết trên GitHub <i class="bi bi-arrow-up-right-square"></i></a>
              </div>

              <div class="col-12 text-center mt-4">
                  <RouterLink to="/projects" class="btn btn-outline-dark btn-lg">Xem tất cả Dự án</RouterLink>
              </div>
          </section>
          
          <section id="skills-preview" class="mb-5">
               <h2 class="border-bottom pb-2 mb-4 text-primary">Kỹ năng chuyên môn (Tĩnh)</h2>
              <p class="text-muted lead small">Xem chi tiết tại <RouterLink to="/skills">Trang Kỹ Năng & Dự án</RouterLink></p>
               <div class="row">
                  <div class="col-md-6">
                      <h4 class="text-secondary mb-3">Kỹ năng cứng (Hard Skills)</h4>
                      <span class="badge bg-primary text-white me-2 mb-2 p-2">VueJS 3</span>
                      <span class="badge bg-primary text-white me-2 mb-2 p-2">Laravel/PHP</span>
                      <span class="badge bg-primary text-white me-2 mb-2 p-2">RESTful API</span>
                      <span class="badge bg-secondary text-white me-2 mb-2 p-2">MySQL</span>
                      <span class="badge bg-secondary text-white me-2 mb-2 p-2">Git</span>
                  </div>
                  <div class="col-md-6">
                      <h4 class="text-secondary mb-3">Kỹ năng mềm (Soft Skills)</h4>
                      <span class="badge bg-success text-white me-2 mb-2 p-2">Làm việc nhóm</span>
                      <span class="badge bg-success text-white me-2 mb-2 p-2">Tư duy phản biện</span>
                      <span class="badge bg-success text-white me-2 mb-2 p-2">Tự học</span>
                  </div>
               </div>
          </section>


          <section id="blog-preview" class="mb-5">
              <h2 class="border-bottom pb-2 mb-4 text-primary">Bài viết nổi bật</h2>
              <div class="row">
                  <div v-for="post in posts.slice(0, 3)" :key="post.id" class="col-md-4 mb-3">
                      <div class="card shadow-sm h-100">
                          <div class="card-body">
                              <h5 class="card-title text-warning">{{ post.title }}</h5>
                              <p class="card-text small text-muted">{{ post.excerpt }}</p>
                              <span class="badge bg-secondary mb-3">{{ post.category }}</span>
                              <RouterLink :to="`/blog/${post.slug}`" class="btn btn-sm btn-outline-primary">
                                  Đọc tiếp <i class="bi bi-arrow-right"></i>
                              </RouterLink>
                          </div>
                      </div>
                  </div>

                  <div class="col-12 text-center mt-4">
                      <RouterLink to="/blog" class="btn btn-outline-dark btn-lg">Xem tất cả bài viết</RouterLink>
                  </div>
              </div>
          </section>

      </div>
      
      <div v-else class="text-center py-5">
          <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2">Đang tải toàn bộ dữ liệu...</p>
      </div>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { RouterLink } from 'vue-router';
import axios from 'axios';
import { blogPosts, projectList } from '@/data/portfolioData.js';

// 1. Khai báo state cho Profile, Posts và Projects
const profile = ref(null);
const posts = ref(null);
const projects = ref(null);
const loadError = ref(null);

const API_URL = 'http://localhost/ptra/portfolio/api';

// 2. Hàm gọi tất cả API
const fetchAllData = async () => {
  try {
      // Gọi 3 API cùng lúc bằng Promise.all để tăng tốc độ tải
      const [profileRes, postsRes, projectsRes] = await Promise.all([
          axios.get(`${API_URL}/profile.php`),
          axios.get(`${API_URL}/blog-posts.php`),
          axios.get(`${API_URL}/projects.php`)
      ]);

      // Gán dữ liệu vào các state tương ứng
      profile.value = profileRes.data;
      posts.value = postsRes.data;
      projects.value = projectsRes.data;

  } catch (error) {
      console.error('Lỗi khi tải dữ liệu Portfolio:', error);
      profile.value = {};
      posts.value = blogPosts;
      projects.value = projectList;
      loadError.value = 'Không thể kết nối API. Đang hiển thị dữ liệu mặc định.';
  }
};

// 3. Gọi hàm khi component được mount
onMounted(() => {
  fetchAllData();
});
</script>

<style scoped>
.avatar {
  width: 150px;
  height: 150px;
  border-radius: 50%;
  object-fit: cover;
  border: 5px solid #0d6efd; 
}
.homepage h2 {
  font-weight: 300;
}
</style>
