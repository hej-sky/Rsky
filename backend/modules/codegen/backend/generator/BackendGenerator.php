<?php

namespace app\modules\codegen\generator;

class BackendGenerator
{
    public function generate(array $config, array $fields): array
    {
        $nameEn = $config['name_en'];
        $nameZh = $config['name_zh'];
        $tableName = $config['table_name'];
        $tableComment = $config['table_comment'] ?? '';
        $icon = $config['icon'] ?? '';
        $searchFields = $config['search_fields'] ?? '';

        $controller = $this->generateController($nameEn, $nameZh, $tableName, $tableComment, $searchFields, $fields, $icon);
        $model = $this->generateModel($nameEn, $tableName);
        $moduleJson = $this->generateModuleJson($nameEn, $nameZh, $tableComment, $icon);

        return [
            'controller' => $controller,
            'model' => $model,
            'module_json' => $moduleJson,
        ];
    }

    protected function generateController(string $nameEn, string $nameZh, string $tableName, string $tableComment, string $searchFields, array $fields, string $icon): string
    {
        $className = $this->toPascalCase($nameEn) . 'Controller';
        $modelName = $this->toPascalCase($nameEn);
        $namespace = "app\\modules\\{$nameEn}\\controller";

        $marker = "// [CODEGEN-MODULE: {$nameEn}]";

        $searchConditions = $this->buildSearchConditions($searchFields, $fields);

        $code = <<<PHP
<?php

{$marker}
namespace {$namespace};

use think\facade\Request;
use think\facade\Db;

class {$className} extends \app\controller\BaseController
{
    /**
     * 获取{$nameZh}列表
     */
    public function list()
    {
        \$page = (int) Request::param('page', 1);
        \$limit = (int) Request::param('limit', 10);
        \$keyword = Request::param('keyword', '');

        \$query = Db::name('{$tableName}');

        if (\$keyword !== '') {
            \$escapedKeyword = str_replace(['%', '_'], ['\\%', '\\_'], \$keyword);
            \$query->where(function (\$q) use (\$escapedKeyword) {
{$searchConditions}
            });
        }

{$this->buildFieldSearchConditions($searchFields, $fields)}

        \$total = \$query->count();
        \$list = \$query->order('id', 'desc')->page(\$page, \$limit)->select()->toArray();

        return \$this->success([
            'list' => \$list,
            'total' => \$total,
            'page' => \$page,
            'limit' => \$limit,
        ]);
    }

    /**
     * 获取{$nameZh}详情
     */
    public function detail(\$id)
    {
        \$row = Db::name('{$tableName}')->where('id', \$id)->find();
        if (!\$row) {
            return \$this->error('{$nameZh}不存在');
        }
        return \$this->success(\$row);
    }

    /**
     * 添加{$nameZh}
     */
    public function add()
    {
        \$data = Request::post();
        \$data['create_time'] = date('Y-m-d H:i:s');
        \$data['update_time'] = date('Y-m-d H:i:s');
        \$result = Db::name('{$tableName}')->insertGetId(\$data);
        if (\$result) {
            return \$this->success(\$result, '添加成功');
        }
        return \$this->error('添加失败');
    }

    /**
     * 编辑{$nameZh}
     */
    public function edit(\$id)
    {
        \$row = Db::name('{$tableName}')->where('id', \$id)->find();
        if (!\$row) {
            return \$this->error('{$nameZh}不存在');
        }
        \$data = Request::post();
        \$data['update_time'] = date('Y-m-d H:i:s');
        \$result = Db::name('{$tableName}')->where('id', \$id)->update(\$data);
        if (\$result !== false) {
            return \$this->success(null, '编辑成功');
        }
        return \$this->error('编辑失败');
    }

    /**
     * 删除{$nameZh}
     */
    public function delete(\$id)
    {
        \$row = Db::name('{$tableName}')->where('id', \$id)->find();
        if (!\$row) {
            return \$this->error('{$nameZh}不存在');
        }
        \$result = Db::name('{$tableName}')->where('id', \$id)->delete();
        if (\$result) {
            return \$this->success(null, '删除成功');
        }
        return \$this->error('删除失败');
    }

    /**
     * 获取模块配置
     */
    public function getConfig()
    {
        \$moduleJsonPath = root_path() . 'modules/{$nameEn}/module.json';
        if (file_exists(\$moduleJsonPath)) {
            \$moduleData = json_decode(file_get_contents(\$moduleJsonPath), true);
            return \$this->success(\$moduleData);
        }
        return \$this->success([
            'code' => '{$nameEn}',
            'name' => '{$nameZh}',
            'description' => '{$tableComment}',
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => '{$icon}',
            'sort' => 100,
        ]);
    }

    /**
     * 保存模块配置
     */
    public function saveConfig()
    {
        \$data = Request::post();
        \$moduleJsonPath = root_path() . 'modules/{$nameEn}/module.json';
        if (file_exists(\$moduleJsonPath)) {
            \$moduleData = json_decode(file_get_contents(\$moduleJsonPath), true);
            if (isset(\$data['name'])) \$moduleData['name'] = \$data['name'];
            if (isset(\$data['description'])) \$moduleData['description'] = \$data['description'];
            if (isset(\$data['author'])) \$moduleData['author'] = \$data['author'];
            if (isset(\$data['icon'])) \$moduleData['icon'] = \$data['icon'];
            if (isset(\$data['sort'])) \$moduleData['sort'] = (int)\$data['sort'];
            if (file_put_contents(\$moduleJsonPath, json_encode(\$moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
                return \$this->success(null, '配置保存成功');
            }
            return \$this->error('配置保存失败');
        }
        return \$this->error('模块配置文件不存在');
    }
}
PHP;

        return $code;
    }

    protected function buildSearchConditions(string $searchFields, array $fields): string
    {
        if (empty($searchFields)) {
            return "                \$q->where('id', 'like', '%' . \$escapedKeyword . '%');";
        }

        $fieldList = array_filter(array_map('trim', explode(',', $searchFields)));
        if (empty($fieldList)) {
            return "                \$q->where('id', 'like', '%' . \$escapedKeyword . '%');";
        }

        $lines = [];
        foreach ($fieldList as $i => $fieldName) {
            if ($i === 0) {
                $lines[] = "                \$q->where('{$fieldName}', 'like', '%' . \$escapedKeyword . '%');";
            } else {
                $lines[] = "                \$q->whereOr('{$fieldName}', 'like', '%' . \$escapedKeyword . '%');";
            }
        }

        return implode("\n", $lines);
    }

    protected function buildFieldSearchConditions(string $searchFields, array $fields): string
    {
        $lines = [];
        foreach ($fields as $field) {
            if (empty($field['is_searchable'])) {
                continue;
            }
            $fieldName = $field['field_name'];
            $formType = $field['form_type'] ?? 'text';

            if (in_array($formType, ['select', 'radio'])) {
                $lines[] = "        \${$fieldName} = Request::param('{$fieldName}');";
                $lines[] = "        if (\${$fieldName} !== '' && \${$fieldName} !== null) {";
                $lines[] = "            \$query->where('{$fieldName}', \${$fieldName});";
                $lines[] = "        }";
                $lines[] = "";
            } elseif ($formType === 'date' || $formType === 'datetime') {
                $lines[] = "        \${$fieldName} = Request::param('{$fieldName}');";
                $lines[] = "        if (\${$fieldName} !== '' && \${$fieldName} !== null) {";
                $lines[] = "            \$query->where('{$fieldName}', \${$fieldName});";
                $lines[] = "        }";
                $lines[] = "";
            }
        }

        return rtrim(implode("\n", $lines));
    }

    protected function generateModel(string $nameEn, string $tableName): string
    {
        $className = $this->toPascalCase($nameEn);
        $namespace = "app\\modules\\{$nameEn}\\model";

        $marker = "// [CODEGEN-MODULE: {$nameEn}]";

        return <<<PHP
<?php

{$marker}
namespace {$namespace};

use think\Model;

class {$className} extends Model
{
    protected \$name = '{$tableName}';
    protected \$autoWriteTimestamp = 'datetime';
    protected \$createTime = 'create_time';
    protected \$updateTime = 'update_time';
}
PHP;
    }

    protected function generateModuleJson(string $nameEn, string $nameZh, string $tableComment, string $icon): string
    {
        $marker = "// [CODEGEN-MODULE: {$nameEn}]";

        $data = [
            '_marker' => $marker,
            'code' => $nameEn,
            'name' => $nameZh,
            'description' => $tableComment,
            'version' => '1.0.0',
            'author' => 'RskyCMS',
            'icon' => $icon,
            'is_system' => false,
            'sort' => 100,
            'menus' => [
                [
                    'name' => $nameZh . '管理',
                    'path' => "/module/{$nameEn}/list",
                    'component' => $this->toPascalCase($nameEn) . 'List',
                    'sort' => 1,
                ],
                [
                    'name' => '添加' . $nameZh,
                    'path' => "/module/{$nameEn}/add",
                    'component' => $this->toPascalCase($nameEn) . 'Add',
                    'sort' => 2,
                ],
            ],
        ];

        $markerLine = $marker . "\n";
        $jsonStr = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $jsonStr = preg_replace('/^\s*"_marker":\s*".*?",\s*\n/m', '', $jsonStr);

        return $markerLine . $jsonStr;
    }

    protected function toPascalCase(string $name): string
    {
        return str_replace(' ', '', ucwords(str_replace(['_', '-'], ' ', $name)));
    }
}
