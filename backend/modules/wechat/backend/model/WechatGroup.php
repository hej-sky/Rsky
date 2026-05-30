<?php
namespace app\modules\wechat\model;

use think\Model;

class WechatGroup extends Model
{
    protected $name = 'wechat_group';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    public static function getAll()
    {
        return self::order('id', 'asc')->select();
    }

    public static function getList($page = 1, $limit = 10)
    {
        $query = self::order('id', 'asc');
        $total = $query->count();
        $list = $query->page($page, $limit)->select();
        return compact('total', 'list');
    }

    public static function getById($id)
    {
        return self::find($id);
    }

    public static function createGroup($data)
    {
        $insertData = [
            'name' => $data['name'],
            'count' => $data['count'] ?? 0,
            'create_time' => date('Y-m-d H:i:s'),
            'update_time' => date('Y-m-d H:i:s')
        ];
        
        $id = \think\facade\Db::name('wechat_group')->insertGetId($insertData);
        
        return self::find($id);
    }

    public static function updateGroup($id, $data)
    {
        $updateData = [];
        if (isset($data['name'])) {
            $updateData['name'] = $data['name'];
        }
        $updateData['update_time'] = date('Y-m-d H:i:s');
        
        \think\facade\Db::name('wechat_group')->where('id', $id)->update($updateData);
        
        return self::find($id);
    }

    public static function deleteGroup($id)
    {
        return self::destroy($id);
    }
}
