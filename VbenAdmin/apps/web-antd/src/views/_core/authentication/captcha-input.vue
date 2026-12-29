<script setup lang="ts">
import { ref } from 'vue';

import { Input } from 'ant-design-vue';

import { getCaptchaUrl } from '#/api';

const modelValue = defineModel<string>();
const captchaUrl = ref(getCaptchaUrl());

function refresh() {
  captchaUrl.value = getCaptchaUrl();
}

defineExpose({ refresh });
</script>

<template>
  <div class="flex w-full items-center gap-2">
    <Input
      v-model:value="modelValue"
      autocomplete="off"
      class="flex-1"
      placeholder="请输入图形验证码"
      size="large"
    />
    <img
      alt="图形验证码"
      class="h-10 w-[112px] cursor-pointer select-none rounded border border-border"
      :src="captchaUrl"
      title="点击刷新验证码"
      @click="refresh"
    />
  </div>
</template>
