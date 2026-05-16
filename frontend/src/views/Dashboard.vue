<template>
  <div class="min-h-screen bg-gray-50">
    <a-layout>
      <a-layout-header class="!bg-white !px-8 shadow-sm flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800 m-0">游戏数据仪表盘</h1>
        <div class="flex items-center gap-4">
          <span class="text-gray-600">欢迎, {{ username }}</span>
          <a-button type="primary" danger @click="logout">退出登录</a-button>
        </div>
      </a-layout-header>
      <a-layout-content class="p-8">
        
        <!-- API Secret Card -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl p-6 shadow-lg mb-8 text-white relative overflow-hidden">
          <div class="absolute top-0 right-0 p-4 opacity-10">
            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/></svg>
          </div>
          <h3 class="text-lg font-semibold mb-2 text-purple-100">你的 API 密钥 (Secret)</h3>
          <div class="flex items-center gap-4 bg-white/20 p-3 rounded-lg backdrop-blur-sm">
            <code class="font-mono text-xl flex-1">{{ apiSecret }}</code>
            <a-button type="dashed" ghost size="small" @click="copySecret">复制</a-button>
          </div>
          <p class="mt-2 text-sm text-purple-200">请将此密钥放入 POST 请求头的 <b>X-Api-Secret</b> 字段中</p>
        </div>

        <!-- Data Table -->
        <a-card title="最新接收的数据" :bordered="false" class="shadow-md rounded-xl">
          <template #extra>
             <a-button type="primary" @click="fetchData">刷新数据</a-button>
          </template>
          <a-table :dataSource="dataList" :columns="columns" rowKey="id" :loading="loading" :locale="{emptyText: '暂无数据'}">
             <template #bodyCell="{ column, record }">
                <template v-if="column.key === 'payload'">
                    <pre class="bg-gray-100 p-2 rounded text-xs overflow-x-auto max-w-lg">{{ JSON.stringify(record.payload, null, 2) }}</pre>
                </template>
                <template v-if="column.key === 'created_at'">
                    {{ new Date(record.created_at).toLocaleString() }}
                </template>
             </template>
          </a-table>
        </a-card>

      </a-layout-content>
    </a-layout>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { message } from 'ant-design-vue';

const router = useRouter();
const username = ref(localStorage.getItem('username') || '用户');
const apiSecret = ref(localStorage.getItem('api_secret') || '加载中...');
const dataList = ref([]);
const loading = ref(false);

const columns = [
  { title: 'ID', dataIndex: 'id', key: 'id', width: 80 },
  { title: '接收时间', dataIndex: 'created_at', key: 'created_at', width: 220 },
  { title: '数据内容 (Payload)', dataIndex: 'payload', key: 'payload' },
];

const logout = () => {
  localStorage.clear();
  router.push('/login');
};

const copySecret = () => {
  navigator.clipboard.writeText(apiSecret.value);
  message.success('已复制到剪贴板');
};

const fetchData = async () => {
  loading.value = true;
  try {
    const token = localStorage.getItem('token');
    if (!token) throw new Error("No token");
    
    const res = await axios.get('/api/data', {
      headers: { Authorization: `Bearer ${token}` }
    });
    dataList.value = res.data;
  } catch (error) {
    message.error('加载数据失败');
    if (error.response && error.response.status === 401) {
        logout();
    }
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  fetchData();
});
</script>
