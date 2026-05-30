<?php

declare(strict_types=1);

namespace app\command;

use app\model\Module;
use think\console\Command;
use think\console\input\Argument;
use think\console\input\Option;

class RegisterModule extends Command
{
    protected function configure()
    {
        $this->setName('module:register')
            ->setDescription('注册 content 和 page 模块');
    }

    protected function execute($input, $output)
    {
        $this->output->info("开始注册模块...");

        try {
            // 注册 content 模块
            $contentModule = Module::where('code', 'content')->find();
            if (!$contentModule) {
                $contentModule = new Module();
                $contentModule->code = 'content';
                $contentModule->name = '内容管理';
                $contentModule->description = '内容管理模块，用于管理文章、新闻等内容发布';
                $contentModule->version = '1.0.0';
                $contentModule->author = 'RskyCMS';
                $contentModule->icon = 'Document';
                $contentModule->is_system = 1;
                $contentModule->sort = 11;
                $contentModule->is_installed = 1;
                $contentModule->status = 1;
                $contentModule->create_time = time();
                $contentModule->update_time = time();
                $contentModule->save();
                $this->output->info("✓ content 模块注册成功");
            } else {
                $contentModule->is_installed = 1;
                $contentModule->status = 1;
                $contentModule->save();
                $this->output->info("✓ content 模块已更新");
            }

            // 注册 page 模块
            $pageModule = Module::where('code', 'page')->find();
            if (!$pageModule) {
                $pageModule = new Module();
                $pageModule->code = 'page';
                $pageModule->name = '单页管理';
                $pageModule->description = '单页管理模块，用于管理网站的单页面内容';
                $pageModule->version = '1.0.0';
                $pageModule->author = 'RskyCMS';
                $pageModule->icon = 'File';
                $pageModule->is_system = 1;
                $pageModule->sort = 10;
                $pageModule->is_installed = 1;
                $pageModule->status = 1;
                $pageModule->create_time = time();
                $pageModule->update_time = time();
                $pageModule->save();
                $this->output->info("✓ page 模块注册成功");
            } else {
                $pageModule->is_installed = 1;
                $pageModule->status = 1;
                $pageModule->save();
                $this->output->info("✓ page 模块已更新");
            }

            $this->output->info("所有模块注册完成！");
        } catch (\Exception $e) {
            $this->output->error("✗ 注册失败: " . $e->getMessage());
            $this->output->error("文件: " . $e->getFile() . ":" . $e->getLine());
        }
    }
}
