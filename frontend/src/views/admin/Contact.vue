<template>
  <div class="contact-manage">
    <el-card>
      <template #header>
        <div class="card-header">
          <span>联系我们配置</span>
          <el-button type="primary" @click="handleSubmit">保存</el-button>
        </div>
      </template>
      
      <el-form :model="form" label-width="120px">
        <el-form-item label="公司名称">
          <el-input v-model="form.company_name" />
        </el-form-item>
        <el-form-item label="地址">
          <el-input v-model="form.address" />
        </el-form-item>
        <el-form-item label="电话">
          <el-input v-model="form.phone" />
        </el-form-item>
        <el-form-item label="邮箱">
          <el-input v-model="form.email" />
        </el-form-item>
        <el-form-item label="微信">
          <el-input v-model="form.wechat" />
        </el-form-item>
        <el-form-item label="QQ">
          <el-input v-model="form.qq" />
        </el-form-item>
        <el-form-item label="地图经度">
          <el-input v-model="form.map_lng" />
        </el-form-item>
        <el-form-item label="地图纬度">
          <el-input v-model="form.map_lat" />
        </el-form-item>
        <el-form-item label="工作时间">
          <el-input v-model="form.working_hours" />
        </el-form-item>
      </el-form>
    </el-card>
  </div>
</template>
<script setup>
import { reactive, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { getAdminContact, updateContact } from '@/api'

const form = reactive({
  id: null,
  company_name: '',
  address: '',
  phone: '',
  email: '',
  wechat: '',
  qq: '',
  map_lng: null,
  map_lat: null,
  working_hours: ''
})

const fetchData = async () => {
  try {
    const data = await getAdminContact()
    Object.assign(form, data || {})
  } catch (error) {
    ElMessage.error('获取数据失败')
  }
}

const handleSubmit = async () => {
  try {
    await updateContact(form.id || 0, form)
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
</style>
