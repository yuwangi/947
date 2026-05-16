<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 via-teal-500 to-green-500">
    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 shadow-2xl w-full max-w-md border border-white/20">
      <h2 class="text-3xl font-bold text-white text-center mb-8">账号注册</h2>
      <a-form :model="formState" @finish="onFinish" layout="vertical">
        <a-form-item name="username" :rules="[{ required: true, message: '请输入用户名!' }]">
          <a-input v-model:value="formState.username" placeholder="用户名" size="large" class="glass-input" />
        </a-form-item>
        <a-form-item name="password" :rules="[{ required: true, message: '请输入密码!' }]">
          <a-input-password v-model:value="formState.password" placeholder="密码" size="large" class="glass-input" />
        </a-form-item>
        <a-form-item>
          <a-button type="primary" html-type="submit" block size="large" class="!bg-teal-500 !border-none hover:!bg-teal-600 shadow-lg">
            注册
          </a-button>
        </a-form-item>
        <div class="text-center">
          <router-link to="/login" class="text-white/80 hover:text-white transition">已有账号? 立即登录</router-link>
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
    await axios.post('/api/register', values);
    message.success('注册成功，请登录');
    router.push('/login');
  } catch (error) {
    message.error(error.response?.data?.error || '注册失败');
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
