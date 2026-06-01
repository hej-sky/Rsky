<?php
declare (strict_types = 1);

namespace app\dto;

/**
 * 批量权限配置数据传输对象
 */
class BatchAccessDTO
{
    public string $contentType;
    public array $targetIds;
    public string $targetType;
    public string $accessType;
    public array $accessValue;
    public bool $allowGuestPreview;
    public int $previewLength;

    public static function fromRequest(array $data): self
    {
        $dto = new self();
        if (empty($data['content_type'])) throw new \InvalidArgumentException('内容类型不能为空');
        if (empty($data['target_ids']) || !is_array($data['target_ids'])) throw new \InvalidArgumentException('请选择要设置权限的内容');
        if (empty($data['target_type'])) throw new \InvalidArgumentException('目标类型不能为空');
        if (empty($data['access_type'])) throw new \InvalidArgumentException('访问类型不能为空');
        
        $dto->contentType = $data['content_type'];
        $dto->targetIds = array_map('intval', $data['target_ids']);
        $dto->targetType = $data['target_type'];
        $dto->accessType = $data['access_type'];
        $dto->accessValue = $data['access_value'] ?? [];
        $dto->allowGuestPreview = (bool)($data['allow_guest_preview'] ?? false);
        $dto->previewLength = (int)($data['preview_length'] ?? 0);
        return $dto;
    }
}
