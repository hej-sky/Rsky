/**
 * 模块配置页公共逻辑（admin-layui）
 *
 * 对齐 /admin/ 的 6 个模块配置页（tag / page / content / advert / friendlink / guestbook）：
 *   - 基本信息：模块名称、模块描述、作者、图标、排序（必填）
 *   - 前端访问配置：前端域名（覆盖项）+ 各模块自己的路径字段 + 预览 URL
 *   - 按钮：保存配置 / 重置
 *
 * 读取：GET  /{code}/getConfig  → module.json 原文（模块信息在顶层，覆盖项在 data.config）
 * 保存：POST /{code}/saveConfig → { name, description, author, icon, sort, frontend_domain, ...paths }
 * 全局兜底：前端域名留空时用「系统配置 → 前端访问」的全局 cms.frontend_domain
 *
 * 用法：
 *   RskyModuleConfig.render({
 *     code: 'tag',
 *     title: '标签管理模块配置',
 *     desc: '配置标签模块的基本信息和前端访问设置',
 *     defaults: { name: '标签管理', description: '全局自定义标签管理模块', author: 'RSKY', icon: 'PriceTag', sort: 30 },
 *     paths: [{ key: 'list_path', label: '列表页路径', placeholder: '请输入列表页路径，如 /tag/list/', def: '/tag/list/' }],
 *     previewRoute: 'module/tag/tag-list'
 *   })
 */
window.RskyModuleConfig = (function () {
  'use strict';

  /** 前端展示站基础路径（与 frontend 构建的 VITE_BASE_PATH 一致，SPA 部署在 /app/） */
  var FRONTEND_BASE_PATH = '/app';

  /** 普通对象/字符串转义，避免插入 DOM 时被当成 HTML */
  function esc(v) {
    return String(v == null ? '' : v)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  /**
   * 渲染模块配置页
   * @param {object} opts 见文件顶部说明
   */
  function render(opts) {
    var root = document.getElementById('configRoot');
    if (!root) return;

    var defaults = opts.defaults || {};
    var paths = opts.paths || [];
    var layer = layui.layer;
    var form = layui.form;
    var $ = layui.$;
    var request = RskyCMSAdmin.request;

    /** 全局 frontend_domain（留空时的兜底，来源「系统配置 → 前端访问」） */
    var globalDomain = '';
    /** 服务器返回的原始配置（重置用） */
    var original = null;
    /** 当前表单数据 */
    var model = {};

    /** 读取全局 frontend_domain（静默失败，未配置属正常情况） */
    function loadGlobalDomain() {
      return request.get('/config/getValue', { params: { key: 'frontend_domain', group: 'cms' } })
        .then(function (res) {
          var d = res && res.data;
          var v = (d && typeof d === 'object') ? d.value : d;
          globalDomain = typeof v === 'string' ? v.trim() : '';
        })
        .catch(function () { globalDomain = ''; });
    }

    /** 生效域名：模块覆盖 > 全局配置 > 当前站点 origin */
    function resolveDomain(override) {
      return String(override || '').trim() || globalDomain || window.location.origin;
    }

    /** 前台展示地址（与 /admin/ 的 appUrl 一致：域名 + /app/ + 路由） */
    function appUrl(route) {
      var base = resolveDomain(model.frontend_domain).replace(/\/+$/, '');
      return base + FRONTEND_BASE_PATH + '/' + String(route || '').replace(/^\//, '');
    }

    /** 域名输入框 placeholder：把当前全局值展示给管理员 */
    function domainPlaceholder() {
      return '留空使用全局配置：' + (globalDomain || '（请到「系统配置 → 前端访问」设置）');
    }

    /** 刷新预览地址（只读输入框） */
    function refreshPreview() {
      if (!opts.previewRoute) return;
      var el = document.getElementById('configPreview');
      if (el) el.value = appUrl(opts.previewRoute);
    }

    /* ---------- 构建表单 HTML ---------- */
    var html = '';
    html += '<form class="layui-form" lay-filter="configForm" style="padding: 20px; max-width: 760px;">';

    html += '<div class="layui-form-item"><div class="layui-form-mid" style="font-weight:600;color:#303133;padding-left:0!important;">基本信息</div></div>';

    html += '<div class="layui-form-item"><label class="layui-form-label">模块名称</label><div class="layui-input-block">'
      + '<input type="text" name="name" lay-verify="required" lay-reqtext="请输入模块名称" placeholder="请输入模块名称" autocomplete="off" class="layui-input"></div></div>';
    html += '<div class="layui-form-item"><label class="layui-form-label">模块描述</label><div class="layui-input-block">'
      + '<input type="text" name="description" lay-verify="required" lay-reqtext="请输入模块描述" placeholder="请输入模块描述" autocomplete="off" class="layui-input"></div></div>';
    html += '<div class="layui-form-item"><label class="layui-form-label">作者</label><div class="layui-input-block">'
      + '<input type="text" name="author" lay-verify="required" lay-reqtext="请输入作者" placeholder="请输入作者名称" autocomplete="off" class="layui-input"></div></div>';
    html += '<div class="layui-form-item"><label class="layui-form-label">图标</label><div class="layui-input-block">'
      + '<input type="text" name="icon" lay-verify="required" lay-reqtext="请输入图标名称" placeholder="请输入图标名称（Element Plus图标）" autocomplete="off" class="layui-input"></div></div>';
    html += '<div class="layui-form-item"><label class="layui-form-label">排序</label><div class="layui-input-block">'
      + '<input type="number" name="sort" lay-verify="required|number" lay-reqtext="请输入排序" placeholder="请输入排序数字" autocomplete="off" class="layui-input" style="max-width: 200px;"></div></div>';

    html += '<div class="layui-form-item" style="margin-top:24px;"><div class="layui-form-mid" style="font-weight:600;color:#303133;padding-left:0!important;">前端访问配置</div></div>';

    html += '<div class="layui-form-item"><label class="layui-form-label">前端域名（覆盖项）</label><div class="layui-input-block">'
      + '<input type="text" name="frontend_domain" id="configDomain" placeholder="" autocomplete="off" class="layui-input">'
      + '<div class="layui-word-aux" style="margin-top:4px;">留空则使用全局配置：<b id="configGlobalDomain">（未配置）</b></div></div></div>';

    paths.forEach(function (p) {
      html += '<div class="layui-form-item"><label class="layui-form-label">' + esc(p.label) + '</label><div class="layui-input-block">'
        + '<input type="text" name="' + esc(p.key) + '" placeholder="' + esc(p.placeholder || '') + '" autocomplete="off" class="layui-input"></div></div>';
    });

    if (opts.previewRoute) {
      html += '<div class="layui-form-item"><label class="layui-form-label">预览</label><div class="layui-input-block">'
        + '<input type="text" id="configPreview" readonly class="layui-input" style="background:#f5f7fa;color:#606266;" placeholder="预览生成的完整URL"></div></div>';
    }

    html += '<div class="layui-form-item" style="margin-top:20px;"><div class="layui-input-block">'
      + '<button class="layui-btn" lay-submit lay-filter="configSubmit"><i class="layui-icon layui-icon-ok"></i> 保存配置</button>'
      + '<button type="button" class="layui-btn layui-btn-primary" id="configReset"><i class="layui-icon layui-icon-refresh"></i> 重置</button>'
      + '</div></div>';

    html += '</form>';

    root.innerHTML =
      '<div id="configLoading" style="padding: 40px 0; text-align: center; color: #909399;">'
      + '<i class="layui-icon layui-icon-loading layui-anim layui-anim-rotate layui-anim-loop" style="font-size: 30px;"></i>'
      + '<p style="margin-top: 10px;">正在加载配置...</p></div>'
      + '<div id="configFormWrap" style="display:none;">' + html + '</div>';

    /** 把数据填进表单 */
    function applyForm(data) {
      var cfg = (data && data.config) || {};
      model = {
        name: (data && data.name) || defaults.name || '',
        description: (data && data.description) || defaults.description || '',
        author: (data && data.author) || defaults.author || '',
        icon: (data && data.icon) || defaults.icon || '',
        sort: (data && data.sort != null) ? data.sort : (defaults.sort != null ? defaults.sort : 0),
        frontend_domain: cfg.frontend_domain || ''
      };
      paths.forEach(function (p) {
        model[p.key] = cfg[p.key] || p.def || '';
      });
      form.val('configForm', model);
      form.render(null, 'configForm');
      refreshPreview();
    }

    /** 加载配置：全局域名 + 模块配置 */
    function loadConfig() {
      Promise.all([
        loadGlobalDomain(),
        request.get('/' + opts.code + '/getConfig')
      ]).then(function (arr) {
        var res = arr[1];
        original = res.data || {};
        document.getElementById('configLoading').style.display = 'none';
        document.getElementById('configFormWrap').style.display = 'block';
        document.getElementById('configGlobalDomain').textContent = globalDomain || '（未配置）';
        document.getElementById('configDomain').placeholder = domainPlaceholder();
        applyForm(original);
      }).catch(function (err) {
        document.getElementById('configLoading').innerHTML =
          '<i class="layui-icon layui-icon-close" style="font-size: 30px; color: #F56C6C;"></i>'
          + '<p style="margin-top: 10px; color: #F56C6C;">加载配置失败：' + esc(err && err.message || '未知错误') + '</p>';
      });
    }

    /* 需要先隐藏表单（加载完再显示） */
    function initForm() {
      loadConfig();
      form.on('submit(configSubmit)', function (data) {
        var field = data.field;
        field.sort = parseInt(field.sort, 10) || 0;
        request.post('/' + opts.code + '/saveConfig', field).then(function (res) {
          layer.msg('配置保存成功', { icon: 1 });
          var cfg = Object.assign({}, original.config || {});
          cfg.frontend_domain = field.frontend_domain;
          paths.forEach(function (p) { cfg[p.key] = field[p.key]; });
          original = Object.assign({}, field, { config: cfg });
        }).catch(function (err) {
          layer.msg(err && err.message || '保存失败', { icon: 2 });
        });
        return false;
      });

      $(document).on('input', '#configDomain', refreshPreview);
      $(document).on('click', '#configReset', function () {
        if (original) applyForm(original);
        form.render(null, 'configForm');
        layer.msg('已恢复为服务器配置', { icon: 1, time: 800 });
      });
    }

    if (typeof layui.use === 'function') {
      /* 页面脚本已在外层 layui.use 中调用 render，这里直接初始化 */
      initForm();
      form.render(null, 'configForm');
    }
  }

  return { render: render };
})();