<template>
  <div class="product-detail-page">
    <div class="container">
      <div class="product-detail card" v-if="product">
        <div class="product-header">
          <div class="product-image">
            <img :src="product.image || '/placeholder.svg'" :alt="product.name">
          </div>
          <div class="product-info">
            <h1>{{ product.name }}</h1>
            <p class="category">分类：{{ product.category_name }}</p>
            <p class="description">{{ product.description }}</p>
            <p class="price" v-if="product.price">¥{{ product.price }}</p>
          </div>
        </div>
        <div class="product-content">
          <h2>产品详情</h2>
          <div v-html="product.content"></div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { getProductDetail } from '@/api'

const route = useRoute()
const product = ref(null)

onMounted(async () => {
  try {
    product.value = await getProductDetail(route.params.id)
  } catch (error) {
    console.error('获取数据失败:', error)
  }
})
</script>

<style lang="scss" scoped>
.product-detail-page {
  padding: 40px 0;
  min-height: calc(100vh - 200px);
}

.product-detail {
  padding: 40px;
}

.product-header {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 40px;
  margin-bottom: 40px;

  @media (max-width: 768px) {
    grid-template-columns: 1fr;
  }
}

.product-image img {
  width: 100%;
  border-radius: 8px;
}

.product-info {
  h1 {
    font-size: 32px;
    margin-bottom: 20px;
  }

  .category {
    color: #909399;
    margin-bottom: 15px;
  }

  .description {
    color: #606266;
    line-height: 1.8;
    margin-bottom: 20px;
  }

  .price {
    font-size: 28px;
    color: #F56C6C;
    font-weight: bold;
  }
}

.product-content {
  h2 {
    font-size: 24px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #EBEEF5;
  }

  div {
    color: #606266;
    line-height: 1.8;
    white-space: pre-wrap;
  }
}
</style>
