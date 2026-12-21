<?php

namespace app\modules\advert\model;

use think\Model;

/**
 * 广告模型
 * 
 * @package app\modules\advert\model
 */
class Advert extends Model
{
    /**
     * 表名
     * @var string
     */
    protected $name = 'advert';
    
    /**
     * 是否自动写入时间戳
     * @var bool
     */
    protected $autoWriteTimestamp = false;

    /**
     * 关联广告位
     * 
     * @return \think\model\relation\BelongsTo
     */
    public function position()
    {
        return $this->belongsTo(\app\modules\advert\model\AdvertPosition::class, 'position_id');
    }

    /**
     * 类型映射
     * @var array
     */
    protected $typeMap = [
        'image' => '图片',
        'text' => '文字',
        'code' => '代码'
    ];

    /**
     * 获取类型名称（访问器）
     * 
     * @param mixed $value
     * @param array $data
     * @return string
     */
    public function getTypeNameAttr($value, $data)
    {
        return $this->typeMap[$data['type']] ?? '未知';
    }

    /**
     * 获取状态文本（访问器）
     * 
     * @param mixed $value
     * @param array $data
     * @return string
     */
    public function getStatusTextAttr($value, $data)
    {
        return $data['status'] == 1 ? '启用' : '禁用';
    }

    /**
     * 获取创建时间（访问器）
     * 
     * @param int $value
     * @return string
     */
    public function getCreateTimeAttr($value)
    {
        if (!$value) {
            return '';
        }
        if (is_object($value) && method_exists($value, 'format')) {
            return $value->format('Y-m-d H:i:s');
        }
        return date('Y-m-d H:i:s', $value);
    }

    /**
     * 获取开始时间（访问器）
     * 
     * @param int $value
     * @return string
     */
    public function getStartTimeAttr($value)
    {
        if (!$value) {
            return '';
        }
        if (is_object($value) && method_exists($value, 'format')) {
            return $value->format('Y-m-d H:i:s');
        }
        return date('Y-m-d H:i:s', $value);
    }

    /**
     * 获取结束时间（访问器）
     * 
     * @param int $value
     * @return string
     */
    public function getEndTimeAttr($value)
    {
        if (!$value) {
            return '';
        }
        if (is_object($value) && method_exists($value, 'format')) {
            return $value->format('Y-m-d H:i:s');
        }
        return date('Y-m-d H:i:s', $value);
    }

    /**
     * 按广告位ID获取广告
     * 
     * @param int $positionId
     * @return \think\Collection
     */
    public static function getByPosition(int $positionId)
    {
        return self::getActiveList($positionId);
    }

    /**
     * 获取有效的广告列表
     * 
     * 筛选条件：状态启用、在投放时间范围内
     * 
     * @param int|null $positionId
     * @param string|null $type 广告类型过滤（image/text/code）
     * @return \think\Collection
     */
    public static function getActiveList($positionId = null, $type = null)
    {
        $query = self::where('status', 1);
        
        if ($positionId) {
            $query->where('position_id', $positionId);
        }
        
        if ($type) {
            $query->where('type', $type);
        }
        
        $now = time();
        $query->where(function($q) use ($now) {
            $q->where('start_time', 0)->whereOr('start_time', '<=', $now);
        })->where(function($q) use ($now) {
            $q->where('end_time', 0)->whereOr('end_time', '>=', $now);
        });
        
        return $query->order('sort', 'asc')->select();
    }

    /**
     * 按广告位标识获取广告
     * 
     * @param string $slug
     * @param string|null $type 广告类型过滤
     * @return array|null
     */
    public static function getBySlug(string $slug, ?string $type = null)
    {
        $position = AdvertPosition::where('slug', $slug)->where('status', 1)->find();
        if (!$position) {
            return null;
        }
        
        return [
            'position' => $position,
            'adverts' => self::getActiveList($position->id, $type)
        ];
    }

    /**
     * 增加点击次数
     *
     * 使用原子自增（UPDATE ... SET clicks = clicks + 1），
     * 避免并发点击时「读-改-写」丢计数。
     *
     * @return bool
     */
    public function incrementClicks()
    {
        return self::where('id', $this->id)->inc('clicks')->update() > 0;
    }

    /**
     * 增加点击次数（简写）
     *
     * @return void
     */
    public function incrementClick()
    {
        self::where('id', $this->id)->inc('clicks')->update();
    }
}
