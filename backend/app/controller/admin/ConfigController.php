<?php

namespace app\controller\admin;

use app\model\Config;
class ConfigController extends BaseController
{
    public function list()
    {
        $group = request()->get('group', '');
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
        $data = request()->post();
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
                // 清掉该配置项的缓存（config_value_*），否则最长 60 秒内还会读到旧值
                Config::forgetValue((string) $item['key']);
            }
        }

        return $this->success(null, '保存成功');
    }

    /**
     * 读取单个配置项的值
     *
     * 设计要点：未找到时**不**返回错误，而是返回成功 + 空值。
     * 原因：「未配置」是业务正常态（管理员尚未填写），不是错误；
     * 如果返回 400，前端 axios 响应拦截器会弹 ElMessage 错误提示，
     * 影响体验。返回结构化空值后，调用方可以根据 data.value / data.exists
     * 自行决定是否走默认逻辑。
     *
     * @return \think\json
     *   - 找到：data 为完整 Config 模型（包含 value 字段）
     *   - 未找到：data = { value: '', exists: false, key, group }
     */
    public function getValue()
    {
        $key = request()->get('key', '');
        $group = request()->get('group', '');

        if (empty($key)) {
            return $this->error('参数错误');
        }

        $query = Config::where('key', $key);
        if ($group) {
            $query->where('group', $group);
        }

        $config = $query->find();
        if (!$config) {
            // 「未配置」属于业务正常态，返回成功 + 空值，避免前端误弹错误提示
            return $this->success([
                'value'  => '',
                'exists' => false,
                'key'    => $key,
                'group'  => $group,
            ]);
        }

        return $this->success($config);
    }

    public function getAdminUiType()
    {
        $config = Config::where('group', 'cms')->where('key', 'admin_ui_type')->find();
        return $this->success($config ? $config->value : 'element');
    }
}
