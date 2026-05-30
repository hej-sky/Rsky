<?php

namespace app\controller\admin;

use app\model\Config;
use think\facade\Request;

class ConfigController extends BaseController
{
    public function list()
    {
        $group = Request::get('group', '');
        $query = Config::order('sort', 'asc')->order('id', 'asc');

        if ($group) {
            $query->where('group', $group);
        }

        $configs = $query->select();
        return $this->success($configs);
    }

    public function all()
    {
        $configs = Config::order('sort', 'asc')->order('id', 'asc')->select();
        $result = [];
        foreach ($configs as $config) {
            if (!isset($result[$config->group])) {
                $result[$config->group] = [];
            }
            $result[$config->group][] = $config;
        }
        return $this->success($result);
    }

    public function save()
    {
        $data = Request::post();
        $group = $data['group'] ?? '';

        if (empty($group)) {
            return $this->error('配置分组不能为空');
        }

        $configs = $data['configs'] ?? [];

        foreach ($configs as $item) {
            if (isset($item['key']) && isset($item['value'])) {
                $config = Config::where('group', $group)->where('key', $item['key'])->find();
                if ($config) {
                    $config->value = $item['value'];
                    $config->save();
                } else {
                    Config::create([
                        'group' => $group,
                        'key' => $item['key'],
                        'value' => $item['value'],
                        'description' => $item['description'] ?? '',
                        'type' => $item['type'] ?? 'text',
                        'sort' => $item['sort'] ?? 0
                    ]);
                }
            }
        }

        return $this->success(null, '保存成功');
    }

    public function getValue()
    {
        $key = Request::get('key', '');
        $group = Request::get('group', '');

        if (empty($key)) {
            return $this->error('参数错误');
        }

        $query = Config::where('key', $key);
        if ($group) {
            $query->where('group', $group);
        }

        $config = $query->find();
        if (!$config) {
            return $this->error('配置不存在');
        }

        return $this->success($config);
    }

    public function getAdminUiType()
    {
        $config = Config::where('group', 'cms')->where('key', 'admin_ui_type')->find();
        return $this->success($config ? $config->value : 'element');
    }
}
