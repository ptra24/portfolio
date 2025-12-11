<script setup>
import { ref, onMounted } from 'vue';
import ProjectCard from '@/components/ProjectCard.vue';
import { projectList } from '@/data/portfolioData.js';
import axios from 'axios';

// ******************************
// DỮ LIỆU KỸ NĂNG (GIỮ NGUYÊN TĨNH VÌ KHÔNG ĐỔI)
// ******************************

const backendSkills = ref([
    { name: 'PHP (Laravel)', desc: 'REST API, Eloquent ORM, Auth, Middleware, Queue, Blade/Vue tích hợp.' },
    { name: 'MySQL', desc: 'Thiết kế schema, tối ưu truy vấn, index, transaction, migration và seed dữ liệu.' },
    { name: 'Node.js (Express)', desc: 'Xây API, middleware, xác thực, tích hợp CORS, triển khai trên hosting/VPS.' },
]);

const frontendSkills = ref([
    { name: 'VueJS 3', desc: 'Composition API, routing, state cơ bản, tối ưu render, lazy-load, code-splitting.' },
    { name: 'HTML & CSS (SASS)', desc: 'Responsive, Grid/Flexbox, Bootstrap, component hoá giao diện, chuẩn BEM.' },
    { name: 'JavaScript (ES6+)', desc: 'Async/Await, module hoá, fetch API, xử lý form, validation và DOM.' },
]);

const toolSkills = ref([
    { name: 'Git & GitHub', desc: 'Branching, PR/Code review, tag/release, quản lý issue, CI cơ bản.' },
    { name: 'RESTful API Design', desc: 'Chuẩn hoá endpoint, status code, bảo mật CORS, phân trang, lọc/sort.' },
    { name: 'Docker (Cơ bản)', desc: 'Container hoá dịch vụ web, viết Dockerfile đơn giản và compose cơ bản.' },
]);


// ******************************
// DỮ LIỆU DỰ ÁN (LOAD TỪ API)
// ******************************

const projects = ref([]);
const isProjectLoading = ref(true);
const projectError = ref(null);

const API_PROJECTS_URL = 'http://localhost/ptra/portfolio/api/projects.php';

const fetchProjects = async () => {
  isProjectLoading.value = true;
  projectError.value = null;
  try {
    const response = await axios.get(API_PROJECTS_URL);
    projects.value = response.data;
  } catch (err) {
    console.error("Lỗi khi fetch projects:", err);
    projectError.value = 'Không thể load danh sách dự án từ Backend. Đang hiển thị danh sách mặc định.';
    projects.value = projectList;
  } finally {
    isProjectLoading.value = false;
  }
};

onMounted(() => {
  fetchProjects();
});
</script>

<template>
  <div class="skills-page container my-5">
    
    <h1 class="display-5 fw-bold text-center text-primary mb-5 border-bottom pb-2">Kỹ Năng & Dự Án</h1>

    <section class="skills-section mb-5">
        <h2 class="text-secondary mb-4">Các Kỹ Năng Chuyên Môn</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <h4 class="text-success mb-3"><i class="bi bi-server me-2"></i> Backend & Database</h4>
                <ul class="list-group list-group-flush">
                  <li v-for="skill in backendSkills" :key="skill.name" class="list-group-item">
                    <div class="fw-bold">{{ skill.name }}</div>
                    <div class="text-muted small">{{ skill.desc }}</div>
                  </li>
                </ul>
            </div>
            <div class="col-md-6 mb-4">
                <h4 class="text-info mb-3"><i class="bi bi-code-slash me-2"></i> Frontend & Frameworks</h4>
                <ul class="list-group list-group-flush">
                  <li v-for="skill in frontendSkills" :key="skill.name" class="list-group-item">
                    <div class="fw-bold">{{ skill.name }}</div>
                    <div class="text-muted small">{{ skill.desc }}</div>
                  </li>
                </ul>
            </div>
            <div class="col-12">
                <h4 class="text-warning mb-3"><i class="bi bi-tools me-2"></i> Công Cụ & Khác</h4>
                <ul class="list-group list-group-flush">
                  <li v-for="skill in toolSkills" :key="skill.name" class="list-group-item">
                    <div class="fw-bold">{{ skill.name }}</div>
                    <div class="text-muted small">{{ skill.desc }}</div>
                  </li>
                </ul>
            </div>
        </div>
    </section>

    <section class="projects-section">
      <h2 class="text-primary mb-4 border-top pt-4">Các Dự Án Đã Thực Hiện</h2>

      <div v-if="isProjectLoading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="mt-2">Đang tải danh sách dự án...</p>
      </div>

      <div v-if="projectError" class="alert alert-danger text-center">{{ projectError }}</div>

      <div v-if="projects && projects.length" class="row">
        <div class="col-md-6 mb-4" v-for="project in projects" :key="project.title">
          <ProjectCard 
            :title="project.title" 
            :tech="project.tech"
            :desc="project.desc"
            :link="project.link"
            :color="project.color"
          />
        </div>
      </div>
      <div v-else class="text-center text-muted py-4">Chưa có dữ liệu dự án.</div>

    </section>
  </div>
</template>

<style scoped>
.skills-page h1 {
    font-weight: 700;
}
</style>
