import { reactive, shallowRef } from "vue";
import { n as request } from "./_plugin-vue_export-helper-CkwRyMb-.js";
import { ElMessage, ElMessageBox } from "element-plus";
// admin/src/composables/useListPage.ts
/**
* 列表页面组合式函数
* 
* 封装列表页的通用逻辑：分页、搜索、加载、删除、批量删除
*/
function useListPage(options) {
	const { apiUrl, defaultSort, pageSize = 10 } = options;
	const tableData = shallowRef([]);
	const total = shallowRef(0);
	const loading = shallowRef(false);
	const moduleUninstalled = shallowRef(false);
	const queryForm = reactive({
		page: 1,
		limit: pageSize,
		keyword: "",
		...defaultSort ? { sort: defaultSort } : {}
	});
	const initialQueryForm = { ...queryForm };
	/**
	* 加载数据
	*/
	async function loadData() {
		loading.value = true;
		moduleUninstalled.value = false;
		try {
			const params = {
				page: queryForm.page,
				limit: queryForm.limit
			};
			if (queryForm.keyword) params.keyword = queryForm.keyword;
			for (const key of Object.keys(queryForm)) if (key !== "page" && key !== "limit" && key !== "keyword" && queryForm[key] !== "" && queryForm[key] !== void 0 && queryForm[key] !== null) params[key] = queryForm[key];
			const res = await request({
				url: apiUrl,
				method: "GET",
				params
			});
			if (res.code === 403 && res.data?.module) {
				moduleUninstalled.value = true;
				tableData.value = [];
				total.value = 0;
				return;
			}
			if (res.code === 200 || res.code === 0) {
				const data = res.data;
				tableData.value = data?.list || [];
				total.value = data?.total || 0;
				queryForm.page = data?.page || queryForm.page;
				queryForm.limit = data?.limit || queryForm.limit;
			}
		} catch {
			tableData.value = [];
			total.value = 0;
		} finally {
			loading.value = false;
		}
	}
	/**
	* 重置筛选条件
	*/
	function resetFilter() {
		Object.assign(queryForm, {
			...initialQueryForm,
			page: 1,
			limit: pageSize
		});
		loadData();
	}
	/**
	* 删除单条记录
	*/
	async function handleDelete(row, idField = "id") {
		try {
			await ElMessageBox.confirm("确定要删除该记录吗？", "提示", {
				confirmButtonText: "确定",
				cancelButtonText: "取消",
				type: "warning"
			});
			const res = await request({
				url: `${apiUrl}/delete`,
				method: "POST",
				data: { [idField]: row[idField] }
			});
			if (res.code === 200) {
				ElMessage.success("删除成功");
				loadData();
			} else ElMessage.error(res.message || "删除失败");
		} catch {}
	}
	/**
	* 批量删除记录
	*/
	async function handleBatchDelete(ids, idField = "id") {
		if (!ids.length) {
			ElMessage.warning("请选择要删除的记录");
			return;
		}
		try {
			await ElMessageBox.confirm(`确定要删除选中的 ${ids.length} 条记录吗？`, "提示", {
				confirmButtonText: "确定",
				cancelButtonText: "取消",
				type: "warning"
			});
			const res = await request({
				url: `${apiUrl}/batch-delete`,
				method: "POST",
				data: { ids }
			});
			if (res.code === 200) {
				ElMessage.success("批量删除成功");
				loadData();
			} else ElMessage.error(res.message || "批量删除失败");
		} catch {}
	}
	function handleSizeChange(size) {
		queryForm.limit = size;
		queryForm.page = 1;
		loadData();
	}
	function handleCurrentChange(page) {
		queryForm.page = page;
		loadData();
	}
	return {
		tableData,
		total,
		loading,
		queryForm,
		moduleUninstalled,
		loadData,
		resetFilter,
		handleDelete,
		handleBatchDelete,
		handleSizeChange,
		handleCurrentChange
	};
}
export { useListPage as t };
