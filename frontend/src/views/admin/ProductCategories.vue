<template>
  <div class="product-categories-manage">
    <el-card>
      <template #header>
        <div class="card-header">
          <span>产品分类管理</span>
          <el-button type="primary" @click="handleAdd">添加分类</el-button>
        </div>
      </template>
      
      <el-table :data="list" border>
        <el-table-column prop="id" label="ID" width="80" />
        <el-table-column prop="name" label="名称" />
        <el-table-column prop="description" label="描述" />
        <el-table-column prop="sort_order" label="排序" width="100" />
        <el-table-column label="状态" width="100">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'danger'">
              {{ row.status === 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="180" fixed="right">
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

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="600px">
      <el-form :model="form" label-width="80px">
        <el-form-item label="名称">
          <el-input v-model="form.name" />
        </el-form-item>
        <el-form-item label="描述">
          <el-input v-model="form.description" type="textarea" :rows="3" />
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
  import { getAdminProductCategories, addProductCategory, updateProductCategory, deleteProductCategory } from '@/api'
  
  const list = ref([])
  const page = ref(1)
  const pageSize = ref(10)
  const total = ref(0)
  const dialogVisible = ref(false)
  const dialogTitle = ref('')
  const form = reactive({
    id: null,
    name: '',
    description: '',
    sort_order: 0,
    status: 1
  })
  
  const fetchData = async () => {
    try {
      const data = await getAdminProductCategories({ page: page.value, pageSize: pageSize.value })
      list.value = data.list
      total.value = data.total
    } catch (error) {
      ElMessage.error('获取数据失败')
    }
  }
  
  const handleAdd = () => {
    Object.assign(form, {
      id: null,
      name: '',
      description: '',
      sort_order: 0,
      status: 1
    })
    dialogTitle.value = '添加分类'
    dialogVisible.value = true
  }
  
  const handleEdit = (row) => {
    Object.assign(form, row)
    dialogTitle.value = '编辑分类'
    dialogVisible.value = true
  }
  
  const handleSubmit = async () => {
    try {
      if (form.id) {
        await updateProductCategory(form.id, form)
        ElMessage.success('更新成功')
      } else {
        await addProductCategory(form)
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
      await deleteProductCategory(id)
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
  </style>
