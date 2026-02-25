<template>
  <div class="support-page">
    <div class="container">
      <h1 class="page-title">技术支持</h1>
      <div class="support-list">
        <div v-for="item in supportList" :key="item.id" class="support-item card">
          <div class="support-thumb" v-if="item.image">
            <img :src="item.image" :alt="item.title" />
          </div>
          <h3>{{ item.title }}</h3>
          <p>{{ item.content.substring(0, 200) }}...</p>
          <router-link :to="{ name: 'SupportDetail', params: { id: item.id } }" class="btn btn-primary">查看详情</router-link>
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
import { getSupport } from '@/api'

const supportList = ref([])
const page = ref(1)
const pageSize = ref(10)
const total = ref(0)

const fetchData = async () => {
  try {
    const data = await getSupport({ page: page.value, pageSize: pageSize.value })
    supportList.value = data.list
    total.value = data.total
  } catch (error) {
    console.error('获取数据失败:', error)
  }
}

onMounted(() => {
  fetchData()
})
</script>

<style lang="scss" scoped>
.support-page {
  padding: 40px 0;
  min-height: calc(100vh - 200px);
}

.support-list {
  display: grid;
  gap: 20px;
  margin: 40px 0;
}

.support-item {
  padding: 30px;
  display: grid;
  grid-template-columns: 160px 1fr;
  gap: 20px;

  .support-thumb {
    width: 160px;
    height: 120px;
    overflow: hidden;
    border-radius: 8px;

    img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
  }

  h3 {
    font-size: 20px;
    color: #303133;
    margin-bottom: 15px;
    grid-column: 2 / 3;
  }

  p {
    color: #606266;
    line-height: 1.6;
    margin-bottom: 20px;
    grid-column: 2 / 3;
  }
}

.el-pagination {
  justify-content: center;
  margin-top: 30px;
}
</style>
