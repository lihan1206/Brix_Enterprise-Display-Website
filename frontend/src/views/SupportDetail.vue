<template>
  <div class="support-detail-page">
    <div class="container">
      <div class="support-detail card" v-if="support">
        <div class="cover" v-if="support.image">
          <img :src="support.image" :alt="support.title" />
        </div>
        <h1>{{ support.title }}</h1>
        <div class="support-content" v-html="support.content"></div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { getSupportDetail } from '@/api'

const route = useRoute()
const support = ref(null)

onMounted(async () => {
  try {
    support.value = await getSupportDetail(route.params.id)
  } catch (error) {
    console.error('获取数据失败:', error)
  }
})
</script>

<style lang="scss" scoped>
.support-detail-page {
  padding: 40px 0;
  min-height: calc(100vh - 200px);
}

.support-detail {
  padding: 40px;

  .cover {
    margin: -40px -40px 20px -40px;
    overflow: hidden;
    aspect-ratio: 16 / 9;

    img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
  }

  h1 {
    font-size: 32px;
    margin-bottom: 30px;
  }

  @media (max-width: 768px) {
    .cover {
      aspect-ratio: 16 / 10;
    }
  }


  .support-content {
    color: #606266;
    line-height: 1.8;
    font-size: 16px;
    white-space: pre-wrap;
  }
}
</style>
