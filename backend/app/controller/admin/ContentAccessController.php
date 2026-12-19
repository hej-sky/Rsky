<?php
declare (strict_types = 1);

namespace app\controller\admin;

use app\service\ContentAccessService;
use app\dto\ContentAccessDTO;
use app\dto\BatchAccessDTO;
use app\dto\CheckAccessDTO;
use app\model\ContentAccessControl;
use app\model\UserGroup;
use app\model\User;

/**
 * 内容访问权限配置控制器
 * 
 * 所有业务逻辑已委托给 ContentAccessService
 */
class ContentAccessController extends BaseController
{
    protected ContentAccessService $accessService;

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->accessService = new ContentAccessService();
    }

    public function list()
    {
        $data = $this->listQuery(ContentAccessControl::class, [
            ['field' => 'content_type'], ['field' => 'target_type'], ['field' => 'access_type'], ['field' => 'target_id'],
        ], [['id', 'desc']]);
        return $this->success($data);
    }

    public function get($contentType, $targetId, $targetType = 'content')
    {
        $control = $this->accessService->getAccess($contentType, (int)$targetId, $targetType);
        if (!$control) {
            return $this->success(['content_type' => $contentType, 'target_id' => $targetId, 'target_type' => $targetType, 'access_type' => 'free', 'access_value' => [], 'allow_guest_preview' => 0, 'preview_length' => 0, 'is_configured' => false]);
        }
        return $this->success(['content_type' => $control->content_type, 'target_id' => $control->target_id, 'target_type' => $control->target_type, 'access_type' => $control->access_type, 'access_value' => $control->access_value_arr, 'allow_guest_preview' => $control->allow_guest_preview, 'preview_length' => $control->preview_length, 'is_configured' => true]);
    }

    public function save()
    {
        try { $dto = ContentAccessDTO::fromRequest(request()->post()); }
        catch (\InvalidArgumentException $e) { return $this->error($e->getMessage()); }
        $result = $this->accessService->setAccess($dto);
        return $result['success'] ? $this->success(['id' => $result['id']], $result['message']) : $this->error($result['message']);
    }

    public function batchSet()
    {
        try { $dto = BatchAccessDTO::fromRequest(request()->post()); }
        catch (\InvalidArgumentException $e) { return $this->error($e->getMessage()); }
        $result = $this->accessService->batchSetAccess($dto);
        return $this->success($result, $result['message']);
    }

    public function delete($contentType, $targetId, $targetType = 'content')
    {
        return $this->accessService->removeAccess($contentType, (int)$targetId, $targetType)
            ? $this->success(null, '权限配置已删除，内容恢复为公开状态')
            : $this->error('权限配置不存在');
    }

    public function batchDelete()
    {
        $ids = request()->post('ids', []);
        if (!is_array($ids)) return $this->error('参数格式错误');
        // 仅接受正整数 ID，过滤非法值，防止数组/字符串被直接带入 whereIn
        $ids = array_values(array_filter(array_map('intval', $ids), fn($v) => $v > 0));
        if (empty($ids)) return $this->error('请选择要删除的权限配置');
        $count = ContentAccessControl::whereIn('id', $ids)->delete();
        return $this->success(null, "已删除{$count}个权限配置");
    }

    public function checkAccess()
    {
        try { $dto = CheckAccessDTO::fromRequest(request()->post()); }
        catch (\InvalidArgumentException $e) { return $this->error($e->getMessage()); }
        return $this->success($this->accessService->checkAccess($dto));
    }

    public function getGroups()
    {
        $groups = UserGroup::where('status', 1)->order('level', 'asc')->select();
        $list = [];
        foreach ($groups as $group) $list[] = ['id' => $group->id, 'name' => $group->name, 'level' => $group->level, 'level_text' => $group->level_text, 'price_format' => $group->price_format, 'duration_text' => $group->duration_text];
        return $this->success($list);
    }

    public function getUsers()
    {
        $keyword = request()->get('keyword', '');
        $query = User::where('status', 1);
        if ($keyword) $query->where(function($q) use ($keyword) { $q->whereLike('username', "%{$keyword}%")->whereOr('nickname', 'like', "%{$keyword}%"); });
        $users = $query->order('id', 'desc')->limit(50)->select();
        $list = [];
        foreach ($users as $user) $list[] = ['id' => $user->id, 'username' => $user->username, 'nickname' => $user->nickname, 'vip_status' => $user->getVipStatusText()];
        return $this->success($list);
    }

    public function getStats()
    {
        $stats = [
            'total' => ContentAccessControl::count(),
            'free' => ContentAccessControl::where('access_type', 'free')->count(),
            'member' => ContentAccessControl::where('access_type', 'member')->count(),
            'group' => ContentAccessControl::where('access_type', 'group')->count(),
            'user' => ContentAccessControl::where('access_type', 'user')->count(),
            'content' => ContentAccessControl::where('content_type', 'content')->count(),
            'page' => ContentAccessControl::where('content_type', 'page')->count(),
        ];
        return $this->success($stats);
    }
}
