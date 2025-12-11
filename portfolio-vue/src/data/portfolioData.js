// src/data/portfolioData.js

// Dữ liệu Mockup cho Blog
export const blogPosts = [
    { 
      id: 1, 
      title: 'Tối ưu hóa hiệu năng Vue 3', 
      summary: 'Bí quyết để Vue App của bạn đạt điểm A trên Lighthouse và cải thiện tốc độ tải trang.',
      date: '2025-01-15',
      category: 'Frontend',
      image: '/src/assets/blog1.jpg',
      content: 'Nội dung chi tiết của bài 1: Lazy loading, Tree shaking, và tối ưu hóa v-for. Đây là bước quan trọng để làm dự án lớn với Vue 3.'
    },
    { 
      id: 2, 
      title: 'Thiết kế API RESTful với Laravel', 
      summary: 'Các bước tạo API mạnh mẽ, chuẩn hóa và bảo mật bằng Laravel Sanctum.',
      date: '2025-01-20',
      category: 'Backend',
      image: '/src/assets/blog2.jpg',
      content: 'Nội dung chi tiết của bài 2: Giải thích về các HTTP Methods (GET, POST, PUT, DELETE) và cách Laravel route xử lý.'
    },
    { 
      id: 3, 
      title: 'Sử dụng Composition API hiệu quả', 
      summary: 'Phân tích cách tái sử dụng logic và quản lý trạng thái phức tạp trong Vue 3.',
      date: '2025-01-28',
      category: 'VueJS',
      image: '/src/assets/blog3.jpg',
      content: 'Nội dung chi tiết của bài 3: Cách dùng `ref`, `reactive`, `computed`, và `watch` để tổ chức code một cách sạch sẽ và dễ bảo trì.'
    },
];

// Dữ liệu Mockup cho Dự án (Tương tự như trong SkillProject.vue)
export const projectList = [
    { 
        title: "E-commerce Web App (VILT Stack)", 
        tech: "Vue 3, Laravel, MySQL, Bootstrap",
        desc: "Dự án thương mại điện tử hoàn chỉnh, có chức năng giỏ hàng, thanh toán, quản lý admin. Sử dụng API Laravel và Frontend Vue.js.",
        link: "https://github.com/yourlink/ecommerce-project",
        color: 'primary'
    },
    { 
        title: "Quản lý Kho hàng (Node/Express)", 
        tech: "Node.js, Express, MongoDB, Vue 3",
        desc: "Hệ thống quản lý kho hàng với giao diện Admin Dashboard hiện đại. Bao gồm chức năng thống kê và xuất báo cáo.",
        link: "https://github.com/yourlink/warehouse-project",
        color: 'success'
    },
    { 
        title: "Portfolio Cá Nhân (Vue 3)", 
        tech: "Vue 3, Vue Router, Bootstrap",
        desc: "Website portfolio hiện tại, thể hiện khả năng xây dựng giao diện đa trang và sử dụng routing hiệu quả trong Vue.",
        link: "#",
        color: 'info'
    },
];

/**
 * Hàm mô phỏng việc lấy bài viết qua API
 * @param {number} id - ID của bài viết
 * @returns {object | undefined} Bài viết hoặc undefined
 */
export function getPostById(id) {
    return blogPosts.find(post => post.id === id);
}