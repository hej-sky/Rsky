<?php
declare (strict_types = 1);

namespace app\controller\admin;

use app\BaseController as Base;

/**
 * 后台管理控制器基类
 */
class BaseController extends Base
{
    protected string $modelName = '';
    protected string $notFoundMessage = '记录不存在';

    protected function initialize(): void { parent::initialize(); }
}
