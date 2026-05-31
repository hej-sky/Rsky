<?php

namespace app\modules\wechat\model;

use app\model\Module as ModuleModel;
use think\Model;

class WechatAutoReply extends Model
{
    protected $name = 'wechat_auto_reply';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    public function getReplyTypeTextAttr($value, $data)
    {
        $types = [
            'text' => '文本',
            'image' => '图片',
            'news' => '图文'
        ];
        return $types[$data['reply_type']] ?? '未知';
    }

    public function getMatchTypeTextAttr($value, $data)
    {
        $types = [0 => '精确匹配', 1 => '模糊匹配'];
        return $types[$data['match_type']] ?? '未知';
    }

    public function getLinkTypeTextAttr($value, $data)
    {
        $types = [
            'content' => '内容详情',
            'page' => '单页内容',
            'nav' => '导航路径'
        ];
        return $types[$data['link_type'] ?? ''] ?? '未关联';
    }

    public static function isModuleInstalled(string $code): bool
    {
        $module = ModuleModel::getByCode($code);
        return $module && $module->is_installed == 1;
    }

    public function getLinkedContent(): ?array
    {
        if (empty($this->link_type) || empty($this->link_id)) {
            return null;
        }

        switch ($this->link_type) {
            case 'content':
                return $this->getLinkedContentDetail();
            case 'page':
                return $this->getLinkedPageDetail();
            case 'nav':
                return $this->getLinkedNavDetail();
            default:
                return null;
        }
    }

    protected function getLinkedContentDetail(): ?array
    {
        if (!self::isModuleInstalled('content')) {
            return null;
        }

        try {
            $contentModel = '\\app\\modules\\content\\model\\Content';
            $content = $contentModel::where('id', $this->link_id)->find();
            if (!$content) {
                return null;
            }

            return [
                'type' => 'content',
                'id' => $content->id,
                'title' => $content->title ?? '',
                'catid' => $content->catid ?? 0,
                'thumb' => $content->thumb ?? $content->image ?? '',
                'url' => '/content/detail/' . $content->id
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    protected function getLinkedPageDetail(): ?array
    {
        if (!self::isModuleInstalled('page')) {
            return null;
        }

        try {
            $pageModel = '\\app\\modules\\page\\model\\Page';
            $page = $pageModel::where('id', $this->link_id)->find();
            if (!$page) {
                return null;
            }

            return [
                'type' => 'page',
                'id' => $page->id,
                'title' => $page->title ?? '',
                'thumb' => $page->thumb ?? $page->image ?? '',
                'url' => '/page/detail/' . $page->id
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    protected function getLinkedNavDetail(): ?array
    {
        try {
            $navModel = '\\app\\model\\Nav';
            $nav = $navModel::find($this->link_id);
            if (!$nav) {
                return null;
            }

            return [
                'type' => 'nav',
                'id' => $nav->catid,
                'title' => $nav->catname ?? '',
                'thumb' => '',
                'url' => $nav->url ?? ''
            ];
        } catch (\Exception $e) {
            return null;
        }
    }
}
