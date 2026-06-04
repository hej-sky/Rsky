<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;

/**
 * 微信模板消息控制器
 *
 * 提供微信模板消息的管理与发送功能，包括：
 * - 模板列表管理（本地模板配置）
 * - 模板消息发送与记录
 * - 行业设置与查询
 *
 * @package app\modules\wechat\backend\controller
 */
class WechatTemplateController extends \app\BaseController
{
    /**
     * 获取模板列表
     *
     * 从数据库 wechat_template 表查询本地模板配置
     *
     * 接收参数:
     * - page (可选): 页码，默认1
     * - limit (可选): 每页数量，默认20
     * - status (可选): 状态筛选 0=禁用 1=启用
     */
    public function list()
    {
        try {
            $page = (int) request()->get('page', 1);
            $limit = (int) request()->get('limit', 20);
            $status = request()->get('status', '');

            $query = Db::name('wechat_template');

            if ($status !== '') {
                $query->where('status', $status);
            }

            $total = $query->count();
            $list = $query->order('create_time', 'desc')
                ->page($page, $limit)
                ->select()
                ->toArray();

            return $this->success([
                'list' => $list,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
            ]);
        } catch (\Exception $e) {
            return $this->error('获取模板列表失败: ' . $e->getMessage());
        }
    }

    /**
     * 发送模板消息
     *
     * 接收参数:
     * - openid (必填): 用户openid
     * - template_id (必填): 模板ID
     * - data (必填): 模板数据，格式如下:
     *   {
     *     "first": {"value": "您好"},
     *     "keyword1": {"value": "订单号"},
     *     "keyword2": {"value": "金额"},
     *     "remark": {"value": "谢谢"}
     *   }
     * - url (可选): 点击跳转链接
     * - miniprogram_appid (可选): 小程序appid
     * - miniprogram_pagepath (可选): 小程序页面路径
     *
     * 发送成功后记录到 wechat_template_log 表
     */
    public function send()
    {
        try {
            $openid = request()->post('openid', '');
            $templateId = request()->post('template_id', '');
            $data = request()->post('data', []);
            $url = request()->post('url', '');
            $miniprogramAppid = request()->post('miniprogram_appid', '');
            $miniprogramPagepath = request()->post('miniprogram_pagepath', '');

            if (empty($openid)) {
                return $this->error('openid不能为空');
            }
            if (empty($templateId)) {
                return $this->error('template_id不能为空');
            }
            if (empty($data)) {
                return $this->error('模板数据不能为空');
            }

            // 构造小程序参数
            $miniprogram = [];
            if (!empty($miniprogramAppid)) {
                $miniprogram = [
                    'appid' => $miniprogramAppid,
                    'pagepath' => $miniprogramPagepath,
                ];
            }

            // 调用微信API发送模板消息
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->sendTemplateMessage($openid, $templateId, $data, $url, $miniprogram);

            // 记录发送日志
            $logData = [
                'openid' => $openid,
                'template_id' => $templateId,
                'data' => is_string($data) ? $data : json_encode($data, JSON_UNESCAPED_UNICODE),
                'url' => $url,
                'msgid' => $result['data']['msgid'] ?? '',
                'status' => $result['errcode'] === 0 ? 1 : 0,
                'error' => $result['errcode'] !== 0 ? ($result['errmsg'] ?? '') : '',
                'create_time' => date('Y-m-d H:i:s'),
            ];

            Db::name('wechat_template_log')->insert($logData);

            if ($result['errcode'] !== 0) {
                return $this->error('发送失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success($result['data'] ?? [], '模板消息发送成功');
        } catch (\Exception $e) {
            return $this->error('发送模板消息异常: ' . $e->getMessage());
        }
    }

    /**
     * 获取发送记录
     *
     * 从 wechat_template_log 表查询模板消息发送历史
     *
     * 接收参数:
     * - page (可选): 页码，默认1
     * - limit (可选): 每页数量，默认20
     * - openid (可选): 按用户openid筛选
     * - template_id (可选): 按模板ID筛选
     * - status (可选): 状态筛选 0=失败 1=成功
     */
    public function sendLog()
    {
        try {
            $page = (int) request()->get('page', 1);
            $limit = (int) request()->get('limit', 20);
            $openid = request()->get('openid', '');
            $templateId = request()->get('template_id', '');
            $status = request()->get('status', '');

            $query = Db::name('wechat_template_log');

            if ($openid) {
                $query->where('openid', $openid);
            }
            if ($templateId) {
                $query->where('template_id', $templateId);
            }
            if ($status !== '') {
                $query->where('status', $status);
            }

            $total = $query->count();
            $list = $query->order('create_time', 'desc')
                ->page($page, $limit)
                ->select()
                ->toArray();

            return $this->success([
                'list' => $list,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
            ]);
        } catch (\Exception $e) {
            return $this->error('获取发送记录失败: ' . $e->getMessage());
        }
    }

    /**
     * 添加本地模板配置
     *
     * 接收参数:
     * - template_id (必填): 微信模板ID
     * - title (必填): 模板标题
     * - content (可选): 模板内容说明
     * - example (可选): 使用示例
     * - status (可选): 状态 0=禁用 1=启用，默认1
     */
    public function add()
    {
        try {
            $templateId = request()->post('template_id', '');
            $title = request()->post('title', '');
            $content = request()->post('content', '');
            $example = request()->post('example', '');
            $status = request()->post('status', 1);

            if (empty($templateId)) {
                return $this->error('template_id不能为空');
            }
            if (empty($title)) {
                return $this->error('模板标题不能为空');
            }

            // 检查是否已存在
            $exists = Db::name('wechat_template')
                ->where('template_id', $templateId)
                ->find();
            if ($exists) {
                return $this->error('该模板ID已存在');
            }

            $data = [
                'template_id' => $templateId,
                'title' => $title,
                'content' => $content,
                'example' => $example,
                'status' => $status,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ];

            $id = Db::name('wechat_template')->insertGetId($data);

            return $this->success(['id' => $id], '添加成功');
        } catch (\Exception $e) {
            return $this->error('添加模板配置异常: ' . $e->getMessage());
        }
    }

    /**
     * 编辑模板配置
     *
     * 接收参数:
     * - id (必填): 模板配置ID
     * - template_id (可选): 微信模板ID
     * - title (可选): 模板标题
     * - content (可选): 模板内容说明
     * - example (可选): 使用示例
     * - status (可选): 状态 0=禁用 1=启用
     */
    public function edit()
    {
        try {
            $id = request()->post('id', 0);

            if (empty($id)) {
                return $this->error('模板ID不能为空');
            }

            // 检查是否存在
            $template = Db::name('wechat_template')->where('id', $id)->find();
            if (!$template) {
                return $this->error('模板配置不存在');
            }

            $data = [];
            $templateId = request()->post('template_id', '');
            $title = request()->post('title', '');
            $content = request()->post('content', '');
            $example = request()->post('example', '');
            $status = request()->post('status', '');

            if ($templateId !== '') {
                // 如果修改了template_id，检查是否与其他记录冲突
                $exists = Db::name('wechat_template')
                    ->where('template_id', $templateId)
                    ->where('id', '<>', $id)
                    ->find();
                if ($exists) {
                    return $this->error('该模板ID已被其他配置使用');
                }
                $data['template_id'] = $templateId;
            }
            if ($title !== '') {
                $data['title'] = $title;
            }
            if ($content !== '') {
                $data['content'] = $content;
            }
            if ($example !== '') {
                $data['example'] = $example;
            }
            if ($status !== '') {
                $data['status'] = $status;
            }

            if (empty($data)) {
                return $this->error('没有需要更新的字段');
            }

            $data['update_time'] = date('Y-m-d H:i:s');

            Db::name('wechat_template')->where('id', $id)->update($data);

            return $this->success(null, '编辑成功');
        } catch (\Exception $e) {
            return $this->error('编辑模板配置异常: ' . $e->getMessage());
        }
    }

    /**
     * 删除模板配置
     *
     * 接收参数:
     * - id (必填): 模板配置ID
     */
    public function delete()
    {
        try {
            $id = request()->post('id', 0);

            if (empty($id)) {
                return $this->error('模板ID不能为空');
            }

            // 检查是否存在
            $template = Db::name('wechat_template')->where('id', $id)->find();
            if (!$template) {
                return $this->error('模板配置不存在');
            }

            Db::name('wechat_template')->where('id', $id)->delete();

            return $this->success(null, '删除成功');
        } catch (\Exception $e) {
            return $this->error('删除模板配置异常: ' . $e->getMessage());
        }
    }

    /**
     * 获取公众号所属行业
     *
     * 调用微信API获取当前公众号设置的行业信息
     */
    public function getIndustry()
    {
        try {
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getIndustry();

            if ($result['errcode'] !== 0) {
                return $this->error('获取行业信息失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success($result['data'] ?? [], '获取成功');
        } catch (\Exception $e) {
            return $this->error('获取行业信息异常: ' . $e->getMessage());
        }
    }

    /**
     * 设置公众号所属行业
     *
     * 接收参数:
     * - industry_id1 (必填): 主营行业代码
     * - industry_id2 (必填): 副营行业代码
     *
     * 注意：每月只能修改一次行业
     */
    public function setIndustry()
    {
        try {
            $industryId1 = request()->post('industry_id1', '');
            $industryId2 = request()->post('industry_id2', '');

            if ($industryId1 === '' || $industryId2 === '') {
                return $this->error('主营行业和副营行业代码不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->setIndustry((int) $industryId1, (int) $industryId2);

            if ($result['errcode'] !== 0) {
                return $this->error('设置行业失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success($result['data'] ?? [], '行业设置成功');
        } catch (\Exception $e) {
            return $this->error('设置行业异常: ' . $e->getMessage());
        }
    }
}
