<?php
declare (strict_types = 1);

namespace app\library;

/**
 * 模块配置管理 Trait
 *
 * 为各模块控制器提供 getConfig / saveConfig 的通用实现，
 * 避免每个模块控制器重复编写读取和写入 module.json 的逻辑。
 *
 * 使用方法：
 *   1. 在控制器中 use ModuleConfigTrait；
 *   2. 在控制器中设置两个受保护属性：
 *      - $moduleCode      —— 模块唯一标识，对应 modules/{moduleCode}/ 目录名
 *      - $defaultConfig   —— 模块默认配置项数组，当 module.json 不存在时作为兜底返回
 *   3. 控制器即可直接对外暴露 getConfig() 和 saveConfig() 两个接口，
 *      无需再自行实现文件读写逻辑。
 *
 * 示例：
 *   class AdminController extends BaseAdmin
 *   {
 *       use ModuleConfigTrait;
 *
 *       protected string $moduleCode = 'content';
 *       protected array  $defaultConfig = [
 *           'name'        => '内容管理',
 *           'description' => '内容管理模块',
 *           'frontend_domain' => '',
 *           'detail_path'     => '/content/detail',
 *           'list_path'       => '/content/list',
 *       ];
 *   }
 */
trait ModuleConfigTrait
{
    /**
     * 模块唯一标识
     *
     * 对应 modules/ 目录下的子目录名称，例如 'content' 对应 modules/content/
     * 必须在使用前由宿主控制器赋值
     *
     * @var string
     */
    protected string $moduleCode = '';

    /**
     * 模块默认配置项
     *
     * 当 module.json 文件不存在时，getConfig() 会将此数组与模块编码合并后返回，
     * 确保前端始终能拿到完整的配置结构
     *
     * @var array
     */
    protected array $defaultConfig = [];

    /**
     * 获取当前模块的 module.json 文件绝对路径
     *
     * 路径格式：{项目根目录}/modules/{moduleCode}/module.json
     *
     * @return string module.json 的绝对路径
     */
    protected function getModuleJsonPath(): string
    {
        return root_path() . 'modules/' . $this->moduleCode . '/module.json';
    }

    /**
     * 获取模块配置
     *
     * 读取 modules/{moduleCode}/module.json 文件内容并返回；
     * 若文件不存在，则返回由模块编码和 $defaultConfig 合并而成的默认配置，
     * 保证前端首次访问时也能拿到合法的配置数据。
     *
     * @return \think\json 统一响应：code=200，data 为模块配置数组
     */
    public function getConfig()
    {
        $moduleJsonPath = $this->getModuleJsonPath();
        if (file_exists($moduleJsonPath)) {
            // module.json 存在，直接读取并返回
            $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
            return $this->success($moduleData);
        }
        // module.json 尚未创建，返回默认配置兜底
        return $this->success(array_merge(['code' => $this->moduleCode], $this->defaultConfig));
    }

    /**
     * 保存模块配置
     *
     * 接收 POST 数据，更新 module.json 中的基础字段和 config 字段。
     * 仅覆盖提交的字段，未提交的字段保持原值不变（增量更新）。
     *
     * 可更新的基础字段：name、description、author、icon
     * 可更新的模块元信息：version、is_system、dependencies、menus、route_aliases
     *   （其中 dependencies / menus / route_aliases 会校验类型，code 不可修改）
     * 可更新的排序字段：sort（强制转为整型）
     * 可更新的 config 子字段：frontend_domain、detail_path、list_path，
     *   以及通过 config 数组批量传入的自定义配置项
     *
     * 关于 frontend_domain 字段：
     *  - 留空 = 使用「系统配置 → 前端访问」中的全局 frontend_domain；
     *  - 非空 = 作为本模块的"高级覆盖项"使用（少数模块指向不同前台时设置）；
     *  - 完整解析顺序参见 app\library\FrontendDomain::resolve()：
     *      1) 模块 module.json config.frontend_domain（非空时优先）
     *      2) 全局 cms.frontend_domain
     *      3) 环境变量 APP_URL（backend/.env）
     *      4) 当前请求 host 兜底
     *
     * @return \think\json 统一响应：成功返回 code=200，失败返回错误信息
     */
    public function saveConfig()
    {
        $data = request()->post();
        $moduleJsonPath = $this->getModuleJsonPath();
        // module.json 必须已存在才能保存，避免意外创建文件
        if (!file_exists($moduleJsonPath)) return $this->error('模块配置文件不存在');

        $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
        // 增量更新基础字段：仅覆盖前端提交的字段，未提交的保持原值
        foreach (['name', 'description', 'author', 'icon'] as $field) {
            if (isset($data[$field])) $moduleData[$field] = $data[$field];
        }
        // sort 需要强制转为整型，避免前端传入字符串导致类型不一致
        if (isset($data['sort'])) $moduleData['sort'] = (int)$data['sort'];
        // 模块元信息：version / is_system / dependencies / menus / route_aliases
        // 前端的数组/对象字段以 JSON 文本框编辑，这里先校验类型再写回，避免写坏 module.json
        if (isset($data['version'])) {
            if (!is_string($data['version'])) return $this->error('版本号(version)格式不正确');
            $moduleData['version'] = $data['version'];
        }
        if (isset($data['is_system'])) {
            // 兼容布尔与 '0'/'1' 字符串两种提交形式
            $moduleData['is_system'] = filter_var($data['is_system'], FILTER_VALIDATE_BOOLEAN);
        }
        if (isset($data['dependencies'])) {
            if (!is_array($data['dependencies'])) return $this->error('依赖模块(dependencies)必须是数组');
            $moduleData['dependencies'] = array_values($data['dependencies']);
        }
        if (isset($data['menus'])) {
            if (!is_array($data['menus'])) return $this->error('后台菜单(menus)必须是数组');
            $moduleData['menus'] = array_values($data['menus']);
        }
        if (isset($data['route_aliases'])) {
            if (!is_array($data['route_aliases'])) return $this->error('路由别名(route_aliases)必须是对象');
            $moduleData['route_aliases'] = $data['route_aliases'];
        }
        // 确保 config 节点存在，后续合并操作依赖此结构
        if (!isset($moduleData['config'])) $moduleData['config'] = [];
        // 合并 config 数组：前端可一次性提交多个自定义配置项
        if (isset($data['config']) && is_array($data['config'])) {
            $moduleData['config'] = array_merge($moduleData['config'], $data['config']);
        }
        // 单独处理前端域名和路径字段，它们属于 config 的子项但通过顶层字段提交
        foreach (['frontend_domain', 'detail_path', 'list_path'] as $field) {
            if (isset($data[$field])) $moduleData['config'][$field] = $data[$field];
        }

        // 写入文件，使用 JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE 保证可读性和中文不转义
        return file_put_contents($moduleJsonPath, json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ? $this->success(null, '配置保存成功') : $this->error('配置保存失败');
    }
}
