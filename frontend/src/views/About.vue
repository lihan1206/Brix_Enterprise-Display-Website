<template>
  <div class="about-page">
    <div class="container">
      <h1 class="page-title">关于我们</h1>
      <div class="about-content">
        <div v-for="item in aboutList" :key="item.id" class="about-item card">
          <div class="about-image" v-if="item.image">
            <img :src="item.image" :alt="item.title" />
          </div>
          <h2>{{ item.title }}</h2>
          <div class="content" v-html="item.content"></div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getAbout } from '@/api'

const aboutList = ref([])

const fetchData = async () => {
  try {
    aboutList.value = await getAbout()
  } catch (error) {
    console.error('获取数据失败:', error)
  }
}

onMounted(() => {
  fetchData()
})
</script>

<style lang="scss" scoped>
.about-page {
  padding: 40px 0;
  min-height: calc(100vh - 200px);
}

.about-content {
  display: flex;
  flex-direction: column;
  gap: 30px;
}

.about-item {
  padding: 40px;

  .about-image {
    height: 240px;
    overflow: hidden;
    border-radius: 8px;
    margin: -40px -40px 20px -40px;

    img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
  }

  h2 {
    font-size: 28px;
    color: #303133;
    margin-bottom: 20px;
  }

  .content {
    color: #606266;
    line-height: 1.8;
    font-size: 16px;
    white-space: pre-wrap;
  }
}
</style>
