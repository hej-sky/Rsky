<?php

namespace app\controller\admin;

use app\model\Admin;
use app\model\User;
use app\model\Module;
use think\facade\Db;

class Dashboard extends BaseController
{
    public function stats()
    {
        $data = [
            'adminCount' => Admin::count(),
            'userCount' => User::count(),
            'modules' => []
        ];

        $modules = Module::where('status', 1)->select();

        foreach ($modules as $module) {
            $isInstalled = (bool)$module['is_installed'];
            $count = $isInstalled ? $this->getModuleCount($module['code']) : 0;
            $data['modules'][$module['code']] = [
                'name' => $module['name'],
                'count' => $count,
                'installed' => $isInstalled
            ];
        }

        return $this->success($data);
    }

    private function getModuleCount($code)
    {
        try {
            switch ($code) {
                case 'content':
                    $count = Db::query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'content'");
                    return $count[0]['count'] > 0 ? \app\modules\content\model\Content::count() : 0;

                case 'page':
                    $count = Db::query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'page'");
                    return $count[0]['count'] > 0 ? \app\modules\page\model\Page::count() : 0;

                case 'category':
                    $count = Db::query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'category'");
                    return $count[0]['count'] > 0 ? \app\modules\content\model\Category::count() : 0;

                case 'guestbook':
                    $count = Db::query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'guestbook'");
                    return $count[0]['count'] > 0 ? \app\modules\guestbook\model\Guestbook::count() : 0;

                case 'advert':
                    $count = Db::query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'advert'");
                    return $count[0]['count'] > 0 ? \app\modules\advert\model\Advert::count() : 0;

                case 'friendlink':
                    $count = Db::query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'friendlink'");
                    return $count[0]['count'] > 0 ? \app\modules\friendlink\model\Friendlink::count() : 0;

                case 'tag':
                    $count = Db::query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'tag'");
                    return $count[0]['count'] > 0 ? \app\modules\tag\model\Tag::count() : 0;

                case 'wechat':
                    $count = Db::query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'wechat_user'");
                    return $count[0]['count'] > 0 ? \app\modules\wechat\model\WechatUser::count() : 0;

                default:
                    return 0;
            }
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function moduleStats($code)
    {
        $module = Module::where('code', $code)->where('is_installed', 1)->find();
        if (!$module) {
            return $this->error('模块未安装');
        }

        $count = $this->getModuleCount($code);
        return $this->success([
            'code' => $code,
            'name' => $module['name'],
            'count' => $count
        ]);
    }
}
