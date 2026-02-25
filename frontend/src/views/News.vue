<template>
  <div class="news-page">
    <div class="container">
      <h1 class="page-title">新闻中心</h1>
      <div class="news-list">
        <div v-for="item in newsList" :key="item.id" class="news-item card">
          <div class="news-cover" v-if="item.image">
            <img :src="resolveImage(item.image)" :alt="item.title" @error="handleImgError" loading="lazy" decoding="async" width="160" height="120" />
          </div>
          <div class="news-content">
            <div class="news-date">{{ formatDate(item.created_at) }}</div>
            <div class="category" v-if="item.category_name">{{ item.category_name }}</div>
            <h3>{{ item.title }}</h3>
            <p>{{ item.summary }}</p>
            <router-link :to="{ name: 'NewsDetail', params: { id: item.id } }" class="read-more">阅读更多</router-link>
          </div>
        </div>
      </div>
      <el-pagination
        v-if="total > 0"
        v-model:current-page="page"
        :page-size="pageSize"
        :total="total"
        layout="prev, pager, next"
        @current-change="fetchData"
      />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getNews } from '@/api'

const newsList = ref([])
const page = ref(1)
const pageSize = ref(10)
const total = ref(0)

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

const fetchData = async () => {
  try {
    const data = await getNews({ page: page.value, pageSize: pageSize.value })
    newsList.value = data.list
    total.value = data.total
  } catch (error) {
    console.error('获取数据失败:', error)
  }
}

const formatDate = (dateStr) => {
  return new Date(dateStr).toLocaleDateString('zh-CN')
}

onMounted(() => {
  fetchData()
})
</script>

<style lang="scss" scoped>
.news-page {
  padding: 40px 0;
  min-height: calc(100vh - 200px);
}

.news-list {
  display: grid;
  gap: 20px;
  margin: 40px 0;
}

.news-item {
  padding: 30px;
  display: grid;
  grid-template-columns: 160px 1fr;
  gap: 20px;
}

.news-cover {
  width: 160px;
  height: 120px;
  overflow: hidden;
  border-radius: 8px;
}

.news-cover img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.news-content {
  padding: 0;
  display: flex;
  flex-direction: column;
}

.news-date {
  color: #909399;
  font-size: 14px;
  margin-bottom: 10px;
}

.category {
  display: inline-block;
  font-size: 12px;
  color: #409EFF;
  background: #ecf5ff;
  border: 1px solid #d9ecff;
  padding: 4px 10px;
  border-radius: 999px;
  margin-bottom: 10px;
}

h3 {
  font-size: 22px;
  color: #303133;
  margin-bottom: 12px;
}

p {
  color: #606266;
  line-height: 1.8;
  margin-bottom: 20px;
}

.read-more {
  margin-top: 8px;
  color: #409EFF;
  display: inline-flex;
  align-items: center;
  gap: 4px;
  font-size: 14px;
  font-weight: 500;
  background: transparent;
  border: 0;
  padding: 0;
}
.read-more:hover {
  text-decoration: underline;
}

@media (max-width: 768px) {
  .news-item {
    grid-template-columns: 1fr;
  }
  .news-cover {
    width: 100%;
    aspect-ratio: 16 / 10;
  }
}

.el-pagination {
  justify-content: center;
  margin-top: 30px;
}
</style>
