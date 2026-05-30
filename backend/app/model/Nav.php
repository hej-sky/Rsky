<?php

namespace app\model;

use think\Model;

class Nav extends Model
{
    protected $name = 'nav';
    protected $pk = 'catid';
    protected $autoWriteTimestamp = 'datetime';
    protected $createTime = 'create_time';
    protected $updateTime = false;

    public function children()
    {
        return $this->hasMany(Nav::class, 'parentid', 'catid');
    }

    public function parent()
    {
        return $this->belongsTo(Nav::class, 'parentid', 'catid');
    }

    public function getDisplayTextAttr($value, $data)
    {
        return $data['display'] == 1 ? '显示' : '隐藏';
    }

    public function getTypeTextAttr($value, $data)
    {
        $types = [0 => '列表', 1 => '单页', 2 => '外链'];
        return $types[$data['type']] ?? '列表';
    }

    public static function buildTree($data, $parentId = 0)
    {
        $tree = [];
        foreach ($data as $item) {
            if ($item['parentid'] == $parentId) {
                $children = self::buildTree($data, $item['catid']);
                if ($children) {
                    $item['children'] = $children;
                }
                $tree[] = $item;
            }
        }
        return $tree;
    }

    public static function updateArrParentId($catid)
    {
        $nav = self::find($catid);
        if (!$nav) return;

        $arrparentid = '0';
        if ($nav->parentid > 0) {
            $parent = self::find($nav->parentid);
            if ($parent) {
                $arrparentid = $parent->arrparentid . ',' . $parent->catid;
            }
        }
        $nav->arrparentid = $arrparentid;
        $nav->save();

        self::updateArrChildId($nav->parentid);
    }

    public static function updateArrChildId($parentid)
    {
        if ($parentid == 0) return;

        $children = self::where('parentid', $parentid)->column('catid');
        $parent = self::find($parentid);
        if ($parent) {
            $parent->arrchildid = implode(',', $children);
            $parent->save();
        }
    }
}
