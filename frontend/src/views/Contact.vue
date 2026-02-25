<template>
  <div class="contact-page">
    <div class="container">
      <h1 class="page-title">联系我们</h1>
      <div class="contact-content card" v-if="contact">
        <el-descriptions :column="1" border>
          <el-descriptions-item label="公司名称">{{ contact.company_name }}</el-descriptions-item>
          <el-descriptions-item label="联系地址">{{ contact.address }}</el-descriptions-item>
          <el-descriptions-item label="联系电话">{{ contact.phone }}</el-descriptions-item>
          <el-descriptions-item label="电子邮箱">{{ contact.email }}</el-descriptions-item>
          <el-descriptions-item label="微信号">{{ contact.wechat }}</el-descriptions-item>
          <el-descriptions-item label="QQ号">{{ contact.qq }}</el-descriptions-item>
          <el-descriptions-item label="工作时间">{{ contact.working_hours }}</el-descriptions-item>
        </el-descriptions>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getContact } from '@/api'

const contact = ref(null)

onMounted(async () => {
  try {
    contact.value = await getContact()
  } catch (error) {
    console.error('获取数据失败:', error)
  }
})
</script>

<style lang="scss" scoped>
.contact-page {
  padding: 40px 0;
  min-height: calc(100vh - 200px);
}

.contact-content {
  padding: 40px;
}
</style>
