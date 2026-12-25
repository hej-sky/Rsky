<?php
declare(strict_types=1);

namespace app\tests\Unit\Library;

use app\library\TreeBuilderTrait;
use PHPUnit\Framework\TestCase;

class TreeBuilderTraitTest extends TestCase
{
    private object $builder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->builder = new class {
            use TreeBuilderTrait;

            public function build(array $data): array
            {
                return $this->buildTree($data);
            }

            public function flatten(array $tree): array
            {
                return $this->flattenTree($tree);
            }
        };
    }

    public function testBuildTreeKeepsNormalHierarchy(): void
    {
        $data = [
            ['id' => 1, 'parent_id' => 0, 'name' => 'Root'],
            ['id' => 2, 'parent_id' => 1, 'name' => 'A'],
            ['id' => 3, 'parent_id' => 2, 'name' => 'B'],
        ];
        $tree = $this->builder->build($data);

        $this->assertCount(1, $tree);
        $this->assertSame('Root', $tree[0]['name']);
        $this->assertSame('A', $tree[0]['children'][0]['name']);
        $this->assertSame('B', $tree[0]['children'][0]['children'][0]['name']);
    }

    public function testBuildTreeBreaksParentCycle(): void
    {
        // 1 -> 2 -> 3 -> 2 构成可达环，未做祖先链阻断时会无限递归耗尽内存
        $data = [
            ['id' => 1, 'parent_id' => 0, 'name' => 'Root'],
            ['id' => 2, 'parent_id' => 1, 'name' => 'A'],
            ['id' => 3, 'parent_id' => 2, 'name' => 'B'],
            ['id' => 2, 'parent_id' => 3, 'name' => 'A-dup'],
        ];
        $tree = $this->builder->build($data);

        $this->assertCount(1, $tree);
        $this->assertSame('A', $tree[0]['children'][0]['name']);
        $this->assertSame('B', $tree[0]['children'][0]['children'][0]['name']);
        $this->assertArrayNotHasKey('children', $tree[0]['children'][0]['children'][0]);
    }

    public function testBuildTreeBreaksSelfReference(): void
    {
        $data = [
            ['id' => 1, 'parent_id' => 1, 'name' => 'Self'],
        ];
        $tree = $this->builder->build($data);
        $this->assertSame([], $tree);
    }

    public function testFlattenTreeAddsLevelAndIndent(): void
    {
        $data = [
            ['id' => 1, 'parent_id' => 0, 'name' => 'Root'],
            ['id' => 2, 'parent_id' => 1, 'name' => 'Child'],
        ];
        $flat = $this->builder->flatten($this->builder->build($data));

        $this->assertCount(2, $flat);
        $this->assertSame(0, $flat[0]['level']);
        $this->assertSame('Root', $flat[0]['name_with_indent']);
        $this->assertSame(1, $flat[1]['level']);
        $this->assertSame('  Child', $flat[1]['name_with_indent']);
    }
}
