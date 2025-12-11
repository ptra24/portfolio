<template>
  <div class="contact-page container my-5">
    <h1 class="display-5 fw-bold text-center text-primary mb-5 border-bottom pb-2">Liên Hệ Hợp Tác</h1>

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <p class="lead text-center text-muted mb-4">
          Nếu bạn có bất kỳ câu hỏi, cơ hội việc làm, hoặc đề xuất hợp tác nào, vui lòng điền vào biểu mẫu dưới đây.
        </p>
        
        <form @submit.prevent="submitForm" class="p-4 border rounded-3 shadow-sm">
          
          <div v-if="successMessage" class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i> {{ successMessage }}
          </div>
          <div v-if="errorMessage" class="alert alert-danger">
            <i class="bi bi-x-octagon-fill me-2"></i> {{ errorMessage }}
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="name" class="form-label">Họ và Tên</label>
              <input type="text" id="name" v-model="form.name" class="form-control" required :disabled="isLoading">
            </div>
            <div class="col-md-6 mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" id="email" v-model="form.email" class="form-control" required :disabled="isLoading">
            </div>
          </div>
          
          <div class="mb-3">
            <label for="subject" class="form-label">Tiêu đề</label>
            <input type="text" id="subject" v-model="form.subject" class="form-control" required :disabled="isLoading">
          </div>

          <div class="mb-4">
            <label for="message" class="form-label">Nội dung Tin nhắn</label>
            <textarea id="message" v-model="form.message" class="form-control" rows="5" required :disabled="isLoading"></textarea>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg" :disabled="isLoading">
              <span v-if="isLoading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              {{ isLoading ? 'Đang gửi...' : 'Gửi Tin Nhắn' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const form = ref({
  name: '',
  email: '',
  subject: '',
  message: '',
});

const isLoading = ref(false);
const successMessage = ref('');
const errorMessage = ref('');

// ĐẢM BẢO URL NÀY TRỎ ĐẾN SERVER LARAVEL ĐANG CHẠY (8000)
const API_CONTACT_URL = 'http://127.0.0.1:8000/api/contact';

const submitForm = async () => {
  // Reset trạng thái
  successMessage.value = '';
  errorMessage.value = '';
  isLoading.value = true;

  try {
    // Gửi dữ liệu form qua Axios POST
    const response = await axios.post(API_CONTACT_URL, form.value);

    // Xử lý thành công
    successMessage.value = response.data.message || 'Gửi tin nhắn thành công!';
    
    // Xóa dữ liệu form sau khi gửi thành công
    form.value = { name: '', email: '', subject: '', message: '' };

  } catch (err) {
    console.error("Lỗi khi gửi form liên hệ:", err);
    
    let errorText = 'Đã xảy ra lỗi không xác định.';

    if (err.response) {
        // Lỗi từ server (Validation 422, Lỗi Server 500, v.v.)
        if (err.response.status === 422) {
            // Lỗi Validation từ Laravel
            const errors = err.response.data.errors;
            errorText = 'Lỗi Validation: ';
            // Lặp qua các lỗi và hiển thị
            for (const key in errors) {
                errorText += errors[key][0] + ' ';
            }
        } else {
            errorText = `Lỗi Server (${err.response.status}): Không thể xử lý yêu cầu.`;
        }
    } else {
        // Lỗi kết nối mạng hoặc CORS
        errorText = 'Không thể kết nối đến server API Laravel. Vui lòng kiểm tra cổng 8000.';
    }

    errorMessage.value = errorText;

  } finally {
    isLoading.value = false;
  }
};
</script>

<style scoped>
.contact-page h1 {
    font-weight: 700;
}
</style>