<?php
declare(strict_types=1);

namespace app\tests\Unit\Service;

use app\library\QueryHelper;
use app\service\OperationLogService;
use PHPUnit\Framework\TestCase;

class OperationLogServiceTest extends TestCase
{
    public function testContainsEscapesLikeWildcards(): void
    {
        $this->assertSame('%admin\_name%', QueryHelper::contains('admin_name'));
        $this->assertSame('%100\%off%', QueryHelper::contains('100%off'));
    }

    public function testGetListClampsPaginationBounds(): void
    {
        $service = new OperationLogService();
        $result = $service->getList(['page' => -5, 'limit' => 99999, 'admin_name' => 'a_b%']);

        $this->assertSame(1, $result['page']);
        $this->assertSame(100, $result['limit']);
        $this->assertArrayHasKey('total', $result);
        $this->assertIsArray($result['list']);
    }

    public function testGetListAcceptsZeroLimitAsMinimum(): void
    {
        $service = new OperationLogService();
        $result = $service->getList(['page' => 0, 'limit' => 0]);

        $this->assertSame(1, $result['page']);
        $this->assertSame(1, $result['limit']);
    }
}
