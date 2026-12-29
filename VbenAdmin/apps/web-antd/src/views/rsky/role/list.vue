<script setup lang="ts">
import CrudPage from '../components/CrudPage.vue';
import { PAGE_CONFIGS } from '../configs';

const config = PAGE_CONFIGS['/role/list'];
</script>

<template>
  <CrudPage v-if="config" :config="config" />
</template>
