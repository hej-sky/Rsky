<?php

namespace app\controller\admin;

use app\constants\SystemConstants;
use app\model\Admin;
use app\model\Menu;
class MenuController extends BaseController
{
    protected string $modelName = Menu::class;
    protected string $notFoundMessage = '菜单不存在';

    public function list()
    {
        $menus = Menu::order('sort', 'asc')->order('id', 'asc')->select();
        return $this->success($menus);
    }

    public function tree()
    {
        $menus = Menu::where('status', 1)->order('sort', 'asc')->order('id', 'asc')->select()->toArray();
        $tree = $this->buildTree($menus, 0);
        return $this->success($tree);
    }

    public function authorizedTree()
    {
        $adminId = $this->getAdminId();
        $admin = Admin::with('role')->find($adminId);

        if (!$admin) {
            return $this->error('管理员不存在或未登录');
        }

        $menus = Menu::where('status', 1)->order('sort', 'asc')->order('id', 'asc')->select()->toArray();

        if ($admin->id == SystemConstants::SUPER_ADMIN_ID || ($admin->role && $admin->role->permission_ids === '*')) {
            return $this->success($this->buildTree($menus, 0));
        }

        if (!$admin->role || $admin->role->status != 1 || empty($admin->role->permission_ids)) {
            return $this->success([]);
        }

        $permissionIds = explode(',', $admin->role->permission_ids);
        $permissionIds = array_map('intval', $permissionIds);
        $permissionIds = array_filter($permissionIds);

        $menuIds = [];
        foreach ($menus as $menu) {
            if (in_array($menu['id'], $permissionIds)) {
                $menuIds[] = $menu['id'];
                $this->collectParentIds($menu, $menus, $menuIds);
            }
        }

        $menuIds = array_unique($menuIds);
        $filteredMenus = array_filter($menus, function ($menu) use ($menuIds) {
            return in_array($menu['id'], $menuIds);
        });

        $filteredMenus = array_values($filteredMenus);
        return $this->success($this->buildTree($filteredMenus, 0));
    }

    protected function collectParentIds($menu, $allMenus, &$menuIds)
    {
        $parentId = $menu['parent_id'] ?? 0;
        while ($parentId > 0 && !in_array($parentId, $menuIds)) {
            $menuIds[] = $parentId;
            foreach ($allMenus as $item) {
                if ($item['id'] == $parentId) {
                    $parentId = $item['parent_id'] ?? 0;
                    break;
                }
            }
        }
    }

    public function detail($id)
    {
        $menu = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($menu);
    }

    public function add()
    {
        $data = request()->only(['name', 'parent_id', 'path', 'icon', 'type', 'sort', 'status']);

        if (empty($data['name'])) {
            return $this->error('菜单名称不能为空');
        }

        if (!isset($data['type'])) {
            $data['type'] = 'inner';
        }

        if (!isset($data['sort'])) {
            $data['sort'] = 0;
        }

        if (!isset($data['status'])) {
            $data['status'] = 1;
        }

        $menu = Menu::create($data);
        return $this->success($menu, '添加成功');
    }

    public function edit($id)
    {
        $menu = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->only(['name', 'parent_id', 'path', 'icon', 'type', 'sort', 'status']);

        if (isset($data['parent_id']) && $data['parent_id'] == $id) {
            return $this->error('不能将自己设置为父级菜单');
        }

        $menu->save($data);
        return $this->success($menu, '编辑成功');
    }

    public function delete($id)
    {
        $menu = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $hasChildren = Menu::where('parent_id', $id)->count();
        if ($hasChildren) {
            return $this->error('请先删除子菜单');
        }
        $menu->delete();
        return $this->success(null, '删除成功');
    }

    public function updateSort()
    {
        $data = request()->post();
        $items = $data['items'] ?? [];

        if (empty($items)) {
            return $this->error('参数错误');
        }

        foreach ($items as $item) {
            if (isset($item['id']) && isset($item['sort'])) {
                Menu::where('id', $item['id'])->update(['sort' => $item['sort']]);
            }
        }

        return $this->success(null, '排序更新成功');
    }
}
