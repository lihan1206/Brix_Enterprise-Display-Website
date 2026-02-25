import { defineStore } from 'pinia'
import { getSiteConfig } from '@/api'

export const useSiteStore = defineStore('site', {
  state: () => ({
    config: {}
  }),
  
  actions: {
    async fetchSiteConfig() {
      try {
        const data = await getSiteConfig()
        this.config = data
      } catch (error) {
        console.error('获取网站配置失败:', error)
      }
    }
  }
})
