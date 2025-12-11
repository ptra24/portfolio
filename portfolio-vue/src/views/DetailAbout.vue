<template>
  <div class="about-page container my-5">
    <div class="row">
      
      <div class="col-lg-8 mb-4">
        <div class="card shadow-sm p-4 h-100">
          <h1 class="display-5 text-primary mb-4 border-bottom pb-2">Thông tin cá nhân chi tiết</h1>
          
          <div v-if="profile.loading" class="text-center py-5">
              <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Đang tải...</span>
              </div>
              <p class="mt-2 text-muted">Đang tải thông tin cá nhân...</p>
          </div>

          <div v-else-if="profile.error" class="alert alert-danger">
              Không thể tải thông tin cá nhân: {{ profile.error }}
              <p class="small mt-2">Vui lòng kiểm tra Server Laravel (`php artisan serve`) và dữ liệu trong bảng `user_profiles`.</p>
          </div>
          
          <div v-else-if="profile.data">
              <h3 class="text-secondary mb-3">Thông tin liên hệ và cơ bản</h3>
              <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item"><strong>Họ và Tên:</strong> {{ profile.data.full_name }}</li>
                <li class="list-group-item"><strong>Chức danh:</strong> {{ profile.data.job_title }}</li>
                <li class="list-group-item"><strong>Ngày sinh:</strong> {{ formatDate(profile.data.date_of_birth) }}</li>
                <li class="list-group-item"><strong>Email:</strong> {{ profile.data.email }}</li>
                <li class="list-group-item"><strong>Điện thoại:</strong> {{ profile.data.phone }}</li>
                <li class="list-group-item"><strong>Địa chỉ:</strong> {{ profile.data.address }}</li>
                <li class="list-group-item"><strong>Github:</strong> <a :href="profile.data.github_link" target="_blank">{{ profile.data.github_link }}</a></li>
                <li class="list-group-item"><strong>LinkedIn:</strong> <a :href="profile.data.linkedin_link" target="_blank">{{ profile.data.linkedin_link }}</a></li>
              </ul>
        
              <h3 class="text-secondary mb-3">Mục tiêu nghề nghiệp</h3>
              <div v-html="formatCareerGoal(profile.data.career_goal)" class="text-muted"></div>
              
              <h3 class="text-secondary mb-3 mt-4">Học vấn</h3>
              <p class="text-muted">{{ profile.data.education }}</p>
          </div>
          
        </div>
      </div>
      
      <div class="col-lg-4 mb-4">
        <div class="card shadow-sm p-4 h-100">
          <h3 class="text-primary mb-3">Gallery Hình Ảnh</h3>
          <div class="image-gallery">
            <img src="/src/assets/pic1.jpg" alt="Hình ảnh 1" class="img-fluid rounded mb-3 shadow-sm">
            <img src="/src/assets/pic2.jpg" alt="Hình ảnh 2" class="img-fluid rounded mb-3 shadow-sm">
            <img src="/src/assets/pic3.jpg" alt="Hình ảnh 3" class="img-fluid rounded mb-3 shadow-sm">
            <p class="small text-muted text-center">Các hình ảnh liên quan đến môi trường học tập và làm việc.</p>
          </div>
        </div>
      </div>
      
    </div>
  </div>
</template>

<script setup>
import { reactive, onMounted } from 'vue';
import axios from 'axios';

// 1. Khai báo state để lưu trữ dữ liệu Profile
const profile = reactive({
  data: null,
  loading: true,
  error: null,
});

// 2. Hàm gọi API để lấy dữ liệu Profile
const fetchProfile = async () => {
  profile.loading = true;
  profile.error = null;
  try {
      const response = await axios.get('http://127.0.0.1:8000/api/profile');
      profile.data = response.data;
  } catch (err) {
      console.error("Lỗi khi tải Profile:", err);
      profile.error = "Không thể kết nối đến API hoặc dữ liệu trống.";
  } finally {
      profile.loading = false;
  }
};

// 3. Hàm định dạng ngày tháng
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
      return dateString; // Trả lại chuỗi gốc nếu định dạng thất bại
  }
};

// 4. Hàm định dạng Mục tiêu nghề nghiệp (nếu nó là Textarea)
// Hàm này chỉ thay thế dấu xuống dòng bằng thẻ <br>
const formatCareerGoal = (text) => {
  if (!text) return 'N/A';
  // Thay thế dấu xuống dòng bằng thẻ <br> để giữ định dạng
  return text.replace(/\n/g, '<br>');
};

// 5. Chạy hàm fetchProfile khi component được mount
onMounted(() => {
  fetchProfile();
});
</script>

<style scoped>
.about-page h1 {
  font-weight: 700;
}
.list-group-item strong {
  min-width: 120px;
  display: inline-block;
}
.image-gallery img {
  height: auto;
  width: 100%;
  object-fit: cover;
}
/* Để cho phép render nội dung HTML cơ bản từ database */
.text-muted :deep(br) {
  margin-bottom: 1rem;
}
</style>