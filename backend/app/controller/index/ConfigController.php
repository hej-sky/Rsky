<?php

namespace app\controller\index;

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
}
