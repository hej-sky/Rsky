<template>
  <div class="product-list-page">
    <header class="header">
      <div class="header-content">
        <h1 class="logo" @click="$router.push('/')">
          <BrandLogo class="logo-icon" :size="30" :alt="siteName" />
          <span class="logo-text">{{ siteName }}</span>
        </h1>
        <nav class="nav">
          <router-link to="/">首页</router-link>
          <router-link to="/content">内容列表</router-link>
          <router-link to="/products">商品列表</router-link>
        </nav>
      </div>
    </header>
    
    <main class="main">
      <div class="breadcrumb-bar">
        <el-breadcrumb separator="/">
          <el-breadcrumb-item :to="{ path: '/' }">首页</el-breadcrumb-item>
          <el-breadcrumb-item>商品列表</el-breadcrumb-item>
        </el-breadcrumb>
      </div>
      
      <div v-loading="loading">
        <div class="product-header">
          <h2>商品列表</h2>
          <p class="product-desc">浏览我们精选的优质商品</p>
        </div>
        
        <!-- 搜索筛选 -->
        <el-card class="filter-card">
          <el-form :inline="true" :model="queryForm" class="filter-form">
            <el-form-item>
              <el-input 
                v-model="queryForm.keyword" 
                placeholder="搜索商品名称" 
                clearable 
                :prefix-icon="Search" 
                style="width: 280px"
                @keyup.enter="handleSearch"
              />
            </el-form-item>
            <el-form-item>
              <el-button type="primary" @click="handleSearch">
                <el-icon><Search /></el-icon>搜索
              </el-button>
              <el-button @click="handleReset">重置</el-button>
            </el-form-item>
          </el-form>
        </el-card>
        
        <!-- 商品网格 -->
        <div class="product-grid">
          <el-card 
            v-for="product in productList" 
            :key="product.id" 
            class="product-card"
            shadow="hover"
          >
            <div class="product-image-wrapper">
              <el-image 
                :src="product.image || appUrl('logo.svg')" 
                fit="cover" 
                class="product-image"
                :preview-src-list="[product.image]"
                preview-teleported
              />
            </div>
            <div class="product-info">
              <h3 class="product-name">{{ product.name }}</h3>
              <div class="product-price-box">
                <span class="price-current">¥{{ formatPrice(product.price) }}</span>
                <span v-if="product.original_price" class="price-original">
                  ¥{{ formatPrice(product.original_price) }}
                </span>
              </div>
              <div class="product-stock">库存: {{ product.stock || 0 }}</div>
              <el-button 
                type="primary" 
                class="add-cart-btn"
                @click="handleAddToCart(product)"
                :disabled="!product.stock || product.stock <= 0"
              >
                加入购物车
              </el-button>
            </div>
          </el-card>
          
          <el-empty 
            v-if="!loading && productList.length === 0" 
            description="暂无商品"
            class="empty-state"
          />
        </div>
        
        <!-- 分页 -->
        <div class="pagination-wrapper" v-if="total > 0">
          <el-pagination
            v-model:current-page="queryForm.page"
            v-model:page-size="queryForm.pageSize"
            :total="total"
            :page-sizes="[12, 24, 48]"
            layout="total, sizes, prev, pager, next, jumper"
            @current-change="loadProducts"
            @size-change="loadProducts"
            background
          />
        </div>
      </div>
    </main>
    
    <footer class="footer">
      <p>&copy; {{ new Date().getFullYear() }} {{ siteName }}</p>
    </footer>
  </div>
</template>

<script setup lang="ts">
import BrandLogo from '@/components/BrandLogo.vue'
import { appUrl } from '@/utils/publicUrl'
import { ref, reactive, onMounted } from 'vue'
import { Search } from '@element-plus/icons-vue'
import { ElMessage } from 'element-plus'
import request from '@/utils/request'

const siteName = ref('RskyCMS')
const loading = ref(false)
const productList = ref<any[]>([])
const total = ref(0)

const queryForm = reactive({
  page: 1,
  pageSize: 12,
  keyword: ''
})

// 格式化价格
const formatPrice = (price: number | string) => {
  const num = typeof price === 'string' ? parseFloat(price) : price
  return num ? num.toFixed(2) : '0.00'
}

// 加载商品列表
const loadProducts = async () => {
  loading.value = true
  try {
    const res = await request.get('/orderindex/products', {
      params: {
        page: queryForm.page,
        limit: queryForm.pageSize,
        keyword: queryForm.keyword
      }
    })
    
    if (res.code === 200) {
      productList.value = res.data?.list || res.data || []
      total.value = res.data?.total || 0
    }
  } catch (error: any) {
    console.error('加载商品列表失败:', error)
    ElMessage.error('加载商品列表失败')
    productList.value = []
  } finally {
    loading.value = false
  }
}

// 搜索
const handleSearch = () => {
  queryForm.page = 1
  loadProducts()
}

// 重置
const handleReset = () => {
  queryForm.keyword = ''
  queryForm.page = 1
  loadProducts()
}

// 加入购物车
// 修复(2026-12-17): 购物车尚未实现，移除虚假成功提示，改为明确告知，避免误导用户
const handleAddToCart = (_product: any) => {
  ElMessage.info('购物车功能暂未开放，如需购买请联系管理员')
}

onMounted(() => {
  loadProducts()
})
</script>

<style scoped>
.product-list-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background-color: #f5f7fa;
}

.header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 0 20px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
}

.header-content {
  max-width: 1200px;
  margin: 0 auto;
  height: 64px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo-icon {
  border-radius: 7px;
}

.logo {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin: 0;
  font-size: 24px;
  font-weight: 700;
  cursor: pointer;
}

.nav a {
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 15px;
  transition: all 0.2s ease;
}

.nav a:hover {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.15);
}

.main {
  flex: 1;
  max-width: 1200px;
  margin: 0 auto;
  padding: 24px 20px;
  width: 100%;
}

.breadcrumb-bar {
  margin-bottom: 20px;
}

.product-header {
  text-align: center;
  margin-bottom: 30px;
}

.product-header h2 {
  font-size: 28px;
  font-weight: 700;
  color: #303133;
  margin-bottom: 10px;
}

.product-desc {
  font-size: 16px;
  color: #909399;
  margin: 0;
}

.filter-card {
  margin-bottom: 24px;
}

.filter-form {
  display: flex;
  justify-content: center;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.product-card {
  transition: all 0.3s ease;
  cursor: pointer;
}

.product-card:hover {
  transform: translateY(-4px);
}

.product-image-wrapper {
  width: 100%;
  height: 240px;
  overflow: hidden;
  background: #f0f0f0;
}

.product-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.product-info {
  padding: 16px 0;
}

.product-name {
  font-size: 16px;
  font-weight: 600;
  color: #303133;
  margin-bottom: 12px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  line-height: 1.4;
  min-height: 44px;
}

.product-price-box {
  display: flex;
  align-items: baseline;
  gap: 8px;
  margin-bottom: 8px;
}

.price-current {
  font-size: 20px;
  color: #ff6b6b;
  font-weight: 600;
}

.price-original {
  font-size: 14px;
  color: #999;
  text-decoration: line-through;
}

.product-stock {
  font-size: 13px;
  color: #909399;
  margin-bottom: 12px;
}

.add-cart-btn {
  width: 100%;
}

.empty-state {
  grid-column: 1 / -1;
  padding: 60px 0;
}

.pagination-wrapper {
  display: flex;
  justify-content: center;
  padding: 20px 0;
}

.footer {
  background: #1a1a2e;
  color: rgba(255, 255, 255, 0.6);
  text-align: center;
  padding: 24px;
  margin-top: auto;
}

.footer p {
  margin: 0;
  font-size: 14px;
}

@media (max-width: 768px) {
  .product-grid {
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 12px;
  }
  
  .product-image-wrapper {
    height: 180px;
  }
  
  .product-name {
    font-size: 14px;
  }
  
  .price-current {
    font-size: 16px;
  }
}
</style>
