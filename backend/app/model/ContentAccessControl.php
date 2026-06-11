<?php

namespace app\model;

use think\Model;

/**
 * 内容访问权限配置模型
 * 
 * 功能说明:
 * 1. 管理内容/单页的访问权限规则
 * 2. 支持多种访问类型（免费、会员、指定组、指定用户）
 * 3. 支持内容预览功能配置
 */
class ContentAccessControl extends Model
{
    // 设置数据表名称
    protected $name = 'content_access_control';
    
    // 开启自动写入时间戳
    protected $autoWriteTimestamp = true;
    
    // 设置创建时间字段
    protected $createTime = 'create_time';
    
    // 设置更新时间字段
    protected $updateTime = 'update_time';

    /**
     * 访问类型常量定义
     * 
     * 用于统一访问类型的值，避免硬编码字符串
     */
    const ACCESS_TYPE_FREE = 'free';           // 免费公开，所有人可访问
    const ACCESS_TYPE_MEMBER = 'member';       // 所有会员可访问（登录用户）
    const ACCESS_TYPE_GROUP = 'group';         // 指定会员组可访问
    const ACCESS_TYPE_USER = 'user';           // 指定用户可访问

    /**
     * 获取访问类型文本
     * 
     * @param mixed $value 字段值
     * @param array $data 完整数据
     * @return string 访问类型描述
     */
    public function getAccessTypeTextAttr($value, $data)
    {
        // 定义访问类型映射表
        $types = [
            self::ACCESS_TYPE_FREE => '免费公开',
            self::ACCESS_TYPE_MEMBER => '所有会员',
            self::ACCESS_TYPE_GROUP => '指定会员组',
            self::ACCESS_TYPE_USER => '指定用户'
        ];
        // 返回对应的类型文本，找不到则返回'未知'
        return $types[$data['access_type']] ?? '未知';
    }

    /**
     * 获取内容类型文本
     * 
     * @param mixed $value 字段值
     * @param array $data 完整数据
     * @return string 内容类型描述
     */
    public function getContentTypeTextAttr($value, $data)
    {
        $types = [
            'content' => '内容',
            'page' => '单页'
        ];
        return $types[$data['content_type']] ?? '未知';
    }

    /**
     * 获取目标类型文本
     * 
     * @param mixed $value 字段值
     * @param array $data 完整数据
     * @return string 目标类型描述
     */
    public function getTargetTypeTextAttr($value, $data)
    {
        $types = [
            'category' => '栏目',
            'content' => '内容',
            'page' => '单页'
        ];
        return $types[$data['target_type']] ?? '未知';
    }

    /**
     * 获取访问配置值（数组形式）
     * 
     * 将JSON字符串解析为数组，方便程序使用
     * 
     * @param mixed $value 字段值
     * @param array $data 完整数据
     * @return array 访问配置数组
     */
    public function getAccessValueArrAttr($value, $data)
    {
        // 如果access_value为空，返回空数组
        if (empty($data['access_value'])) {
            return [];
        }
        
        // 解析JSON字符串为数组
        $result = json_decode($data['access_value'], true);
        // 解析失败返回空数组
        return is_array($result) ? $result : [];
    }

    /**
     * 设置访问配置值
     * 
     * 将数组转换为JSON字符串存储到数据库
     * 
     * @param mixed $value 要设置的值（数组或JSON字符串）
     * @return string JSON格式的字符串
     */
    public function setAccessValueAttr($value)
    {
        // 如果是数组，转换为JSON
        if (is_array($value)) {
            // JSON_UNESCAPED_UNICODE保证中文不被转义
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }
        // 否则直接返回（已经是字符串）
        return $value;
    }

    /**
     * 关联配置的目标内容
     * 
     * 根据content_type和target_type动态关联到对应的内容模型
     * 
     * @return \think\Model|null 内容对象或null
     */
    public function targetContent()
    {
        // 根据内容类型返回对应的模型
        if ($this->content_type === 'content') {
            return $this->belongsTo(\app\modules\content\model\Content::class, 'target_id', 'id');
        } elseif ($this->content_type === 'page') {
            return $this->belongsTo(\app\modules\page\model\Page::class, 'target_id', 'id');
        }
        return null;
    }

    /**
     * 创建或更新内容权限配置
     * 
     * 静态方法，用于快速设置内容的访问权限
     * 
     * @param string $contentType 内容类型（content/page）
     * @param int $targetId 目标ID
     * @param string $targetType 目标类型（category/content/page）
     * @param string $accessType 访问类型（free/member/group/user）
     * @param array $accessValue 访问配置值（会员组ID列表或用户ID列表）
     * @param bool $allowPreview 是否允许预览
     * @param int $previewLength 预览长度
     * @return array 操作结果
     */
    public static function setAccess(
        string $contentType,
        int $targetId,
        string $targetType,
        string $accessType = 'free',
        array $accessValue = [],
        bool $allowPreview = false,
        int $previewLength = 0
    ): array {
        // 参数验证
        if (!in_array($accessType, [self::ACCESS_TYPE_FREE, self::ACCESS_TYPE_MEMBER, self::ACCESS_TYPE_GROUP, self::ACCESS_TYPE_USER])) {
            return ['success' => false, 'message' => '无效的访问类型'];
        }
        
        // 查找是否已存在配置
        $control = self::where('content_type', $contentType)
            ->where('target_id', $targetId)
            ->where('target_type', $targetType)
            ->find();
        
        // 准备数据
        $data = [
            'content_type' => $contentType,
            'target_id' => $targetId,
            'target_type' => $targetType,
            'access_type' => $accessType,
            'access_value' => $accessValue,
            'allow_guest_preview' => $allowPreview ? 1 : 0,
            'preview_length' => $previewLength
        ];
        
        if ($control) {
            // 更新已有配置
            $control->save($data);
            return ['success' => true, 'message' => '权限配置更新成功', 'id' => $control->id];
        } else {
            // 创建新配置
            $control = self::create($data);
            return ['success' => true, 'message' => '权限配置创建成功', 'id' => $control->id];
        }
    }

    /**
     * 获取内容权限配置
     * 
     * 静态方法，查询指定内容的访问权限配置
     * 
     * @param string $contentType 内容类型
     * @param int $targetId 目标ID
     * @param string $targetType 目标类型
     * @return ContentAccessControl|null 权限配置对象或null
     */
    public static function getAccess(string $contentType, int $targetId, string $targetType = 'content')
    {
        return self::where('content_type', $contentType)
            ->where('target_id', $targetId)
            ->where('target_type', $targetType)
            ->find();
    }

    /**
     * 删除内容权限配置
     * 
     * 静态方法，删除指定内容的权限配置（恢复为默认公开）
     * 
     * @param string $contentType 内容类型
     * @param int $targetId 目标ID
     * @param string $targetType 目标类型
     * @return bool 操作是否成功
     */
    public static function removeAccess(string $contentType, int $targetId, string $targetType = 'content'): bool
    {
        $control = self::where('content_type', $contentType)
            ->where('target_id', $targetId)
            ->where('target_type', $targetType)
            ->find();
        
        if ($control) {
            $control->delete();
            return true;
        }
        return false;
    }

    /**
     * 批量设置内容权限
     * 
     * 静态方法，用于批量操作多个内容的权限配置
     * 
     * @param string $contentType 内容类型
     * @param array $targetIds 目标ID列表
     * @param string $targetType 目标类型
     * @param string $accessType 访问类型
     * @param array $accessValue 访问配置值
     * @param bool $allowPreview 是否允许预览
     * @param int $previewLength 预览长度
     * @return array 操作结果
     */
    public static function batchSetAccess(
        string $contentType,
        array $targetIds,
        string $targetType,
        string $accessType = 'free',
        array $accessValue = [],
        bool $allowPreview = false,
        int $previewLength = 0
    ): array {
        $successCount = 0;
        $failCount = 0;
        
        foreach ($targetIds as $targetId) {
            $result = self::setAccess(
                $contentType,
                (int)$targetId,
                $targetType,
                $accessType,
                $accessValue,
                $allowPreview,
                $previewLength
            );
            
            if ($result['success']) {
                $successCount++;
            } else {
                $failCount++;
            }
        }
        
        return [
            'success' => true,
            'message' => "批量设置完成，成功{$successCount}个，失败{$failCount}个",
            'success_count' => $successCount,
            'fail_count' => $failCount
        ];
    }

    /**
     * 检查访问权限
     * 
     * 静态方法，验证用户是否有权限访问指定内容
     * 
     * @param string $contentType 内容类型
     * @param int $targetId 目标ID
     * @param string $targetType 目标类型
     * @param int|null $userId 用户ID，null表示未登录
     * @return array 检查结果 ['allowed' => bool, 'reason' => string, 'preview' => array]
     */
    public static function checkAccess(
        string $contentType,
        int $targetId,
        string $targetType,
        ?int $userId = null
    ): array {
        // 查询权限配置
        $control = self::getAccess($contentType, $targetId, $targetType);
        $noPreview = ['allowed' => false, 'length' => 0];
        
        // 没有配置，默认允许访问
        if (!$control) {
            return ['allowed' => true, 'reason' => '公开内容', 'preview' => $noPreview];
        }
        
        // 免费内容，允许访问
        if ($control->access_type === self::ACCESS_TYPE_FREE) {
            return ['allowed' => true, 'reason' => '免费公开', 'preview' => $noPreview];
        }
        
        // 未登录用户
        if (!$userId) {
            // 检查是否允许预览
            if ($control->allow_guest_preview && $control->preview_length > 0) {
                return [
                    'allowed' => false,
                    'reason' => '需要登录',
                    'preview' => [
                        'allowed' => true,
                        'length' => $control->preview_length,
                        'is_guest' => true
                    ]
                ];
            }
            return ['allowed' => false, 'reason' => '需要登录才能访问', 'preview' => $noPreview];
        }
        
        // 获取用户信息
        $user = User::find($userId);
        if (!$user || $user->status != 1) {
            return ['allowed' => false, 'reason' => '账户状态异常', 'preview' => $noPreview];
        }
        
        // 根据访问类型检查权限
        switch ($control->access_type) {
            case self::ACCESS_TYPE_MEMBER:
                // 所有登录用户可访问
                return ['allowed' => true, 'reason' => '会员内容', 'preview' => $noPreview];
                
            case self::ACCESS_TYPE_GROUP:
                // 检查用户是否属于指定会员组
                $groupIds = $control->access_value_arr;
                foreach ($groupIds as $groupId) {
                    if (UserGroupRelation::isUserInGroup($userId, (int)$groupId)) {
                        return ['allowed' => true, 'reason' => '会员组权限', 'preview' => $noPreview];
                    }
                }
                return ['allowed' => false, 'reason' => '不在允许的会员组中', 'preview' => $noPreview];
                
            case self::ACCESS_TYPE_USER:
                // 检查是否是指定用户
                $allowedUserIds = $control->access_value_arr;
                if (in_array($userId, $allowedUserIds)) {
                    return ['allowed' => true, 'reason' => '指定用户权限', 'preview' => $noPreview];
                }
                return ['allowed' => false, 'reason' => '不在允许的用户列表中', 'preview' => $noPreview];
                
            default:
                return ['allowed' => false, 'reason' => '未知权限类型', 'preview' => $noPreview];
        }
    }

    /**
     * 获取内容预览文本
     * 
     * 根据配置的预览长度截取内容
     * 
     * @param string $content 完整内容
     * @param int $previewLength 预览长度
     * @return string 预览文本
     */
    public static function getPreviewText(string $content, int $previewLength): string
    {
        if ($previewLength <= 0) {
            return '';
        }
        
        // 清除HTML标签
        $text = strip_tags($content);
        
        // 截取指定长度
        if (mb_strlen($text) > $previewLength) {
            return mb_substr($text, 0, $previewLength) . '...';
        }
        
        return $text;
    }
}
