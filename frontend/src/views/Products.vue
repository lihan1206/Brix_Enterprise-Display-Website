<template>
  <div class="products-page">
    <div class="container">
      <h1 class="page-title">产品中心</h1>
      <div class="products-grid">
        <div v-for="product in products" :key="product.id" class="product-card card">
          <div class="product-image">
            <img :src="product.image || '/placeholder.svg'" :alt="product.name">
          </div>
          <div class="product-info">
            <h3>{{ product.name }}</h3>
            <p>{{ product.description }}</p>
            <router-link :to="{ name: 'ProductDetail', params: { id: product.id } }" class="btn btn-primary">查看详情</router-link>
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
import { getProducts } from '@/api'

const products = ref([])
const page = ref(1)
const pageSize = ref(12)
const total = ref(0)

const fetchData = async () => {
  try {
    const data = await getProducts({ page: page.value, pageSize: pageSize.value })
    products.value = data.list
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
.products-page {
  padding: 40px 0;
  min-height: calc(100vh - 200px);
}

.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 30px;
  margin: 40px 0;
  align-items: stretch;
}

.product-card {
  overflow: hidden;
  display: flex;
  flex-direction: column;
  height: 100%;
  min-height: 360px;

  .product-image {
    height: 200px;
    overflow: hidden;

    img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s;
    }
  }

  &:hover .product-image img {
    transform: scale(1.1);
  }

  .product-info {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex: 1;

    h3 {
      font-size: 18px;
      margin-bottom: 10px;
      color: #303133;
    }

    p {
      color: #909399;
      font-size: 14px;
      margin-bottom: 15px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .btn {
      margin-top: auto;
      align-self: flex-start;
    }
  }
}

.el-pagination {
  justify-content: center;
  margin-top: 30px;
}
</style>
