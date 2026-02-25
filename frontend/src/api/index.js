import request from '@/utils/request'

// 公开接口
export const getBanners = () => request.get('/banners')
export const getAbout = () => request.get('/about')
export const getContact = () => request.get('/contact')
export const getProducts = (params) => request.get('/products', { params })
export const getProductDetail = (id) => request.get(`/products/${id}`)
export const getProductCategories = () => request.get('/product-categories')
export const getSupport = (params) => request.get('/support', { params })
export const getSupportDetail = (id) => request.get(`/support/${id}`)
export const getSupportCategories = () => request.get('/support-categories')
export const getNews = (params) => request.get('/news', { params })
export const getNewsDetail = (id) => request.get(`/news/${id}`)
export const getNewsCategories = () => request.get('/news-categories')
export const getSiteConfig = () => request.get('/site-config')

// 管理员接口
export const adminLogin = (data) => request.post('/admin/login', data)

// 轮播图管理
export const getAdminBanners = (params) => request.get('/admin/banners', { params })
export const addBanner = (data) => request.post('/admin/banners', data)
export const updateBanner = (id, data) => request.put(`/admin/banners/${id}`, data)
export const deleteBanner = (id) => request.delete(`/admin/banners/${id}`)

// 关于我们管理
export const getAdminAbout = (params) => request.get('/admin/about', { params })
export const addAbout = (data) => request.post('/admin/about', data)
export const updateAbout = (id, data) => request.put(`/admin/about/${id}`, data)
export const deleteAbout = (id) => request.delete(`/admin/about/${id}`)

// 联系我们管理
export const getAdminContact = () => request.get('/admin/contact')
export const updateContact = (id, data) => request.put(`/admin/contact/${id}`, data)

// 产品管理
export const getAdminProducts = (params) => request.get('/admin/products', { params })
export const addProduct = (data) => request.post('/admin/products', data)
export const updateProduct = (id, data) => request.put(`/admin/products/${id}`, data)
export const deleteProduct = (id) => request.delete(`/admin/products/${id}`)

// 产品分类管理
export const getAdminProductCategories = (params) => request.get('/admin/product-categories', { params })
export const addProductCategory = (data) => request.post('/admin/product-categories', data)
export const updateProductCategory = (id, data) => request.put(`/admin/product-categories/${id}`, data)
export const deleteProductCategory = (id) => request.delete(`/admin/product-categories/${id}`)

// 技术支持管理
export const getAdminSupport = (params) => request.get('/admin/support', { params })
export const addSupport = (data) => request.post('/admin/support', data)
export const updateSupport = (id, data) => request.put(`/admin/support/${id}`, data)
export const deleteSupport = (id) => request.delete(`/admin/support/${id}`)

// 技术支持分类管理
export const getAdminSupportCategories = (params) => request.get('/admin/support-categories', { params })
export const addSupportCategory = (data) => request.post('/admin/support-categories', data)
export const updateSupportCategory = (id, data) => request.put(`/admin/support-categories/${id}`, data)
export const deleteSupportCategory = (id) => request.delete(`/admin/support-categories/${id}`)

// 新闻管理
export const getAdminNews = (params) => request.get('/admin/news', { params })
export const addNews = (data) => request.post('/admin/news', data)
export const updateNews = (id, data) => request.put(`/admin/news/${id}`, data)
export const deleteNews = (id) => request.delete(`/admin/news/${id}`)

// 新闻分类管理
export const getAdminNewsCategories = (params) => request.get('/admin/news-categories', { params })
export const addNewsCategory = (data) => request.post('/admin/news-categories', data)
export const updateNewsCategory = (id, data) => request.put(`/admin/news-categories/${id}`, data)
export const deleteNewsCategory = (id) => request.delete(`/admin/news-categories/${id}`)

// 网站配置管理
export const getAdminSiteConfig = () => request.get('/admin/site-config')
export const updateSiteConfig = (data) => request.put('/admin/site-config', data)

// 文件上传
export const uploadFile = (file) => {
  const formData = new FormData()
  formData.append('file', file)
  return request.post('/admin/upload', formData, {
    headers: { 'Content-Type': 'multipart/form-data' }
  })
}
