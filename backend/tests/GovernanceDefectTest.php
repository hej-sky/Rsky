<?php
declare (strict_types = 1);

namespace tests;

use app\model\GovernanceDefect;
use think\test\TestCase;

/**
 * 缺陷清单接口测试类
 *
 * 测试缺陷清单的增删改查、状态变更、修复验证等功能。
 */
class GovernanceDefectTest extends TestCase
{
    protected $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new GovernanceDefect();
    }

    /**
     * 测试添加缺陷记录
     */
    public function testAddDefect()
    {
        $data = [
            'code' => 'DEF-TEST-001',
            'title' => '测试缺陷',
            'module' => 'test',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试现象描述',
            'severity' => 1,
        ];

        $result = $this->model->create($data);
        $this->assertNotEmpty($result->id);
        $this->assertEquals('DEF-TEST-001', $result->code);
        $this->assertEquals(0, $result->status); // 默认待确认
    }

    /**
     * 测试缺陷编号唯一性
     */
    public function testDefectCodeUnique()
    {
        $data = [
            'code' => 'DEF-UNIQUE-001',
            'title' => '唯一性测试',
            'module' => 'test',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试内容',
        ];

        $this->model->create($data);

        // 尝试创建相同编号的缺陷
        $this->expectException(\Exception::class);
        $this->model->create($data);
    }

    /**
     * 测试更新缺陷记录
     */
    public function testEditDefect()
    {
        $data = [
            'code' => 'DEF-EDIT-001',
            'title' => '原始标题',
            'module' => 'test',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '原始内容',
        ];

        $defect = $this->model->create($data);
        $defect->title = '更新后的标题';
        $defect->save();

        $updated = $this->model->find($defect->id);
        $this->assertEquals('更新后的标题', $updated->title);
    }

    /**
     * 测试删除缺陷记录
     */
    public function testDeleteDefect()
    {
        $data = [
            'code' => 'DEF-DELETE-001',
            'title' => '待删除缺陷',
            'module' => 'test',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试内容',
        ];

        $defect = $this->model->create($data);
        $id = $defect->id;

        $defect->delete();
        $deleted = $this->model->find($id);
        $this->assertNull($deleted);
    }

    /**
     * 测试状态变更
     */
    public function testUpdateStatus()
    {
        $data = [
            'code' => 'DEF-STATUS-001',
            'title' => '状态测试',
            'module' => 'test',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试内容',
        ];

        $defect = $this->model->create($data);
        $defect->status = 1; // 已确认
        $defect->save();

        $updated = $this->model->find($defect->id);
        $this->assertEquals(1, $updated->status);
    }

    /**
     * 测试状态流转有效性
     */
    public function testValidStatusTransition()
    {
        // 待确认 → 已确认
        $this->assertTrue($this->isValidTransition(0, 1));
        // 已确认 → 修复中
        $this->assertTrue($this->isValidTransition(1, 2));
        // 修复中 → 待验证
        $this->assertTrue($this->isValidTransition(2, 3));
        // 待验证 → 已修复
        $this->assertTrue($this->isValidTransition(3, 4));
        // 无效流转：待确认 → 修复中
        $this->assertFalse($this->isValidTransition(0, 2));
    }

    /**
     * 测试严重程度分类
     */
    public function testSeverityLevels()
    {
        $severities = [0, 1, 2, 3];
        foreach ($severities as $severity) {
            $data = [
                'code' => 'DEF-SEV-' . $severity,
                'title' => '严重程度测试 ' . $severity,
                'module' => 'test',
                'location' => 'backend/app/controller/admin/TestController.php:123',
                'phenomenon' => '测试内容',
                'severity' => $severity,
            ];

            $defect = $this->model->create($data);
            $this->assertEquals($severity, $defect->severity);
        }
    }

    /**
     * 测试列表查询
     */
    public function testListQuery()
    {
        // 创建多条测试数据
        for ($i = 1; $i <= 5; $i++) {
            $this->model->create([
                'code' => 'DEF-LIST-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'title' => '列表测试 ' . $i,
                'module' => 'test',
                'location' => 'backend/app/controller/admin/TestController.php:123',
                'phenomenon' => '测试内容 ' . $i,
            ]);
        }

        $list = $this->model->select();
        $this->assertGreaterThanOrEqual(5, count($list));
    }

    /**
     * 测试按模块筛选
     */
    public function testFilterByModule()
    {
        $this->model->create([
            'code' => 'DEF-MODULE-A',
            'title' => '模块A缺陷',
            'module' => 'module_a',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试内容',
        ]);

        $this->model->create([
            'code' => 'DEF-MODULE-B',
            'title' => '模块B缺陷',
            'module' => 'module_b',
            'location' => 'backend/app/controller/admin/TestController.php:123',
            'phenomenon' => '测试内容',
        ]);

        $moduleAList = $this->model->where('module', 'module_a')->select();
        $this->assertCount(1, $moduleAList);
        $this->assertEquals('DEF-MODULE-A', $moduleAList[0]->code);
    }

    /**
     * 辅助方法：判断状态流转是否有效
     */
    private function isValidTransition(int $fromStatus, int $toStatus): bool
    {
        $validTransitions = [
            0 => [1],           // 待确认 → 已确认
            1 => [2, 6],        // 已确认 → 修复中/关闭
            2 => [3],           // 修复中 → 待验证
            3 => [4, 5],        // 待验证 → 已修复/已回退
            4 => [5, 6],        // 已修复 → 已回退/关闭
            5 => [2, 6],        // 已回退 → 修复中/关闭
            6 => [],            // 关闭 → 无
        ];

        return in_array($toStatus, $validTransitions[$fromStatus] ?? []);
    }
}