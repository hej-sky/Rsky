# 微信插件测试脚本集

本目录包含微信公众号插件的多种测试脚本，用于验证微信消息处理、自动回复、API 接口等功能。

## 文件分类

### 一、核心测试脚本（可独立运行）

| 文件 | 用途 | 运行方式 |
|------|------|---------|
| `test_wechat_reply_simulate.php` | **微信自动回复完整模拟测试**：覆盖 Tab 标签过滤、图片回复、自定义图文（单条/多条）、关联单页/内容回复、完整消息流程、关注回复图片/图文流程 | 需在 `backend/` 目录下运行：`php ../tool/wechat-tests/test_wechat_reply_simulate.php` |
| `test_wechat_message.php` | **微信消息加解密与路由跳转测试**（独立运行）：签名验证、AES 消息加解密、XML 消息解析（文本/图片/语音/视频/链接）、关注/扫码/菜单事件处理、消息类型识别、路由匹配验证 | 可在任意目录运行：`php test_wechat_message.php` |
| `test_wechat_reply_full.php` | **微信自动回复功能测试**：图片回复 media_id 验证、自定义图文回复（单条/多条 JSON）、关联单页图文回复 URL 验证 | 需在 `backend/` 目录下运行：`php ../tool/wechat-tests/test_wechat_reply_full.php` |

### 二、调试辅助脚本

| 文件 | 用途 | 运行方式 |
|------|------|---------|
| `test_api_80.php` | 快速 API 调试：登录获取 Token 后测试自动回复列表（subscribe/default/全部） | 需在 `backend/` 目录下运行 |
| `test_api_check.php` | 同上，API 检查脚本：登录 + 测试自动回复 API 接口 | 需在 `backend/` 目录下运行 |
| `test_check_data.php` | 数据库数据检查：列出所有微信自动回复记录，验证 keyword 过滤逻辑 | 需在 `backend/` 目录下运行 |
| `test_cleanup.php` | 测试数据清理：删除测试产生的重复记录 | 需在 `backend/` 目录下运行 |
| `test_wechat_reply_url.php` | 关注回复 URL 生成测试：验证关联单页/内容时生成的完整 URL 含域名+slug+前端路径 | 需在 `backend/` 目录下运行 |

## 运行方式

### 方式一：核心测试（推荐）

```bash
# 在项目根目录下运行
cd backend
php ../tool/wechat-tests/test_wechat_message.php
php ../tool/wechat-tests/test_wechat_reply_simulate.php
php ../tool/wechat-tests/test_wechat_reply_full.php
```

### 方式二：调试辅助脚本

调试脚本需要在 `backend/` 目录下运行（依赖 `vendor/autoload.php` 和 ThinkPHP 环境）：

```bash
cd backend
php ../tool/wechat-tests/test_api_check.php
php ../tool/wechat-tests/test_check_data.php
php ../tool/wechat-tests/test_cleanup.php
php ../tool/wechat-tests/test_wechat_reply_url.php
```

## 测试覆盖说明

### test_wechat_message.php 覆盖（30+ 测试用例）

| 测试分类 | 用例数 | 说明 |
|---------|--------|------|
| 签名验证 | 3 | 有效签名、无效签名、算法一致性 |
| AES 加解密 | 5 | 加解密往返、中文内容、XML 消息、Base64 编码、随机串 |
| XML 消息解析 | 5 | 文本、图片、语音、视频、链接消息 |
| 关注事件 | 3 | 基础关注、带场景值关注、字符串场景值 |
| 扫码事件 | 2 | 基础扫码、场景值提取 |
| 菜单事件 | 3 | CLICK、VIEW、EventKey 提取 |
| 消息类型识别 | 9 | 8 种标准类型 + 1 种未知类型 |
| 路由匹配 | 6 | 基础匹配、参数匹配、多参数、匹配顺序、不匹配、ThinkPHP 模拟 |

### test_wechat_reply_simulate.php 覆盖（9 大测试场景）

| 测试 | 说明 |
|------|------|
| Tab 标签过滤 | 关注回复/默认回复/关键词回复的 Tab 分类过滤 |
| 图片回复 | media_id 正确写入 XML，MsgType 为 image |
| 自定义图文（单条） | JSON 解析 + 图文 XML 生成 |
| 自定义图文（多条） | JSON 数组解析 + 多图文 XML 生成 |
| 关联单页回复 | URL 含协议+域名+前端路径+module/page/page-detail/+slug |
| 关联内容回复 | URL 含协议+域名+前端路径+module/content/content-detail/+slug |
| 完整消息流程 | 模拟微信关注事件 XML → 解析 → 查找回复 → 生成回复 |
| 关注回复（图片） | 关注回复设为图片类型的完整流程 |
| 关注回复（图文） | 关注回复设为图文关联单页的完整流程 |

## 环境要求

- PHP 8.2+
- 需要连接 MySQL 数据库（除 `test_wechat_message.php` 可独立运行外）
- 需在 `backend/` 目录下运行（依赖 `vendor/autoload.php`）
