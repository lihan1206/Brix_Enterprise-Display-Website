<template>
  <div class="about-manage">
    <el-card>
      <template #header>
        <div class="card-header">
          <span>关于我们管理</span>
          <el-button type="primary" @click="handleAdd">添加内容</el-button>
        </div>
      </template>
      
      <el-table :data="list" border>
        <el-table-column prop="id" label="ID" width="80" />
        <el-table-column prop="image" label="封面" width="120">
          <template #default="{ row }">
            <el-image v-if="row.image" :src="row.image" fit="cover" style="width: 100px; height: 70px" />
          </template>
        </el-table-column>
        <el-table-column prop="title" label="标题" />
        <el-table-column prop="sort_order" label="排序" width="100" />
        <el-table-column label="状态" width="100">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'danger'">
              {{ row.status === 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="220" fixed="right">
          <template #default="{ row }">
            <el-button size="small" @click="handleEdit(row)">编辑</el-button>
            <el-popconfirm title="确定删除吗？" @confirm="handleDelete(row.id)">
              <template #reference>
                <el-button size="small" type="danger">删除</el-button>
              </template>
            </el-popconfirm>
          </template>
        </el-table-column>
      </el-table>

      <el-pagination
        v-if="total > 0"
        v-model:current-page="page"
        :page-size="pageSize"
        :total="total"
        layout="total, prev, pager, next"
        @current-change="fetchData"
        style="margin-top: 20px; justify-content: center;"
      />
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="700px">
      <el-form :model="form" label-width="90px">
        <el-form-item label="标题">
          <el-input v-model="form.title" />
        </el-form-item>
        <el-form-item label="封面">
          <div class="image-row">
            <el-image v-if="form.image" :src="resolveImage(form.image)" fit="cover" style="width: 120px; height: 80px" />
            <el-upload
              :http-request="doUpload"
              :show-file-list="false"
              accept="image/*"
            >
              <el-button>上传图片</el-button>
            </el-upload>
          </div>
        </el-form-item>
        <el-form-item label="内容">
          <el-input v-model="form.content" type="textarea" :rows="8" />
        </el-form-item>
        <el-form-item label="排序">
          <el-input-number v-model="form.sort_order" :min="0" />
        </el-form-item>
        <el-form-item label="状态">
          <el-radio-group v-model="form.status">
            <el-radio :label="1">启用</el-radio>
            <el-radio :label="0">禁用</el-radio>
          </el-radio-group>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>
<script setup>
import { ref, reactive, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { getAdminAbout, addAbout, updateAbout, deleteAbout, uploadFile } from '@/api'

const resolveImage = (u) => {
  if (!u) return ''
  try {
    return new URL(u, window.location.origin).toString()
  } catch (e) {
    return u
  }
}

const list = ref([])
const page = ref(1)
const pageSize = ref(10)
const total = ref(0)

const dialogVisible = ref(false)
const dialogTitle = ref('')
const form = reactive({
  id: null,
  title: '',
  content: '',
  image: '',
  sort_order: 0,
  status: 1
})

const fetchData = async () => {
  try {
    const data = await getAdminAbout({ page: page.value, pageSize: pageSize.value })
    list.value = data.list
    total.value = data.total
  } catch (error) {
    ElMessage.error('获取数据失败')
  }
}

const handleAdd = () => {
  Object.assign(form, {
    id: null,
    title: '',
    content: '',
    image: '',
    sort_order: 0,
    status: 1
  })
  dialogTitle.value = '添加内容'
  dialogVisible.value = true
}

const handleEdit = (row) => {
  Object.assign(form, row)
  dialogTitle.value = '编辑内容'
  dialogVisible.value = true
}

const doUpload = async (options) => {
  try {
    const res = await uploadFile(options.file)
    form.image = res.url
    ElMessage.success('上传成功')
  } catch (e) {
    ElMessage.error('上传失败')
  }
}

const handleSubmit = async () => {
  try {
    if (form.id) {
      await updateAbout(form.id, form)
      ElMessage.success('更新成功')
    } else {
      await addAbout(form)
      ElMessage.success('添加成功')
    }
    dialogVisible.value = false
    fetchData()
  } catch (error) {
    ElMessage.error('操作失败')
  }
}

const handleDelete = async (id) => {
  try {
    await deleteAbout(id)
    ElMessage.success('删除成功')
    fetchData()
  } catch (error) {
    ElMessage.error('删除失败')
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
.image-row {
  display: flex;
  gap: 10px;
}
</style>
