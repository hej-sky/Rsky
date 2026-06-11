<?php
declare (strict_types = 1);

namespace app\service;

use app\model\ContentAccessControl;
use app\model\User;
use app\model\UserGroupRelation;
use app\dto\ContentAccessDTO;
use app\dto\BatchAccessDTO;
use app\dto\CheckAccessDTO;

/**
 * 内容访问权限服务
 * 
 * 负责内容/单页访问权限的所有业务逻辑
 * 从 ContentAccessControl 模型中剥离服务逻辑
 */
class ContentAccessService
{
    /**
     * 创建或更新内容权限配置
     */
    public function setAccess(ContentAccessDTO $dto): array
    {
        $control = ContentAccessControl::where('content_type', $dto->contentType)
            ->where('target_id', $dto->targetId)->where('target_type', $dto->targetType)->find();
        
        $data = [
            'content_type' => $dto->contentType, 'target_id' => $dto->targetId,
            'target_type' => $dto->targetType, 'access_type' => $dto->accessType,
            'access_value' => $dto->accessValue,
            'allow_guest_preview' => $dto->allowGuestPreview ? 1 : 0,
            'preview_length' => $dto->previewLength,
        ];
        
        if ($control) {
            $control->save($data);
            return ['success' => true, 'message' => '权限配置更新成功', 'id' => $control->id];
        }
        $control = ContentAccessControl::create($data);
        return ['success' => true, 'message' => '权限配置创建成功', 'id' => $control->id];
    }

    /**
     * 批量设置内容权限
     */
    public function batchSetAccess(BatchAccessDTO $dto): array
    {
        $successCount = 0; $failCount = 0;
        foreach ($dto->targetIds as $targetId) {
            $accessDTO = new ContentAccessDTO();
            $accessDTO->contentType = $dto->contentType;
            $accessDTO->targetId = (int)$targetId;
            $accessDTO->targetType = $dto->targetType;
            $accessDTO->accessType = $dto->accessType;
            $accessDTO->accessValue = $dto->accessValue;
            $accessDTO->allowGuestPreview = $dto->allowGuestPreview;
            $accessDTO->previewLength = $dto->previewLength;
            $result = $this->setAccess($accessDTO);
            $result['success'] ? $successCount++ : $failCount++;
        }
        return ['success' => true, 'message' => "批量设置完成，成功{$successCount}个，失败{$failCount}个", 'success_count' => $successCount, 'fail_count' => $failCount];
    }

    /**
     * 获取内容权限配置
     */
    public function getAccess(string $contentType, int $targetId, string $targetType = 'content'): ?ContentAccessControl
    {
        return ContentAccessControl::where('content_type', $contentType)->where('target_id', $targetId)->where('target_type', $targetType)->find();
    }

    /**
     * 删除内容权限配置
     */
    public function removeAccess(string $contentType, int $targetId, string $targetType = 'content'): bool
    {
        $control = $this->getAccess($contentType, $targetId, $targetType);
        if ($control) { $control->delete(); return true; }
        return false;
    }

    /**
     * 检查用户访问权限
     */
    public function checkAccess(CheckAccessDTO $dto): array
    {
        $control = $this->getAccess($dto->contentType, $dto->targetId, $dto->targetType);
        $noPreview = ['allowed' => false, 'length' => 0];
        if (!$control) return ['allowed' => true, 'reason' => '公开内容', 'preview' => $noPreview];
        if ($control->access_type === ContentAccessControl::ACCESS_TYPE_FREE) return ['allowed' => true, 'reason' => '免费公开', 'preview' => $noPreview];
        if (!$dto->userId) {
            if ($control->allow_guest_preview && $control->preview_length > 0) {
                return ['allowed' => false, 'reason' => '需要登录', 'preview' => ['allowed' => true, 'length' => $control->preview_length, 'is_guest' => true]];
            }
            return ['allowed' => false, 'reason' => '需要登录才能访问', 'preview' => $noPreview];
        }
        $user = User::find($dto->userId);
        if (!$user || $user->status != 1) return ['allowed' => false, 'reason' => '账户状态异常', 'preview' => $noPreview];
        
        switch ($control->access_type) {
            case ContentAccessControl::ACCESS_TYPE_MEMBER:
                return ['allowed' => true, 'reason' => '会员内容', 'preview' => $noPreview];
            case ContentAccessControl::ACCESS_TYPE_GROUP:
                foreach ($control->access_value_arr as $groupId) {
                    if (UserGroupRelation::isUserInGroup($dto->userId, (int)$groupId)) return ['allowed' => true, 'reason' => '会员组权限', 'preview' => $noPreview];
                }
                return ['allowed' => false, 'reason' => '不在允许的会员组中', 'preview' => $noPreview];
            case ContentAccessControl::ACCESS_TYPE_USER:
                return in_array($dto->userId, $control->access_value_arr) ? ['allowed' => true, 'reason' => '指定用户权限', 'preview' => $noPreview] : ['allowed' => false, 'reason' => '不在允许的用户列表中', 'preview' => $noPreview];
            default:
                return ['allowed' => false, 'reason' => '未知权限类型', 'preview' => $noPreview];
        }
    }

    /**
     * 获取内容预览文本
     */
    public function getPreviewText(string $content, int $previewLength): string
    {
        if ($previewLength <= 0) return '';
        $text = strip_tags($content);
        return mb_strlen($text) > $previewLength ? mb_substr($text, 0, $previewLength) . '...' : $text;
    }
}
