<script setup lang="ts">
import ModuleConfigPage from '../../components/ModuleConfigPage.vue';
import { MODULE_CONFIGS } from '../../configs';

const meta = MODULE_CONFIGS['/module/guestbook/config'];
</script>

<template>
  <ModuleConfigPage v-bind="meta" />
</template>
