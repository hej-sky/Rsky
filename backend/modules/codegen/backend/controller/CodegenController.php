<?php

namespace app\modules\codegen\backend\controller;

use app\modules\codegen\model\Codegen;
use app\modules\codegen\model\CodegenField;
use app\modules\codegen\model\CodegenInjection;
use app\modules\codegen\service\CodegenService;
use app\modules\codegen\service\BackupService;
use app\library\QueryHelper;
use think\facade\Db;

/**
 * 代码生成器控制器
 *
 * 提供可视化的代码生成能力：
 * - 配置管理（增删改查代码生成方案）
 * - 代码生成（生成后端 Model/Controller/SQL 与前端 Vue 组件）
 * - 生成预览（在执行前查看生成结果）
 * - 生成卸载（清理已生成的文件和数据库表）
 * - 备份与恢复（生成前自动备份，卸载前可恢复）
 *
 * 状态机：
 * - 0=未生成：初始状态，可以编辑、删除
 * - 1=已生成：已生成代码，必须先卸载才能删除
 * - 2=已卸载：已清理数据，可以彻底清理数据库记录
 *
 * @package app\modules\codegen\backend\controller
 */
class CodegenController extends \app\BaseController
{
    /**
     * 获取代码生成配置列表
     *
     * 支持按关键词（中英文模块名、表名）模糊搜索，
     * 关键词中的 % 和 _ 会被转义，避免 LIKE 通配符注入
     *
     * @return \think\response\Json 分页列表数据
     */
    public function list()
    {
        $page = (int) request()->param('page', 1);
        $limit = (int) request()->param('limit', 10);
        $keyword = request()->param('keyword', '');

        $query = Codegen::order('id', 'desc');

        if ($keyword !== '' && $keyword !== null) {
            // 转义 LIKE 通配符，避免关键词中的 % 或 _ 被解释为通配符
            $escapedKeyword = QueryHelper::escapeLike($keyword);
            $query->where(function ($q) use ($escapedKeyword) {
                $q->where('name_zh', 'like', '%' . $escapedKeyword . '%')
                  ->whereOr('name_en', 'like', '%' . $escapedKeyword . '%')
                  ->whereOr('table_name', 'like', '%' . $escapedKeyword . '%');
            });
        }

        $total = $query->count();
        $list = $query->page($page, $limit)->select()->toArray();

        return $this->success([
            'list'  => $list,
            'total' => $total,
        ]);
    }

    /**
     * 获取代码生成配置详情
     *
     * 包含关联的字段列表，方便前端在编辑页直接渲染动态表单
     *
     * @param int $id 配置ID
     * @return \think\response\Json 详情数据
     */
    public function detail($id)
    {
        $codegen = Codegen::with('fields')->find($id);
        if (!$codegen) {
            return $this->error('代码生成配置不存在');
        }

        $data = $codegen->toArray();
        return $this->success($data);
    }

    /**
     * 新增代码生成配置
     *
     * 校验项：
     * - 必填字段：英文模块名、中文名、表名
     * - 英文模块名格式：仅允许英文、数字、下划线，且以英文开头
     * - 唯一性：英文模块名和表名在数据库中必须唯一
     *
     * @return \think\response\Json 新增的配置数据
     */
    public function add()
    {
        $data = request()->post();

        if (empty($data['name_en'])) {
            return $this->error('模块标识不能为空');
        }
        if (empty($data['name_zh'])) {
            return $this->error('模块名称不能为空');
        }
        if (empty($data['table_name'])) {
            return $this->error('表名不能为空');
        }

        // 模块标识必须符合命名规则，避免生成目录/类名时出现非法字符
        if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $data['name_en'])) {
            return $this->error('模块标识只允许英文、数字、下划线，且以英文开头');
        }

        // 表名会被拼入 DDL，提前校验格式
        if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', (string) $data['table_name'])) {
            return $this->error('表名只能包含英文字母、数字、下划线，且以字母开头');
        }

        // 唯一性校验，防止冲突
        $existingName = Codegen::where('name_en', $data['name_en'])->find();
        if ($existingName) {
            return $this->error('模块标识已存在');
        }

        $existingTable = Codegen::where('table_name', $data['table_name'])->find();
        if ($existingTable) {
            return $this->error('表名已存在');
        }

        // 分离出子表数据（字段定义），主表和字段表分别入库
        $fields = $data['fields'] ?? [];
        unset($data['fields']);

        $codegen = Codegen::create($data);

        if (!empty($fields)) {
            foreach ($fields as $index => $field) {
                $field['generator_id'] = $codegen->id;
                // 缺省排序值：按字段在表单中的顺序递增
                $field['sort'] = $field['sort'] ?? ($index + 1);
                CodegenField::create($field);
            }
        }

        return $this->success($codegen, '添加成功');
    }

    /**
     * 编辑代码生成配置
     *
     * 编辑时采取"先删后增"策略重建字段列表，
     * 简化事务处理、避免复杂的字段级 diff 计算。
     *
     * @param int $id 配置ID
     * @return \think\response\Json 操作结果
     */
    public function edit($id)
    {
        $codegen = Codegen::find($id);
        if (!$codegen) {
            return $this->error('代码生成配置不存在');
        }

        $data = request()->post();
        $fields = $data['fields'] ?? [];
        unset($data['fields']);

        // 安全（2026-12-21）：name_en 决定生成目录、类名，也会被拼进清理目录的路径；
        // 原 edit() 完全不校验，可把 name_en 改成 ../.. 之类制造目录越界删除。
        // 这里按 add() 同样规则校验格式与唯一性，已生成状态不允许修改。
        if (isset($data['name_en'])) {
            if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', (string) $data['name_en'])) {
                return $this->error('模块标识只允许英文、数字、下划线，且以英文开头');
            }
            $dup = Codegen::where('name_en', $data['name_en'])->where('id', '<>', $id)->find();
            if ($dup) {
                return $this->error('模块标识已存在');
            }
            if ($data['name_en'] !== $codegen->name_en && (int) $codegen->status === 1) {
                return $this->error('该配置已生成，不能修改模块标识，请先执行卸载操作');
            }
        }

        // 安全：table_name 会被拼入 DDL，提前校验格式（SqlGenerator 生成时还会再校验一次）
        if (isset($data['table_name']) && !preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', (string) $data['table_name'])) {
            return $this->error('表名只能包含英文字母、数字、下划线，且以字母开头');
        }

        $codegen->save($data);

        // 重建字段列表：先清空旧数据，再插入新数据
        CodegenField::where('generator_id', $id)->delete();

        if (!empty($fields)) {
            foreach ($fields as $index => $field) {
                $field['generator_id'] = $id;
                $field['sort'] = $field['sort'] ?? ($index + 1);
                CodegenField::create($field);
            }
        }

        return $this->success(null, '编辑成功');
    }

    /**
     * 删除代码生成配置
     *
     * 业务规则：已生成（status=1）的配置必须先执行卸载才能删除，
     * 避免遗留孤儿代码或数据库表导致系统不一致。
     *
     * @param int $id 配置ID
     * @return \think\response\Json 操作结果
     */
    public function delete($id)
    {
        $codegen = Codegen::find($id);
        if (!$codegen) {
            return $this->error('代码生成配置不存在');
        }

        // 已生成状态的配置需要先卸载
        if ($codegen->status == 1) {
            return $this->error('该配置已生成，请先执行卸载操作后再删除');
        }

        // 清理关联数据：字段定义 + 注入点配置
        CodegenField::where('generator_id', $id)->delete();
        CodegenInjection::where('generator_id', $id)->delete();
        $codegen->delete();

        return $this->success(null, '删除成功');
    }

    /**
     * 执行代码生成
     *
     * 委托给 CodegenService 处理文件生成、SQL 执行、菜单注册等复杂流程。
     * 生成前会自动备份可能被覆盖的文件。
     *
     * @param int $id 配置ID
     * @return \think\response\Json 生成结果
     */
    public function generate($id)
    {
        $service = new CodegenService();
        $result = $service->generate((int) $id);

        if ($result['success']) {
            return $this->success(null, $result['message']);
        }
        return $this->error($result['message']);
    }

    /**
     * 卸载已生成的代码
     *
     * 与 generate 相反，负责清理生成的文件、SQL 执行的表、注册的菜单等。
     * keepData=true 时保留数据库表数据，仅删除代码文件。
     *
     * @param int $id 配置ID
     * @return \think\response\Json 卸载结果
     */
    public function uninstall($id)
    {
        $keepData = (bool) request()->param('keepData', false);

        $service = new CodegenService();
        $result = $service->uninstall((int) $id, $keepData);

        if ($result['success']) {
            return $this->success(null, $result['message']);
        }
        return $this->error($result['message']);
    }

    /**
     * 预览代码生成结果
     *
     * 在实际生成前调用，返回待生成的文件清单和内容预览，
     * 让用户在执行前确认生成结果是否符合预期。
     *
     * @param int $id 配置ID
     * @return \think\response\Json 预览数据
     */
    public function preview($id)
    {
        $service = new CodegenService();
        $result = $service->preview((int) $id);

        if ($result['success']) {
            return $this->success($result['data']);
        }
        return $this->error($result['message']);
    }

    /**
     * 获取备份列表
     *
     * 返回指定配置的所有历史备份记录，前端可选择恢复到指定备份点。
     *
     * @param int $id 配置ID
     * @return \think\response\Json 备份列表
     */
    public function getBackupList($id)
    {
        $backupService = new BackupService();
        $list = $backupService->getBackupList((int) $id);
        return $this->success($list);
    }

    /**
     * 彻底清理代码生成记录
     *
     * 区别于 delete()：本方法还会清理已卸载（status=2）状态的历史记录，
     * 适用于完全废弃某个生成方案、不再需要保留任何痕迹的场景。
     *
     * @param int $id 配置ID
     * @return \think\response\Json 清理结果
     */
    public function cleanup($id)
    {
        $codegen = Codegen::find($id);
        if (!$codegen) {
            return $this->error('代码生成配置不存在');
        }

        // 已生成状态需要先卸载
        if ($codegen->status == 1) {
            return $this->error('请先执行卸载操作后再清理');
        }

        // 已卸载状态可以直接清理数据库记录
        if ($codegen->status == 2) {
            CodegenField::where('generator_id', $id)->delete();
            CodegenInjection::where('generator_id', $id)->delete();
            $codegen->delete();
            return $this->success(null, '清理成功（已删除数据库记录）');
        }

        // 未生成状态可以直接删除
        CodegenField::where('generator_id', $id)->delete();
        CodegenInjection::where('generator_id', $id)->delete();
        $codegen->delete();

        return $this->success(null, '清理成功');
    }
}
