<script setup>
import { ref, onMounted } from 'vue';
import SkillBar from '@/components/SkillBar.vue'; 
import ProjectCard from '@/components/ProjectCard.vue';
import axios from 'axios';

// ******************************
// DỮ LIỆU KỸ NĂNG (GIỮ NGUYÊN TĨNH VÌ KHÔNG ĐỔI)
// ******************************

const backendSkills = ref([
    { name: 'PHP (Laravel)', percentage: 85, color: 'success' },
    { name: 'MySQL', percentage: 75, color: 'success' },
    { name: 'Node.js (Express)', percentage: 60, color: 'success' },
]);

const frontendSkills = ref([
    { name: 'VueJS 3', percentage: 90, color: 'info' },
    { name: 'HTML & CSS (SASS)', percentage: 95, color: 'info' },
    { name: 'JavaScript (ES6+)', percentage: 80, color: 'info' },
]);

const toolSkills = ref([
    { name: 'Git & GitHub', percentage: 80, color: 'warning' },
    { name: 'RESTful API Design', percentage: 70, color: 'warning' },
    { name: 'Docker (Cơ bản)', percentage: 50, color: 'warning' },
]);


// ******************************
// DỮ LIỆU DỰ ÁN (LOAD TỪ API)
// ******************************

const projects = ref([]);
const isProjectLoading = ref(true);
const projectError = ref(null);

const API_PROJECTS_URL = 'http://127.0.0.1:8000/api/projects';

const fetchProjects = async () => {
  isProjectLoading.value = true;
  projectError.value = null;
  try {
    // 👈 Gọi API Dự án từ Laravel
    const response = await axios.get(API_PROJECTS_URL);
    projects.value = response.data;
  } catch (err) {
    console.error("Lỗi khi fetch projects:", err);
    projectError.value = 'Không thể load danh sách dự án từ Backend.';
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
                <SkillBar v-for="skill in backendSkills" :key="skill.name" :name="skill.name" :percentage="skill.percentage" :color="skill.color" />
            </div>
            <div class="col-md-6 mb-4">
                <h4 class="text-info mb-3"><i class="bi bi-code-slash me-2"></i> Frontend & Frameworks</h4>
                <SkillBar v-for="skill in frontendSkills" :key="skill.name" :name="skill.name" :percentage="skill.percentage" :color="skill.color" />
            </div>
            <div class="col-12">
                <h4 class="text-warning mb-3"><i class="bi bi-tools me-2"></i> Công Cụ & Khác</h4>
                <SkillBar v-for="skill in toolSkills" :key="skill.name" :name="skill.name" :percentage="skill.percentage" :color="skill.color" />
            </div>
        </div>
    </section>

    <section class="projects-section">
      <h2 class="text-primary mb-4 border-top pt-4">Các Dự Án Đã Thực Hiện</h2>

      <div v-if="isProjectLoading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="mt-2">Đang tải danh sách dự án...</p>
      </div>
      
      <div v-else-if="projectError" class="alert alert-danger text-center">{{ projectError }}</div>
      
      <div v-else class="row">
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

    </section>
  </div>
</template>

<style scoped>
.skills-page h1 {
    font-weight: 700;
}
</style>