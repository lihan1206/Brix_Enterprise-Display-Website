<template>
  <div class="home-page">
    <!-- 轮播图 -->
    <section class="banner-section">
      <el-carousel height="500px" v-if="banners.length">
        <el-carousel-item v-for="banner in banners" :key="banner.id">
          <div class="banner-item" :style="{ backgroundImage: `url(${banner.image})` }">
            <div class="banner-content">
              <h2>{{ banner.title }}</h2>
            </div>
          </div>
        </el-carousel-item>
      </el-carousel>
    </section>

    <!-- 公司简介 -->
    <section class="about-section">
      <div class="container">
        <h2 class="page-title">关于我们</h2>
        <div class="about-grid">
          <div v-for="item in aboutList.slice(0, 3)" :key="item.id" class="about-card card">
            <h3>{{ item.title }}</h3>
            <p>{{ item.content.substring(0, 150) }}...</p>
            <router-link to="/about" class="btn btn-primary">了解更多</router-link>
          </div>
        </div>
      </div>
    </section>

    <!-- 产品展示 -->
    <section class="products-section">
      <div class="container">
        <h2 class="page-title">产品中心</h2>
        <div class="products-grid">
          <div v-for="product in products" :key="product.id" class="product-card card">
            <div class="product-image">
              <img :src="product.image || '/placeholder.svg'" :alt="product.name">
            </div>
            <div class="product-info">
              <h3>{{ product.name }}</h3>
              <p>{{ product.description }}</p>
              <router-link :to="{ name: 'ProductDetail', params: { id: product.id } }" class="btn btn-default">查看详情</router-link>
            </div>
          </div>
        </div>
        <div class="text-center">
          <router-link :to="{ name: 'Products' }" class="btn btn-primary">查看更多产品</router-link>
        </div>
      </div>
    </section>

    <!-- 新闻动态 -->
    <section class="news-section">
      <div class="container">
        <h2 class="page-title">新闻动态</h2>
        <div class="news-list">
          <div v-for="item in newsList" :key="item.id" class="news-item card">
            <div class="news-date">{{ formatDate(item.created_at) }}</div>
            <h3>{{ item.title }}</h3>
            <p>{{ item.summary }}</p>
            <router-link :to="{ name: 'NewsDetail', params: { id: item.id } }">阅读更多 →</router-link>
          </div>
        </div>
        <div class="text-center">
          <router-link :to="{ name: 'News' }" class="btn btn-primary">查看更多新闻</router-link>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getBanners, getAbout, getProducts, getNews } from '@/api'

const banners = ref([])
const aboutList = ref([])
const products = ref([])
const newsList = ref([])

const fetchData = async () => {
  try {
    const [bannersData, aboutData, productsData, newsData] = await Promise.all([
      getBanners(),
      getAbout(),
      getProducts({ page: 1, pageSize: 6 }),
      getNews({ page: 1, pageSize: 3 })
    ])
    
    banners.value = bannersData
    aboutList.value = aboutData
    products.value = productsData.list
    newsList.value = newsData.list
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
.home-page {
  section {
    padding: 60px 0;
  }
}

.banner-section {
  .banner-item {
    height: 500px;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;

    &::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.3);
    }

    .banner-content {
      position: relative;
      z-index: 1;
      text-align: center;
      color: #fff;

      h2 {
        font-size: 48px;
        margin: 0;
      }
    }
  }
}

.about-section {
  background: #fff;

  .about-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 40px;
    align-items: stretch;
  }

  .about-card {
    text-align: center;
    padding: 30px;
    display: flex;
    flex-direction: column;
    height: 100%;

    h3 {
      font-size: 24px;
      margin-bottom: 15px;
      color: #303133;
    }

    p {
      color: #606266;
      line-height: 1.8;
      margin-bottom: 20px;
    }

    .btn {
      margin-top: auto;
      align-self: center;
    }
  }
}

.products-section {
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
      }
    }
  }
}

.news-section {
  background: #fff;

  .news-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    margin: 40px 0;
      align-items: stretch;
  }

  .news-item {
    padding: 30px;
    display: flex;
    flex-direction: column;
    gap: 10px;
      height: 100%;
      min-height: 220px;

    .news-date {
      color: #909399;
      font-size: 14px;
    }

    h3 {
      font-size: 20px;
      color: #303133;
      margin: 0;
    }

    p {
      color: #606266;
      line-height: 1.6;
      margin: 0;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    a {
      color: #409EFF;
      align-self: flex-start;
      margin-top: auto;

      &:hover {
        text-decoration: underline;
      }
    }
  }
}

.text-center {
  text-align: center;
  margin-top: 30px;
}

@media (max-width: 768px) {
  .banner-section .banner-item {
    height: 300px;

    .banner-content h2 {
      font-size: 32px;
    }
  }

  .about-grid,
  .products-grid {
    grid-template-columns: 1fr;
  }
  .news-list {
    grid-template-columns: 1fr;
  }
  .products-section .product-card {
    height: auto;
    min-height: 0;
  }
  .products-section .product-card .product-image {
    height: 160px;
  }
  .news-section .news-item {
    height: auto;
    min-height: 0;
  }
}
</style>
