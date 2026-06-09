<?php

namespace app\modules\miniapp\backend\controller;

use app\controller\admin\BaseController;
use app\library\ModuleConfigTrait;

/**
 * 小程序模块配置控制器（后台管理）
 *
 * 提供小程序模块的配置读取和保存功能，包括：
 * - AppID / AppSecret（微信小程序凭证）
 * - use_wujie（是否启用无界微前端，H5编译目标下生效）
 * - miniapp_name（小程序名称）
 *
 * 使用 ModuleConfigTrait 复用通用配置读写逻辑，
 * 配置存储在 modules/miniapp/module.json 的 config 字段中
 */
class MiniappConfigController extends BaseController
{
    use ModuleConfigTrait;

    protected string $moduleCode = 'miniapp';
    protected string $notFoundMessage = '配置不存在';

    /**
     * 默认配置项
     *
     * 当 module.json 不存在或 config 字段为空时作为兜底返回
     */
    protected array $defaultConfig = [
        'name'        => '微信小程序',
        'description' => '微信小程序模块，提供页面配置、用户管理、分享功能',
        'version'     => '1.0.0',
        'author'      => 'RskyCMS',
        'icon'        => 'Cellphone',
        'sort'        => 50,
        'config'      => [
            'miniapp_appid'     => '',
            'miniapp_appsecret' => '',
            'miniapp_name'      => '',
            'use_wujie'         => false,
            'frontend_domain'   => '',
        ]
    ];

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
    }
}
