<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500">
    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 shadow-2xl w-full max-w-md border border-white/20">
      <h2 class="text-3xl font-bold text-white text-center mb-8">用户登录</h2>
      <a-form :model="formState" @finish="onFinish" layout="vertical">
        <a-form-item name="username" :rules="[{ required: true, message: '请输入用户名!' }]">
          <a-input v-model:value="formState.username" placeholder="用户名" size="large" class="glass-input" />
        </a-form-item>
        <a-form-item name="password" :rules="[{ required: true, message: '请输入密码!' }]">
          <a-input-password v-model:value="formState.password" placeholder="密码" size="large" class="glass-input" />
        </a-form-item>
        <a-form-item>
          <a-button type="primary" html-type="submit" block size="large" class="!bg-pink-500 !border-none hover:!bg-pink-600 shadow-lg">
            登录
          </a-button>
        </a-form-item>
        <div class="text-center">
          <router-link to="/register" class="text-white/80 hover:text-white transition">没有账号? 立即注册</router-link>
        </div>
      </a-form>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { message } from 'ant-design-vue';

const router = useRouter();
const formState = reactive({
  username: '',
  password: '',
});

const onFinish = async (values) => {
  try {
    const res = await axios.post('/api/login', values);
    if (res.data.token) {
        localStorage.setItem('token', res.data.token);
        localStorage.setItem('username', res.data.username || 'Admin');
        localStorage.setItem('api_secret', res.data.api_secret);
        message.success('登录成功');
        router.push('/dashboard');
    } else {
        message.warning('登录响应异常');
    }
  } catch (error) {
    message.error(error.response?.data?.error || '登录失败');
  }
};
</script>

<style scoped>
:deep(.glass-input .ant-input), 
:deep(.glass-input.ant-input),
:deep(.glass-input .ant-input-password-icon) {
  background-color: transparent !important;
  color: white !important;
}

:deep(.glass-input) {
    background-color: rgba(255, 255, 255, 0.2) !important;
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    border-radius: 8px;
    color: white !important;
}

:deep(.glass-input input) {
    background-color: transparent !important;
    color: white !important;
}

:deep(.glass-input .ant-input-suffix) {
    color: rgba(255, 255, 255, 0.7) !important; 
}

:deep(.ant-input::placeholder) {
  color: rgba(255, 255, 255, 0.7);
}
:deep(.ant-input-password-icon) {
    color: rgba(255, 255, 255, 0.7) !important;
}

/* Fix Autocomplete Background */
:deep(input:-webkit-autofill),
:deep(input:-webkit-autofill:hover), 
:deep(input:-webkit-autofill:focus), 
:deep(input:-webkit-autofill:active) {
    transition: background-color 5000s ease-in-out 0s;
    -webkit-text-fill-color: white !important;
}
</style>
