// src/router/index.js

import { createRouter, createWebHistory } from 'vue-router'
// 1. Import các View Components
import HomePage from '../views/HomePage.vue'
import DetailAbout from '../views/DetailAbout.vue'
import SkillProject from '../views/SkillProject.vue'
import BlogList from '../views/BlogList.vue'
import ContactPage from '../views/ContactPage.vue'

// Tùy chọn: Bạn có thể import BlogDetail ở đây nếu muốn dùng import tĩnh (thay vì lazy loading)
// import BlogDetail from '../views/BlogDetail.vue' 

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  // 2. Định nghĩa các routes (đường dẫn trang)
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomePage,
      meta: { title: 'Trang Chủ - Portfolio' }
    },
    {
      path: '/about', 
      name: 'about',
      component: DetailAbout,
      meta: { title: 'Thông tin Chi tiết' }
    },
    {
      path: '/skills', 
      name: 'skills',
      component: SkillProject,
      meta: { title: 'Kỹ năng & Dự án' }
    },
    {
      path: '/projects',
      name: 'projects',
      component: SkillProject,
      meta: { title: 'Dự án' }
    },
    {
      path: '/blog', 
      name: 'blog-list',
      component: BlogList,
      meta: { title: 'Bài viết công nghệ' }
    },
    // Route chi tiết bài viết theo id
    {
      path: '/blog/:id',
      name: 'blog-detail-id',
      component: () => import('../views/BlogDetail.vue'),
      meta: { title: 'Chi tiết bài viết' }
    },
    // Route chi tiết bài viết theo slug
    {
      path: '/blog/:slug',
      name: 'blog-detail',
      component: () => import('../views/BlogDetail.vue'),
      meta: { title: 'Chi tiết bài viết' }
    },
    {
      path: '/contact', 
      name: 'contact',
      component: ContactPage,
      meta: { title: 'Liên hệ Hợp tác' }
    },
    // 🔥 ROUTE 404 BẮT BUỘC PHẢI ĐẶT Ở CUỐI CÙNG 🔥
    {
      path: '/:pathMatch(.*)*', 
      name: 'NotFound',
      component: () => import('../views/NotFound.vue'),
      meta: { title: '404 - Không tìm thấy' }
    }
  ]
})

// Đổi tiêu đề trình duyệt theo trang
router.beforeEach((to, from, next) => {
    document.title = to.meta.title || 'Portfolio Cá nhân'
    next()
})

export default router
