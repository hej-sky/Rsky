<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\model\WechatAutoReply as WechatAutoReplyModel;
use app\service\ModuleService;
class WechatAutoReplyController extends \app\BaseController
{
    public function list()
    {
        $page = (int)request()->get('page', 1);
        $limit = (int)request()->get('limit', 10);
        $keyword = request()->get('keyword', '');
        $replyType = request()->get('reply_type', '');

        $query = WechatAutoReplyModel::order('id', 'desc');

        if (!empty($keyword)) {
            $query->where('keyword', $keyword);
        }
        if (!empty($replyType)) {
            $query->where('reply_type', $replyType);
        }

        $total = $query->count();
        $list = $query->page($page, $limit)->select();

        foreach ($list as &$item) {
            $item->match_type_text = $item->getMatchTypeTextAttr(null, $item->toArray());
            $item->reply_type_text = $item->getReplyTypeTextAttr(null, $item->toArray());
            $item->link_type_text = $item->getLinkTypeTextAttr(null, $item->toArray());
            
            if (!empty($item->link_type) && !empty($item->link_id)) {
                $item->linked_content = $item->getLinkedContent();
            }
        }

        return $this->success([
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'limit' => $limit
        ]);
    }

    public function all()
    {
        $list = WechatAutoReplyModel::where('status', 1)->order('id', 'asc')->select();
        return $this->success($list);
    }

    public function detail($id)
    {
        $model = $this->findModelOrFail(WechatAutoReplyModel::class, $id, '记录不存在');
        
        $data = $model->toArray();
        $data['match_type_text'] = $model->getMatchTypeTextAttr(null, $data);
        $data['reply_type_text'] = $model->getReplyTypeTextAttr(null, $data);
        $data['link_type_text'] = $model->getLinkTypeTextAttr(null, $data);
        
        if (!empty($model->link_type) && !empty($model->link_id)) {
            $data['linked_content'] = $model->getLinkedContent();
        }
        
        return $this->success($data);
    }

    public function add()
    {
        $data = request()->post();

        if (empty($data['keyword']) || empty($data['reply_type'])) {
            return $this->error('关键词和回复类型不能为空');
        }

        // 文本回复校验
        if ($data['reply_type'] === 'text' && empty($data['reply_content'])) {
            return $this->error('回复内容不能为空');
        }

        // 图片回复校验
        if ($data['reply_type'] === 'image' && empty($data['media_id'])) {
            return $this->error('请选择或上传图片');
        }

        // 图文回复校验
        if ($data['reply_type'] === 'news') {
            if (!empty($data['link_type'])) {
                if (!$this->validateLinkType($data['link_type'])) {
                    return $this->error('关联类型无效');
                }
                if (!empty($data['link_id']) && !$this->validateLinkExists($data['link_type'], $data['link_id'])) {
                    return $this->error('关联记录不存在');
                }
            } elseif (empty($data['reply_content'])) {
                // 无关联内容时，必须有自定义图文
                return $this->error('请添加自定义图文或选择关联内容');
            }
        }

        $exists = WechatAutoReplyModel::where('keyword', $data['keyword'])->find();
        if ($exists) {
            return $this->error('关键词已存在');
        }

        $model = WechatAutoReplyModel::create($data);
        return $this->success($model, '添加成功');
    }

    public function edit($id)
    {
        $model = $this->findModelOrFail(WechatAutoReplyModel::class, $id, '记录不存在');

        $data = request()->post();

        if (empty($data['keyword']) || empty($data['reply_type'])) {
            return $this->error('关键词和回复类型不能为空');
        }

        // 文本回复校验
        if ($data['reply_type'] === 'text' && empty($data['reply_content'])) {
            return $this->error('回复内容不能为空');
        }

        // 图片回复校验
        if ($data['reply_type'] === 'image' && empty($data['media_id'])) {
            return $this->error('请选择或上传图片');
        }

        // 图文回复校验
        if ($data['reply_type'] === 'news') {
            if (!empty($data['link_type'])) {
                if (!$this->validateLinkType($data['link_type'])) {
                    return $this->error('关联类型无效');
                }
                if (!empty($data['link_id']) && !$this->validateLinkExists($data['link_type'], $data['link_id'])) {
                    return $this->error('关联记录不存在');
                }
            } elseif (empty($data['reply_content'])) {
                return $this->error('请添加自定义图文或选择关联内容');
            }
        }

        $exists = WechatAutoReplyModel::where('keyword', $data['keyword'])->where('id', '<>', $id)->find();
        if ($exists) {
            return $this->error('关键词已存在');
        }

        $model->save($data);
        return $this->success($model, '编辑成功');
    }

    public function delete($id)
    {
        $model = $this->findModelOrFail(WechatAutoReplyModel::class, $id, '记录不存在');

        $model->delete();
        return $this->success(null, '删除成功');
    }

    public function match()
    {
        $keyword = request()->post('keyword', '');

        if (!$keyword) {
            return null;
        }

        $exactMatch = WechatAutoReplyModel::where('keyword', $keyword)->where('match_type', 0)->where('status', 1)->find();
        if ($exactMatch) {
            return $this->formatReply($exactMatch);
        }

        $fuzzyMatch = WechatAutoReplyModel::whereLike('keyword', '%' . $keyword . '%')->where('match_type', 1)->where('status', 1)->find();
        if ($fuzzyMatch) {
            return $this->formatReply($fuzzyMatch);
        }

        $default = WechatAutoReplyModel::where('keyword', 'default')->where('status', 1)->find();
        if ($default) {
            return $this->formatReply($default);
        }

        return null;
    }

    public function getAvailableModules()
    {
        $modules = [
            'content' => [
                'name' => '内容管理',
                'installed' => WechatAutoReplyModel::isModuleInstalled('content')
            ],
            'page' => [
                'name' => '单页管理',
                'installed' => WechatAutoReplyModel::isModuleInstalled('page')
            ],
            'nav' => [
                'name' => '导航管理',
                'installed' => true
            ]
        ];

        return $this->success($modules);
    }

    public function getContentList()
    {
        if (!WechatAutoReplyModel::isModuleInstalled('content')) {
            return $this->error('内容管理插件未安装');
        }

        try {
            $page = (int)request()->get('page', 1);
            $limit = (int)request()->get('limit', 20);
            $keyword = request()->get('keyword', '');

            $contentModel = '\\app\\modules\\content\\model\\Content';
            $query = $contentModel::order('id', 'desc');

            if (!empty($keyword)) {
                $query->whereLike('title', '%' . $keyword . '%');
            }

            $total = $query->count();
            $list = $query->page($page, $limit)->select();

            $result = [];
            foreach ($list as $item) {
                $result[] = [
                    'id' => $item->id,
                    'title' => $item->title ?? '',
                    'catid' => $item->catid ?? 0,
                    'status' => $item->status ?? 0
                ];
            }

            return $this->success([
                'list' => $result,
                'total' => $total,
                'page' => $page,
                'limit' => $limit
            ]);
        } catch (\Exception $e) {
            return $this->error('获取内容列表失败: ' . $e->getMessage());
        }
    }

    public function getPageList()
    {
        if (!WechatAutoReplyModel::isModuleInstalled('page')) {
            return $this->error('单页管理插件未安装');
        }

        try {
            $page = (int)request()->get('page', 1);
            $limit = (int)request()->get('limit', 20);
            $keyword = request()->get('keyword', '');

            $pageModel = '\\app\\modules\\page\\model\\Page';
            $query = $pageModel::order('id', 'desc');

            if (!empty($keyword)) {
                $query->whereLike('title', '%' . $keyword . '%');
            }

            $total = $query->count();
            $list = $query->page($page, $limit)->select();

            $result = [];
            foreach ($list as $item) {
                $result[] = [
                    'id' => $item->id,
                    'title' => $item->title ?? '',
                    'status' => $item->status ?? 0
                ];
            }

            return $this->success([
                'list' => $result,
                'total' => $total,
                'page' => $page,
                'limit' => $limit
            ]);
        } catch (\Exception $e) {
            return $this->error('获取单页列表失败: ' . $e->getMessage());
        }
    }

    public function getNavList()
    {
        try {
            $navModel = '\\app\\model\\Nav';
            $list = $navModel::where('display', 1)->order('catid', 'asc')->select();

            $result = [];
            foreach ($list as $item) {
                $result[] = [
                    'catid' => $item->catid,
                    'catname' => $item->catname ?? '',
                    'type' => $item->type ?? 0,
                    'url' => $item->url ?? '',
                    'parentid' => $item->parentid ?? 0
                ];
            }

            return $this->success($result);
        } catch (\Exception $e) {
            return $this->error('获取导航列表失败: ' . $e->getMessage());
        }
    }

    protected function formatReply(WechatAutoReplyModel $model): array
    {
        $reply = [
            'type' => $model->reply_type,
            'content' => $model->reply_content,
            'media_id' => $model->media_id
        ];

        if (!empty($model->link_type) && !empty($model->link_id)) {
            $reply['linked_content'] = $model->getLinkedContent();
        }

        return $reply;
    }

    protected function validateLinkType(string $linkType): bool
    {
        return in_array($linkType, ['content', 'page', 'nav']);
    }

    protected function validateLinkExists(string $linkType, int $linkId): bool
    {
        try {
            switch ($linkType) {
                case 'content':
                    if (!WechatAutoReplyModel::isModuleInstalled('content')) {
                        return false;
                    }
                    $contentModel = '\\app\\modules\\content\\model\\Content';
                    return $contentModel::where('id', $linkId)->count() > 0;
                case 'page':
                    if (!WechatAutoReplyModel::isModuleInstalled('page')) {
                        return false;
                    }
                    $pageModel = '\\app\\modules\\page\\model\\Page';
                    return $pageModel::where('id', $linkId)->count() > 0;
                case 'nav':
                    $navModel = '\\app\\model\\Nav';
                    return $navModel::where('catid', $linkId)->count() > 0;
                default:
                    return false;
            }
        } catch (\Exception $e) {
            return false;
        }
    }
}
