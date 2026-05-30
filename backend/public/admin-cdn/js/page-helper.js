window.RskyCMSAdmin = window.RskyCMSAdmin || {};

(function() {
  const { createApp, ref, reactive, onMounted } = Vue;
  const { ElMessage, ElMessageBox } = ElementPlus;

  /**
   * 初始化一个标准 CRUD 列表页面
   * @param {Object} config 配置项
   * @param {string} config.title - 页面标题
   * @param {string} config.listUrl - 列表查询 API 路径
   * @param {string} config.saveUrl - 保存 API 路径
   * @param {string} config.deleteUrl - 删除 API 路径
   * @param {string} [config.statusUrl] - 状态切换 API 路径（可选）
   * @param {Object} config.searchForm - 搜索表单初始字段
   * @param {Object} config.formData - 表单初始字段
   * @param {Object} config.rules - 表单校验规则
   * @param {Function} config.template - 返回模板字符串的函数
   * @param {Function} [config.extraSetup] - 额外的 setup 逻辑，接收 (ctx) 参数，返回额外数据
   * @param {boolean} [config.useIcons] - 是否注册全局图标（默认 true）
   */
  function initCrudPage(config) {
    const { store, request, layout } = RskyCMSAdmin;

    store.checkAuth();
    store.fetchUserInfo();

    layout.injectLayout().then(({ contentContainer }) => {
      createApp({
        template: config.template(),
        setup() {
          const loading = ref(false);
          const tableData = ref([]);
          const searchForm = reactive({ ...config.searchForm });
          const pagination = reactive({ page: 1, pageSize: 10, total: 0 });
          const dialogVisible = ref(false);
          const dialogTitle = ref('新增');
          const formRef = ref(null);
          const formData = reactive({ ...config.formData });

          const loadData = async () => {
            loading.value = true;
            try {
              const params = { page: pagination.page, pageSize: pagination.pageSize, ...searchForm };
              const res = await request.get(config.listUrl, { params });
              if (res.code === 0 || res.code === 200) {
                tableData.value = res.data.list || res.data.data || [];
                pagination.total = res.data.total || 0;
              }
            } catch (e) {
              ElMessage.error('加载数据失败');
            } finally {
              loading.value = false;
            }
          };

          const handleAdd = () => {
            dialogTitle.value = '新增' + (config.title || '');
            Object.assign(formData, { ...config.formData });
            dialogVisible.value = true;
          };

          const handleEdit = (row) => {
            dialogTitle.value = '编辑' + (config.title || '');
            Object.assign(formData, { ...config.formData, ...row });
            dialogVisible.value = true;
          };

          const resetForm = () => {
            if (formRef.value) formRef.value.resetFields();
          };

          const handleSubmit = async () => {
            if (!formRef.value) return;
            await formRef.value.validate(async (valid) => {
              if (!valid) return;
              try {
                const res = await request.post(config.saveUrl, { ...formData });
                if (res.code === 0 || res.code === 200) {
                  ElMessage.success('保存成功');
                  dialogVisible.value = false;
                  loadData();
                } else {
                  ElMessage.error(res.message || '保存失败');
                }
              } catch (e) {
                ElMessage.error('保存失败');
              }
            });
          };

          const handleDelete = async (row) => {
            try {
              const res = await request.post(config.deleteUrl, { id: row.id });
              if (res.code === 0 || res.code === 200) {
                ElMessage.success('删除成功');
                loadData();
              } else {
                ElMessage.error(res.message || '删除失败');
              }
            } catch (e) {
              ElMessage.error('删除失败');
            }
          };

          const handleStatus = async (row) => {
            if (!config.statusUrl) return;
            try {
              const newStatus = row.status === 1 ? 0 : 1;
              const res = await request.post(config.statusUrl, { id: row.id, status: newStatus });
              if (res.code === 0 || res.code === 200) {
                ElMessage.success('状态更新成功');
                loadData();
              } else {
                ElMessage.error(res.message || '状态更新失败');
              }
            } catch (e) {
              ElMessage.error('状态更新失败');
            }
          };

          const ctx = {
            loading, tableData, searchForm, pagination,
            dialogVisible, dialogTitle, formRef, formData,
            rules: config.rules || {},
            loadData, handleAdd, handleEdit, resetForm,
            handleSubmit, handleDelete, handleStatus
          };

          // 合并额外的 setup 数据
          if (config.extraSetup) {
            const extra = config.extraSetup(ctx);
            Object.assign(ctx, extra);
          }

          onMounted(() => { loadData(); });

          return ctx;
        }
      })
        .use(ElementPlus, { locale: RskyCMSAdmin.locale })
        .use(layout.registerGlobalIcons)
        .mount(contentContainer);
    });
  }

  /**
   * 初始化一个标准表单页面（非列表，如新增/编辑表单）
   */
  function initFormPage(config) {
    const { store, request, layout } = RskyCMSAdmin;

    store.checkAuth();
    store.fetchUserInfo();

    layout.injectLayout().then(({ contentContainer }) => {
      createApp({
        template: config.template(),
        setup() {
          const formRef = ref(null);
          const submitting = ref(false);
          const formData = reactive({ ...config.formData });

          const handleSubmit = async () => {
            if (!formRef.value) return;
            await formRef.value.validate(async (valid) => {
              if (!valid) return;
              submitting.value = true;
              try {
                const res = await request.post(config.saveUrl, { ...formData });
                if (res.code === 0 || res.code === 200) {
                  ElMessage.success(config.successMessage || '保存成功');
                  if (config.redirectUrl) {
                    window.location.href = config.redirectUrl;
                  }
                } else {
                  ElMessage.error(res.message || '保存失败');
                }
              } catch (e) {
                ElMessage.error('保存失败');
              } finally {
                submitting.value = false;
              }
            });
          };

          const goBack = () => {
            if (config.backUrl) window.location.href = config.backUrl;
          };

          const ctx = {
            formRef, submitting, formData,
            rules: config.rules || {},
            handleSubmit, goBack
          };

          if (config.extraSetup) {
            const extra = config.extraSetup(ctx);
            Object.assign(ctx, extra);
          }

          if (config.onMounted) {
            onMounted(() => { config.onMounted(ctx); });
          }

          return ctx;
        }
      })
        .use(ElementPlus, { locale: RskyCMSAdmin.locale })
        .use(layout.registerGlobalIcons)
        .mount(contentContainer);
    });
  }

  RskyCMSAdmin.pageHelper = {
    initCrudPage,
    initFormPage
  };
})();
