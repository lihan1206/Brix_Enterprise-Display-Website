<template>
  <div class="news-manage">
    <el-card>
      <template #header>
        <div class="card-header">
          <span>新闻管理</span>
          <div class="actions">
            <el-select v-model="filter.category_id" placeholder="选择分类" clearable style="width: 200px" @change="fetchData">
              <el-option v-for="c in categories" :key="c.id" :label="c.name" :value="c.id" />
            </el-select>
            <el-button type="primary" @click="handleAdd">发布新闻</el-button>
          </div>
        </div>
      </template>
      
      <el-table :data="list" border>
        <el-table-column prop="id" label="ID" width="80" />
        <el-table-column prop="image" label="封面" width="120">
          <template #default="{ row }">
            <el-image
              v-if="row.image"
              :src="resolveImage(row.image)"
              fit="cover"
              lazy
              style="width: 100px; height: 70px"
            >
              <template #error>
                <img src="/placeholder.svg" style="width: 100%; height: 100%; object-fit: cover;" />
              </template>
            </el-image>
          </template>
        </el-table-column>
        <el-table-column prop="title" label="标题" />
        <el-table-column prop="category_name" label="分类" width="140" />
        <el-table-column prop="summary" label="摘要" />
        <el-table-column prop="author" label="作者" width="120" />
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
        <el-form-item label="分类">
          <el-select v-model="form.category_id" placeholder="选择分类" style="width: 100%">
            <el-option v-for="c in categories" :key="c.id" :label="c.name" :value="c.id" />
          </el-select>
        </el-form-item>
        <el-form-item label="标题">
          <el-input v-model="form.title" />
        </el-form-item>
        <el-form-item label="摘要">
          <el-input v-model="form.summary" type="textarea" :rows="2" />
        </el-form-item>
        <el-form-item label="正文">
          <el-input v-model="form.content" type="textarea" :rows="6" />
        </el-form-item>
        <el-form-item label="封面">
          <div class="image-row">
            <el-image v-if="form.image" :src="resolveImage(form.image)" fit="cover" lazy style="width: 120px; height: 80px">
              <template #error>
                <img src="/placeholder.svg" style="width: 100%; height: 100%; object-fit: cover;" />
              </template>
            </el-image>
            <el-upload
              :http-request="doUpload"
              :show-file-list="false"
              accept="image/*"
            >
              <el-button>上传图片</el-button>
            </el-upload>
          </div>
        </el-form-item>
        <el-form-item label="作者">
          <el-input v-model="form.author" />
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
import { getAdminNews, addNews, updateNews, deleteNews, uploadFile, getAdminNewsCategories } from '@/api'

const resolveImage = (u) => {
  if (!u) return ''
  try {
    return new URL(u, window.location.origin).toString()
  } catch (e) {
    return u
  }
}

const categories = ref([])
const list = ref([])
const page = ref(1)
const pageSize = ref(10)
const total = ref(0)
const filter = reactive({ category_id: null })

const dialogVisible = ref(false)
const dialogTitle = ref('')
const form = reactive({
  id: null,
  category_id: null,
  title: '',
  summary: '',
  content: '',
  image: '',
  author: '',
  sort_order: 0,
  status: 1
})

const fetchCategories = async () => {
  const data = await getAdminNewsCategories({ page: 1, pageSize: 100 })
  categories.value = data.list
}

const fetchData = async () => {
  try {
    const query = { page: page.value, pageSize: pageSize.value }
    if (filter.category_id) query.category_id = filter.category_id
    const data = await getAdminNews(query)
    list.value = data.list
    total.value = data.total
  } catch (error) {
    ElMessage.error('获取数据失败')
  }
}

const handleAdd = () => {
  Object.assign(form, {
    id: null,
    category_id: categories.value[0]?.id || null,
    title: '',
    summary: '',
    content: '',
    image: '',
    author: '',
    sort_order: 0,
    status: 1
  })
  dialogTitle.value = '发布新闻'
  dialogVisible.value = true
}

const handleEdit = (row) => {
  Object.assign(form, row)
  dialogTitle.value = '编辑新闻'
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
      await updateNews(form.id, form)
      ElMessage.success('更新成功')
    } else {
      await addNews(form)
      ElMessage.success('发布成功')
    }
    dialogVisible.value = false
    fetchData()
  } catch (error) {
    ElMessage.error('操作失败')
  }
}

const handleDelete = async (id) => {
  try {
    await deleteNews(id)
    ElMessage.success('删除成功')
    fetchData()
  } catch (error) {
    ElMessage.error('删除失败')
  }
}

onMounted(() => {
  fetchCategories()
  fetchData()
})
</script>
<style lang="scss" scoped>
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.actions {
  display: flex;
  gap: 12px;
  align-items: center;
}
.image-row {
  display: flex;
  gap: 10px;
}
</style>
