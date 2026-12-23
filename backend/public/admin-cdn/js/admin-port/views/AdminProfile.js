import "../chunks/rolldown-runtime-nwr4M8im.js";
import { _ as ElIcon, a as ElButton, i as ElCard, n as request, r as useUserStore, t as _plugin_vue_export_helper_default } from "../chunks/_plugin-vue_export-helper-CkwRyMb-.js";
import { n as ElFormItem, t as ElForm } from "../chunks/css-CKWfm2ft.js";
import { t as ElUpload } from "../chunks/css-BNGOZQXh.js";
import { t as ElAvatar } from "../chunks/css-B_o-SSao.js";
import { t as ElInput } from "../chunks/css-CXZO1euf.js";
import "../chunks/css-H3InDsRI.js";
import { createBlock, createElementBlock, createElementVNode, createTextVNode, createVNode, defineComponent, onMounted, openBlock, reactive, ref, unref, withCtx } from "vue";
import { ElMessage } from "element-plus";
import { Plus } from "@element-plus/icons-vue";
// admin/src/views/AdminProfile.vue?vue&type=script&setup=true&lang.ts
var _hoisted_1 = { class: "page" };
var _hoisted_2 = { class: "avatar-upload" };
var _hoisted_3 = {
	key: 1,
	class: "avatar-placeholder"
};
// admin/src/views/AdminProfile.vue
var AdminProfile_default = /*#__PURE__*/ _plugin_vue_export_helper_default(/* @__PURE__ */ defineComponent({
	__name: "AdminProfile",
	setup(__props) {
		const userStore = useUserStore();
		const formRef = ref();
		const passwordFormRef = ref();
		const submitting = ref(false);
		const passwordSubmitting = ref(false);
		const form = reactive({
			id: null,
			username: "",
			nickname: "",
			email: "",
			mobile: "",
			avatar: ""
		});
		const passwordForm = reactive({
			old_password: "",
			new_password: "",
			confirm_password: ""
		});
		const validateConfirmPassword = (rule, value, callback) => {
			if (value !== passwordForm.new_password) callback(/* @__PURE__ */ new Error("两次输入的密码不一致"));
			else callback();
		};
		const rules = { username: [{
			required: true,
			message: "请输入用户名",
			trigger: "blur"
		}] };
		const passwordRules = {
			old_password: [{
				required: true,
				message: "请输入原密码",
				trigger: "blur"
			}],
			new_password: [{
				required: true,
				message: "请输入新密码",
				trigger: "blur"
			}, {
				min: 6,
				message: "密码长度不能少于6位",
				trigger: "blur"
			}],
			confirm_password: [{
				required: true,
				message: "请再次输入新密码",
				trigger: "blur"
			}, {
				validator: validateConfirmPassword,
				trigger: "blur"
			}]
		};
		const loadProfile = async () => {
			try {
				const res = await request.get("/admin/profile");
				if (res.code === 0 || res.code === 200) Object.assign(form, res.data);
			} catch (error) {
				console.error(error);
			}
		};
		const handleAvatarChange = async (file) => {
			const isImage = file.raw.type.startsWith("image/");
			const isLt2M = file.raw.size / 1024 / 1024 < 2;
			if (!isImage) {
				ElMessage.error("只能上传图片文件！");
				return;
			}
			if (!isLt2M) {
				ElMessage.error("图片大小不能超过 2MB！");
				return;
			}
			try {
				const formData = new FormData();
				formData.append("file", file.raw);
				const res = await request.post("/upload/image", formData, { headers: { "Content-Type": "multipart/form-data" } });
				if (res.code === 200 || res.code === 0) {
					form.avatar = res.data.url;
					ElMessage.success("头像上传成功");
				} else ElMessage.error(res.message || "上传失败");
			} catch (error) {
				ElMessage.error(error.message || "上传失败，请重试");
			}
		};
		const handleSubmit = async () => {
			await formRef.value?.validate(async (valid) => {
				if (valid) {
					submitting.value = true;
					try {
						await request.post("/admin/edit/" + form.id, form);
						userStore.userInfo = {
							...userStore.userInfo,
							...form
						};
						ElMessage.success("保存成功");
					} catch (error) {
						console.error(error);
					} finally {
						submitting.value = false;
					}
				}
			});
		};
		const handlePasswordSubmit = async () => {
			await passwordFormRef.value?.validate(async (valid) => {
				if (valid) {
					passwordSubmitting.value = true;
					try {
						await request.post("/admin/password", {
							old_password: passwordForm.old_password,
							new_password: passwordForm.new_password
						});
						ElMessage.success("密码修改成功");
						passwordForm.old_password = "";
						passwordForm.new_password = "";
						passwordForm.confirm_password = "";
					} catch (error) {
						console.error(error);
					} finally {
						passwordSubmitting.value = false;
					}
				}
			});
		};
		onMounted(() => {
			loadProfile();
		});
		return (_ctx, _cache) => {
			const _component_el_input = ElInput;
			const _component_el_form_item = ElFormItem;
			const _component_el_avatar = ElAvatar;
			const _component_el_icon = ElIcon;
			const _component_el_upload = ElUpload;
			const _component_el_button = ElButton;
			const _component_el_form = ElForm;
			const _component_el_card = ElCard;
			return openBlock(), createElementBlock("div", _hoisted_1, [createVNode(_component_el_card, null, {
				header: withCtx(() => [..._cache[7] || (_cache[7] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "个人信息"), createElementVNode("span", { class: "card-desc" }, "查看和修改当前账户信息")])], -1)])]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: form,
					rules,
					ref_key: "formRef",
					ref: formRef,
					"label-width": "100px",
					style: { "max-width": "600px" }
				}, {
					default: withCtx(() => [
						createVNode(_component_el_form_item, {
							label: "用户名",
							prop: "username"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.username,
								"onUpdate:modelValue": _cache[0] || (_cache[0] = ($event) => form.username = $event),
								placeholder: "请输入用户名"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "昵称",
							prop: "nickname"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.nickname,
								"onUpdate:modelValue": _cache[1] || (_cache[1] = ($event) => form.nickname = $event),
								placeholder: "请输入昵称"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "邮箱",
							prop: "email"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.email,
								"onUpdate:modelValue": _cache[2] || (_cache[2] = ($event) => form.email = $event),
								placeholder: "请输入邮箱"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "手机号",
							prop: "mobile"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: form.mobile,
								"onUpdate:modelValue": _cache[3] || (_cache[3] = ($event) => form.mobile = $event),
								placeholder: "请输入手机号"
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, { label: "头像" }, {
							default: withCtx(() => [createElementVNode("div", _hoisted_2, [createVNode(_component_el_upload, {
								class: "avatar-uploader",
								action: "#",
								"auto-upload": false,
								"show-file-list": false,
								"on-change": handleAvatarChange
							}, {
								default: withCtx(() => [form.avatar ? (openBlock(), createBlock(_component_el_avatar, {
									key: 0,
									size: 80,
									src: form.avatar
								}, null, 8, ["src"])) : (openBlock(), createElementBlock("div", _hoisted_3, [createVNode(_component_el_icon, { class: "avatar-icon" }, {
									default: withCtx(() => [createVNode(unref(Plus))]),
									_: 1
								}), _cache[8] || (_cache[8] = createElementVNode("span", null, "上传头像", -1))]))]),
								_: 1
							})])]),
							_: 1
						}),
						createVNode(_component_el_form_item, null, {
							default: withCtx(() => [createVNode(_component_el_button, {
								type: "primary",
								onClick: handleSubmit,
								loading: submitting.value
							}, {
								default: withCtx(() => [..._cache[9] || (_cache[9] = [createTextVNode("保存修改", -1)])]),
								_: 1
							}, 8, ["loading"])]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			}), createVNode(_component_el_card, { style: { "margin-top": "20px" } }, {
				header: withCtx(() => [..._cache[10] || (_cache[10] = [createElementVNode("div", { class: "card-header" }, [createElementVNode("div", { class: "card-title-area" }, [createElementVNode("span", { class: "card-title" }, "修改密码"), createElementVNode("span", { class: "card-desc" }, "修改当前账户登录密码")])], -1)])]),
				default: withCtx(() => [createVNode(_component_el_form, {
					model: passwordForm,
					rules: passwordRules,
					ref_key: "passwordFormRef",
					ref: passwordFormRef,
					"label-width": "100px",
					style: { "max-width": "600px" }
				}, {
					default: withCtx(() => [
						createVNode(_component_el_form_item, {
							label: "原密码",
							prop: "old_password"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: passwordForm.old_password,
								"onUpdate:modelValue": _cache[4] || (_cache[4] = ($event) => passwordForm.old_password = $event),
								type: "password",
								placeholder: "请输入原密码",
								"show-password": ""
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "新密码",
							prop: "new_password"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: passwordForm.new_password,
								"onUpdate:modelValue": _cache[5] || (_cache[5] = ($event) => passwordForm.new_password = $event),
								type: "password",
								placeholder: "请输入新密码",
								"show-password": ""
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, {
							label: "确认密码",
							prop: "confirm_password"
						}, {
							default: withCtx(() => [createVNode(_component_el_input, {
								modelValue: passwordForm.confirm_password,
								"onUpdate:modelValue": _cache[6] || (_cache[6] = ($event) => passwordForm.confirm_password = $event),
								type: "password",
								placeholder: "请再次输入新密码",
								"show-password": ""
							}, null, 8, ["modelValue"])]),
							_: 1
						}),
						createVNode(_component_el_form_item, null, {
							default: withCtx(() => [createVNode(_component_el_button, {
								type: "primary",
								onClick: handlePasswordSubmit,
								loading: passwordSubmitting.value
							}, {
								default: withCtx(() => [..._cache[11] || (_cache[11] = [createTextVNode("修改密码", -1)])]),
								_: 1
							}, 8, ["loading"])]),
							_: 1
						})
					]),
					_: 1
				}, 8, ["model"])]),
				_: 1
			})]);
		};
	}
}), [["__scopeId", "data-v-554806b0"]]);
export { AdminProfile_default as default };
