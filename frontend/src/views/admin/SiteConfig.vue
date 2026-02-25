<template>
  <div class="site-config-manage">
    <el-card>
      <template #header>
        <div class="card-header">
          <span>网站配置</span>
          <div class="actions">
            <el-button type="primary" @click="handleSubmit">保存</el-button>
          </div>
        </div>
      </template>

      <el-form :model="form" label-width="120px">
        <el-form-item label="站点名称">
          <el-input v-model="form.site_name" />
        </el-form-item>
        <el-form-item label="ICP备案号">
          <el-input v-model="form.icp" />
        </el-form-item>
        <el-form-item label="SEO 标题">
          <el-input v-model="form.seo_title" />
        </el-form-item>
        <el-form-item label="SEO 关键词">
          <el-input v-model="form.seo_keywords" />
        </el-form-item>
        <el-form-item label="SEO 描述">
          <el-input v-model="form.seo_description" type="textarea" :rows="3" />
        </el-form-item>

        <el-divider content-position="left">更多配置</el-divider>
        <div class="kv-list">
          <div v-for="(value, key) in extraKeys" :key="key" class="kv-item">
            <el-input v-model="extraKeys[key]" :placeholder="key" />
            <span class="kv-key">{{ key }}</span>
          </div>
        </div>
      </el-form>
    </el-card>
  </div>
</template>
<script setup>
import { reactive, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { getAdminSiteConfig, updateSiteConfig } from '@/api'

const form = reactive({
  site_name: '',
  icp: '',
  seo_title: '',
  seo_keywords: '',
  seo_description: ''
})

const extraKeys = reactive({})

const fetchData = async () => {
  try {
    const data = await getAdminSiteConfig()
    Object.assign(form, {
      site_name: data.site_name || '',
      icp: data.icp || '',
      seo_title: data.seo_title || '',
      seo_keywords: data.seo_keywords || '',
      seo_description: data.seo_description || ''
    })
    for (const k in data) {
      if (!(k in form)) {
        extraKeys[k] = data[k]
      }
    }
  } catch (error) {
    ElMessage.error('获取配置失败')
  }
}

const handleSubmit = async () => {
  try {
    const payload = { ...form, ...extraKeys }
    await updateSiteConfig(payload)
    ElMessage.success('保存成功')
  } catch (error) {
    ElMessage.error('保存失败')
  }
}

onMounted(() => {
  fetchData()
})
</script>
<style lang="scss" scoped>
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.kv-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.kv-item {
  display: grid;
  grid-template-columns: 1fr 200px;
  gap: 10px;
  align-items: center;
}
.kv-key {
  color: #909399;
}
</style>
