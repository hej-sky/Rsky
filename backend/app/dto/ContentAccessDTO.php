<?php
declare (strict_types = 1);

namespace app\dto;

/**
 * 内容权限配置数据传输对象
 */
class ContentAccessDTO
{
    public string $contentType;
    public int $targetId;
    public string $targetType;
    public string $accessType;
    public array $accessValue;
    public bool $allowGuestPreview;
    public int $previewLength;

    public static function fromRequest(array $data): self
    {
        $dto = new self();
        if (empty($data['content_type'])) throw new \InvalidArgumentException('内容类型不能为空');
        if (!isset($data['target_id']) || (int)$data['target_id'] <= 0) throw new \InvalidArgumentException('目标ID无效');
        if (empty($data['target_type'])) throw new \InvalidArgumentException('目标类型不能为空');
        if (empty($data['access_type'])) throw new \InvalidArgumentException('访问类型不能为空');
        
        $validAccessTypes = ['free', 'member', 'group', 'user'];
        if (!in_array($data['access_type'], $validAccessTypes)) throw new \InvalidArgumentException('无效的访问类型');
        
        $dto->contentType = $data['content_type'];
        $dto->targetId = (int)$data['target_id'];
        $dto->targetType = $data['target_type'];
        $dto->accessType = $data['access_type'];
        $dto->accessValue = (in_array($data['access_type'], ['group', 'user']) && is_array($data['access_value'] ?? null)) ? $data['access_value'] : [];
        $dto->allowGuestPreview = (bool)($data['allow_guest_preview'] ?? false);
        $dto->previewLength = (int)($data['preview_length'] ?? 0);
        return $dto;
    }
}
