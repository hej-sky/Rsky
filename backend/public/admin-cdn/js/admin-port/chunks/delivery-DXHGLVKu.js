import { n as request } from "./_plugin-vue_export-helper-CkwRyMb-.js";
// admin/src/api/governance/delivery.ts
/**
* 质量门禁 API
*/
/**
* 执行质量门禁检查
*/
function executeQualityGate(data) {
	return request({
		url: "/governance/delivery/gate",
		method: "post",
		data
	});
}
/**
* 保存检查报告
*/
function saveQualityGateReport(data) {
	return request({
		url: "/governance/delivery/gate/save",
		method: "post",
		data
	});
}
/**
* 获取报告列表
*/
function getReportList(params) {
	return request({
		url: "/governance/delivery/reports",
		method: "get",
		params
	});
}
/**
* 获取报告详情
*/
function getReportDetail(id) {
	return request({
		url: `/governance/delivery/reports/${id}`,
		method: "get"
	});
}
/**
* 删除报告
*/
function deleteReport(id) {
	return request({
		url: `/governance/delivery/reports/delete/${id}`,
		method: "post"
	});
}
/**
* 基线对比
*/
function compareReport(id) {
	return request({
		url: `/governance/delivery/reports/${id}/compare`,
		method: "get"
	});
}
export { getReportList as a, getReportDetail as i, deleteReport as n, saveQualityGateReport as o, executeQualityGate as r, compareReport as t };
