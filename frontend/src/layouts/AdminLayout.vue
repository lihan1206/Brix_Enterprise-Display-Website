<template>
  <div class="admin-layout">
    <router-view v-if="$route.meta.noAuth" />
    <el-container v-else>
      <el-aside width="200px">
        <div class="logo">管理后台</div>
        <el-menu
          :default-active="$route.path"
          router
          background-color="#304156"
          text-color="#bfcbd9"
          active-text-color="#409EFF"
        >
          <el-menu-item index="/admin">
            <el-icon><HomeFilled /></el-icon>
            <span>控制台</span>
          </el-menu-item>
          <el-menu-item index="/admin/banners">
            <el-icon><Picture /></el-icon>
            <span>轮播图管理</span>
          </el-menu-item>
          <el-menu-item index="/admin/about">
            <el-icon><InfoFilled /></el-icon>
            <span>关于我们</span>
          </el-menu-item>
          <el-menu-item index="/admin/contact">
            <el-icon><Phone /></el-icon>
            <span>联系我们</span>
          </el-menu-item>
          <el-sub-menu index="products">
            <template #title>
              <el-icon><Box /></el-icon>
              <span>产品管理</span>
            </template>
            <el-menu-item index="/admin/product-categories">产品分类</el-menu-item>
            <el-menu-item index="/admin/products">产品列表</el-menu-item>
          </el-sub-menu>
          <el-sub-menu index="support">
            <template #title>
              <el-icon><Tools /></el-icon>
              <span>技术支持</span>
            </template>
            <el-menu-item index="/admin/support-categories">支持分类</el-menu-item>
            <el-menu-item index="/admin/support">支持列表</el-menu-item>
          </el-sub-menu>
          <el-sub-menu index="news">
            <template #title>
              <el-icon><Document /></el-icon>
              <span>新闻管理</span>
            </template>
            <el-menu-item index="/admin/news-categories">新闻分类</el-menu-item>
            <el-menu-item index="/admin/news">新闻列表</el-menu-item>
          </el-sub-menu>
        </el-menu>
      </el-aside>
      <el-container>
        <el-header>
          <div class="header-content">
            <span>{{ $route.meta.title }}</span>
            <el-dropdown @command="handleCommand">
              <span class="user-info">
                <el-icon><User /></el-icon>
                <span>管理员</span>
              </span>
              <template #dropdown>
                <el-dropdown-menu>
                  <el-dropdown-item command="logout">退出登录</el-dropdown-item>
                </el-dropdown-menu>
              </template>
            </el-dropdown>
          </div>
        </el-header>
        <el-main>
          <router-view />
        </el-main>
      </el-container>
    </el-container>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import {
  HomeFilled,
  Picture,
  InfoFilled,
  Phone,
  Box,
  Tools,
  Document,
  Setting,
  User
} from '@element-plus/icons-vue'

const router = useRouter()

const handleCommand = (command) => {
  if (command === 'logout') {
    localStorage.removeItem('admin_token')
    ElMessage.success('退出成功')
    router.push('/admin/login')
  }
}
</script>

<style lang="scss" scoped>
.admin-layout {
  height: 100vh;
}

.el-aside {
  background: #304156;
  overflow-x: hidden;

  .logo {
    height: 60px;
    line-height: 60px;
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    color: #fff;
    background: #1f2d3d;
  }
}

.el-header {
  background: #fff;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
  display: flex;
  align-items: center;

  .header-content {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;

    .user-info {
      display: flex;
      align-items: center;
      gap: 5px;
      cursor: pointer;

      &:hover {
        color: #409EFF;
      }
    }
  }
}

.el-main {
  background: #f0f2f5;
  padding: 20px;
}
</style>
