import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    component: () => import('@/layouts/MainLayout.vue'),
    children: [
      {
        path: '',
        name: 'Home',
        component: () => import('@/views/Home.vue'),
        meta: { title: '首页' }
      },
      {
        path: 'about',
        name: 'About',
        component: () => import('@/views/About.vue'),
        meta: { title: '关于我们' }
      },
      {
        path: 'contact',
        name: 'Contact',
        component: () => import('@/views/Contact.vue'),
        meta: { title: '联系我们' }
      },
      {
        path: 'products',
        name: 'Products',
        component: () => import('@/views/Products.vue'),
        meta: { title: '产品中心' }
      },
      {
        path: 'products/:id',
        name: 'ProductDetail',
        component: () => import('@/views/ProductDetail.vue'),
        meta: { title: '产品详情' }
      },
      {
        path: 'support',
        name: 'Support',
        component: () => import('@/views/Support.vue'),
        meta: { title: '技术支持' }
      },
      {
        path: 'support/:id',
        name: 'SupportDetail',
        component: () => import('@/views/SupportDetail.vue'),
        meta: { title: '技术支持详情' }
      },
      {
        path: 'news',
        name: 'News',
        component: () => import('@/views/News.vue'),
        meta: { title: '新闻中心' }
      },
      {
        path: 'news/:id',
        name: 'NewsDetail',
        component: () => import('@/views/NewsDetail.vue'),
        meta: { title: '新闻详情' }
      }
    ]
  },
  {
    path: '/admin',
    component: () => import('@/layouts/AdminLayout.vue'),
    children: [
      {
        path: 'login',
        name: 'AdminLogin',
        component: () => import('@/views/admin/Login.vue'),
        meta: { title: '管理员登录', noAuth: true }
      },
      {
        path: '',
        name: 'AdminDashboard',
        component: () => import('@/views/admin/Dashboard.vue'),
        meta: { title: '管理后台', requireAuth: true }
      },
      {
        path: 'banners',
        name: 'AdminBanners',
        component: () => import('@/views/admin/Banners.vue'),
        meta: { title: '轮播图管理', requireAuth: true }
      },
      {
        path: 'about',
        name: 'AdminAbout',
        component: () => import('@/views/admin/About.vue'),
        meta: { title: '关于我们管理', requireAuth: true }
      },
      {
        path: 'contact',
        name: 'AdminContact',
        component: () => import('@/views/admin/Contact.vue'),
        meta: { title: '联系我们管理', requireAuth: true }
      },
      {
        path: 'products',
        name: 'AdminProducts',
        component: () => import('@/views/admin/Products.vue'),
        meta: { title: '产品管理', requireAuth: true }
      },
      {
        path: 'product-categories',
        name: 'AdminProductCategories',
        component: () => import('@/views/admin/ProductCategories.vue'),
        meta: { title: '产品分类管理', requireAuth: true }
      },
      {
        path: 'support',
        name: 'AdminSupport',
        component: () => import('@/views/admin/Support.vue'),
        meta: { title: '技术支持管理', requireAuth: true }
      },
      {
        path: 'support-categories',
        name: 'AdminSupportCategories',
        component: () => import('@/views/admin/SupportCategories.vue'),
        meta: { title: '技术支持分类管理', requireAuth: true }
      },
      {
        path: 'news',
        name: 'AdminNews',
        component: () => import('@/views/admin/News.vue'),
        meta: { title: '新闻管理', requireAuth: true }
      },
      {
        path: 'news-categories',
        name: 'AdminNewsCategories',
        component: () => import('@/views/admin/NewsCategories.vue'),
        meta: { title: '新闻分类管理', requireAuth: true }
      },
      {
        path: 'site-config',
        name: 'AdminSiteConfig',
        component: () => import('@/views/admin/SiteConfig.vue'),
        meta: { title: '网站配置', requireAuth: true }
      }
    ]
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
  scrollBehavior() {
    return { top: 0 }
  }
})

// 路由守卫
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('admin_token')
  
  if (to.meta.requireAuth && !token) {
    next('/admin/login')
  } else if (to.path === '/admin/login' && token) {
    next('/admin')
  } else {
    next()
  }
  
  // 设置页面标题
  if (to.meta.title) {
    document.title = to.meta.title + ' - 企业展示网站'
  }
})

export default router
