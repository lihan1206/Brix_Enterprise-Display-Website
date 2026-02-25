<template>
  <div class="main-layout">
    <!-- 头部导航 -->
    <header class="header">
      <div class="container">
        <div class="header-content">
          <div class="logo">
            <router-link to="/">{{ siteStore.config.site_name || '企业网站' }}</router-link>
          </div>
          <nav class="nav" :class="{ active: mobileMenuOpen }">
            <router-link to="/" @click="closeMobileMenu">首页</router-link>
            <router-link to="/about" @click="closeMobileMenu">关于我们</router-link>
            <router-link to="/products" @click="closeMobileMenu">产品中心</router-link>
            <router-link to="/support" @click="closeMobileMenu">技术支持</router-link>
            <router-link to="/news" @click="closeMobileMenu">新闻中心</router-link>
            <router-link to="/contact" @click="closeMobileMenu">联系我们</router-link>
          </nav>
          <div class="mobile-menu-btn" @click="toggleMobileMenu">
            <el-icon><Menu /></el-icon>
          </div>
        </div>
      </div>
    </header>

    <!-- 主要内容 -->
    <main class="main-content">
      <router-view />
    </main>

    <!-- 底部 -->
    <footer class="footer">
      <div class="container">
        <div class="footer-content">
          <p>{{ siteStore.config.copyright }}</p>
          <p>{{ siteStore.config.icp_number }}</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useSiteStore } from '@/stores/site'
import { Menu } from '@element-plus/icons-vue'

const siteStore = useSiteStore()
const mobileMenuOpen = ref(false)

const toggleMobileMenu = () => {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

const closeMobileMenu = () => {
  mobileMenuOpen.value = false
}
</script>

<style lang="scss" scoped>
.main-layout {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.header {
  background: #fff;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  position: sticky;
  top: 0;
  z-index: 1000;

  .header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 70px;
  }

  .logo {
    font-size: 24px;
    font-weight: bold;
    color: #409EFF;

    a {
      color: inherit;
    }
  }

  .nav {
    display: flex;
    gap: 30px;

    a {
      color: #606266;
      font-size: 16px;
      transition: color 0.3s;
      position: relative;

      &:hover,
      &.router-link-exact-active {
        color: #409EFF;
      }

      &.router-link-exact-active::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        right: 0;
        height: 2px;
        background: #409EFF;
      }
    }
  }

  .mobile-menu-btn {
    display: none;
    font-size: 24px;
    cursor: pointer;
  }

  @media (max-width: 768px) {
    .nav {
      position: fixed;
      top: 70px;
      left: 0;
      right: 0;
      background: #fff;
      flex-direction: column;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transform: translateY(-100%);
      opacity: 0;
      transition: all 0.3s;
      pointer-events: none;

      &.active {
        transform: translateY(0);
        opacity: 1;
        pointer-events: all;
      }

      a {
        padding: 10px 0;
      }
    }

    .mobile-menu-btn {
      display: block;
    }
  }
}

.main-content {
  flex: 1;
  background: #f5f5f5;
}

.footer {
  background: #303133;
  color: #fff;
  padding: 30px 0;
  margin-top: 50px;

  .footer-content {
    text-align: center;

    p {
      margin: 5px 0;
      color: #909399;
    }
  }
}
</style>
