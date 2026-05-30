<?php

namespace app\modules\codegen\controller;

use app\modules\codegen\model\Codegen;
use app\modules\codegen\model\CodegenField;
use app\modules\codegen\model\CodegenInjection;
use app\modules\codegen\service\CodegenService;
use app\modules\codegen\service\BackupService;
use think\facade\Db;
use think\facade\Request;

class CodegenController extends \app\controller\BaseController
{
    public function list()
    {
        $page = (int) Request::param('page', 1);
        $limit = (int) Request::param('limit', 10);
        $keyword = Request::param('keyword', '');

        $query = Codegen::order('id', 'desc');

        if ($keyword !== '' && $keyword !== null) {
            $escapedKeyword = str_replace(['%', '_'], ['\%', '\_'], $keyword);
            $query->where(function ($q) use ($escapedKeyword) {
                $q->where('name_zh', 'like', '%' . $escapedKeyword . '%')
                  ->whereOr('name_en', 'like', '%' . $escapedKeyword . '%')
                  ->whereOr('table_name', 'like', '%' . $escapedKeyword . '%');
            });
        }

        $total = $query->count();
        $list = $query->page($page, $limit)->select()->toArray();

        return $this->success([
            'list' => $list,
            'total' => $total,
        ]);
    }

    public function detail($id)
    {
        $codegen = Codegen::with('fields')->find($id);
        if (!$codegen) {
            return $this->error('代码生成配置不存在');
        }

        $data = $codegen->toArray();
        return $this->success($data);
    }

    public function add()
    {
        $data = Request::post();

        if (empty($data['name_en'])) {
            return $this->error('模块标识不能为空');
        }
        if (empty($data['name_zh'])) {
            return $this->error('模块名称不能为空');
        }
        if (empty($data['table_name'])) {
            return $this->error('表名不能为空');
        }

        if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $data['name_en'])) {
            return $this->error('模块标识只允许英文、数字、下划线，且以英文开头');
        }

        $existingName = Codegen::where('name_en', $data['name_en'])->find();
        if ($existingName) {
            return $this->error('模块标识已存在');
        }

        $existingTable = Codegen::where('table_name', $data['table_name'])->find();
        if ($existingTable) {
            return $this->error('表名已存在');
        }

        $fields = $data['fields'] ?? [];
        unset($data['fields']);

        $codegen = Codegen::create($data);

        if (!empty($fields)) {
            foreach ($fields as $index => $field) {
                $field['generator_id'] = $codegen->id;
                $field['sort'] = $field['sort'] ?? ($index + 1);
                CodegenField::create($field);
            }
        }

        return $this->success($codegen, '添加成功');
    }

    public function edit($id)
    {
        $codegen = Codegen::find($id);
        if (!$codegen) {
            return $this->error('代码生成配置不存在');
        }

        $data = Request::post();
        $fields = $data['fields'] ?? [];
        unset($data['fields']);

        $codegen->save($data);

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

        CodegenField::where('generator_id', $id)->delete();
        CodegenInjection::where('generator_id', $id)->delete();
        $codegen->delete();

        return $this->success(null, '删除成功');
    }

    public function generate($id)
    {
        $service = new CodegenService();
        $result = $service->generate((int) $id);

        if ($result['success']) {
            return $this->success(null, $result['message']);
        }
        return $this->error($result['message']);
    }

    public function uninstall($id)
    {
        $keepData = (bool) Request::param('keepData', false);

        $service = new CodegenService();
        $result = $service->uninstall((int) $id, $keepData);

        if ($result['success']) {
            return $this->success(null, $result['message']);
        }
        return $this->error($result['message']);
    }

    public function preview($id)
    {
        $service = new CodegenService();
        $result = $service->preview((int) $id);

        if ($result['success']) {
            return $this->success($result['data']);
        }
        return $this->error($result['message']);
    }

    public function getBackupList($id)
    {
        $backupService = new BackupService();
        $list = $backupService->getBackupList((int) $id);
        return $this->success($list);
    }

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
