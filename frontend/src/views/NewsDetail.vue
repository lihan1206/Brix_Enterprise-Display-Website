<template>
  <div class="news-detail-page">
    <div class="container">
      <div class="news-detail card" v-if="news">
        <div class="cover" v-if="news.image">
          <img :src="resolveImage(news.image)" :alt="news.title" @error="handleImgError" loading="lazy" decoding="async" />
        </div>
        <h1>{{ news.title }}</h1>
        <div class="news-meta">
          <span>作者：{{ news.author }}</span>
          <span>发布时间：{{ formatDate(news.created_at) }}</span>
          <span>浏览：{{ news.views }}</span>
        </div>
        <div class="news-content" v-html="news.content"></div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { getNewsDetail } from '@/api'

const route = useRoute()
const news = ref(null)

const resolveImage = (u) => {
  if (!u) return ''
  try {
    return new URL(u, window.location.origin).toString()
  } catch (e) {
    return u
  }
}

const handleImgError = (e) => {
  e.target.src = '/placeholder.svg'
}

const formatDate = (dateStr) => {
  return new Date(dateStr).toLocaleString('zh-CN')
}

onMounted(async () => {
  try {
    news.value = await getNewsDetail(route.params.id)
  } catch (error) {
    console.error('获取数据失败:', error)
  }
})
</script>

<style lang="scss" scoped>
.news-detail-page {
  padding: 40px 0;
  min-height: calc(100vh - 200px);
}

.news-detail {
  padding: 40px;

  .cover {
    margin: -40px -40px 20px -40px;
    height: 320px;
    overflow: hidden;

    img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
  }

  h1 {
    font-size: 32px;
    margin-bottom: 20px;
  }

  .news-meta {
    display: flex;
    gap: 20px;
    color: #909399;
    font-size: 14px;
    padding-bottom: 20px;
    margin-bottom: 30px;
    border-bottom: 1px solid #EBEEF5;
  }

  .news-content {
    color: #606266;
    line-height: 1.8;
    font-size: 16px;
    white-space: pre-wrap;
  }
}
</style>
