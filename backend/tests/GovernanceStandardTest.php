<?php
declare (strict_types = 1);

namespace tests;

use app\model\GovernanceStandard;
use think\test\TestCase;

/**
 * 规范条款接口测试类
 *
 * 测试规范条款的增删改查、状态变更、唯一性校验等功能。
 */
class GovernanceStandardTest extends TestCase
{
    protected $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new GovernanceStandard();
    }

    /**
     * 测试创建规范条款
     */
    public function testAddStandard()
    {
        $data = [
            'code' => 'TEST-001',
            'title' => '测试规范条款',
            'content' => '这是测试内容',
            'scope' => 'backend',
            'positive_example' => '<?php\necho "Hello";',
            'negative_example' => '<? echo "Hello";',
            'rationale' => '测试依据',
        ];

        $result = $this->model->create($data);
        $this->assertNotEmpty($result->id);
        $this->assertEquals('TEST-001', $result->code);
        $this->assertEquals(0, $result->status); // 默认待确认
    }

    /**
     * 测试条款编号唯一性
     */
    public function testCodeUnique()
    {
        $data = [
            'code' => 'UNIQUE-001',
            'title' => '唯一性测试',
            'content' => '测试内容',
        ];

        $this->model->create($data);

        // 尝试创建相同编号的条款
        $this->expectException(\Exception::class);
        $this->model->create($data);
    }

    /**
     * 测试更新规范条款
     */
    public function testEditStandard()
    {
        $data = [
            'code' => 'EDIT-001',
            'title' => '原始标题',
            'content' => '原始内容',
        ];

        $standard = $this->model->create($data);
        $standard->title = '更新后的标题';
        $standard->save();

        $updated = $this->model->find($standard->id);
        $this->assertEquals('更新后的标题', $updated->title);
    }

    /**
     * 测试删除规范条款
     */
    public function testDeleteStandard()
    {
        $data = [
            'code' => 'DELETE-001',
            'title' => '待删除条款',
            'content' => '测试内容',
        ];

        $standard = $this->model->create($data);
        $id = $standard->id;

        $standard->delete();
        $deleted = $this->model->find($id);
        $this->assertNull($deleted);
    }

    /**
     * 测试状态变更
     */
    public function testUpdateStatus()
    {
        $data = [
            'code' => 'STATUS-001',
            'title' => '状态测试',
            'content' => '测试内容',
        ];

        $standard = $this->model->create($data);
        $standard->status = 1; // 生效
        $standard->save();

        $updated = $this->model->find($standard->id);
        $this->assertEquals(1, $updated->status);
    }

    /**
     * 测试废弃状态设置废弃时间
     */
    public function testDiscardTime()
    {
        $data = [
            'code' => 'DISCARD-001',
            'title' => '废弃测试',
            'content' => '测试内容',
        ];

        $standard = $this->model->create($data);
        $standard->status = 2; // 废弃
        $standard->discard_time = date('Y-m-d H:i:s');
        $standard->save();

        $updated = $this->model->find($standard->id);
        $this->assertNotEmpty($updated->discard_time);
    }

    /**
     * 测试列表查询
     */
    public function testListQuery()
    {
        // 创建多条测试数据
        for ($i = 1; $i <= 5; $i++) {
            $this->model->create([
                'code' => 'LIST-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'title' => '列表测试 ' . $i,
                'content' => '测试内容 ' . $i,
            ]);
        }

        $list = $this->model->select();
        $this->assertCount(5, $list);
    }

    /**
     * 测试按适用范围筛选
     */
    public function testFilterByScope()
    {
        $this->model->create([
            'code' => 'SCOPE-BACKEND',
            'title' => '后端规范',
            'content' => '后端测试内容',
            'scope' => 'backend',
        ]);

        $this->model->create([
            'code' => 'SCOPE-FRONTEND',
            'title' => '前端规范',
            'content' => '前端测试内容',
            'scope' => 'frontend',
        ]);

        $backendList = $this->model->where('scope', 'backend')->select();
        $this->assertCount(1, $backendList);
        $this->assertEquals('SCOPE-BACKEND', $backendList[0]->code);
    }
}