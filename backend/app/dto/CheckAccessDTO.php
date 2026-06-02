<?php
declare (strict_types = 1);

namespace app\dto;

/**
 * 权限检查数据传输对象
 */
class CheckAccessDTO
{
    public string $contentType;
    public int $targetId;
    public string $targetType;
    public ?int $userId;

    public static function fromRequest(array $data): self
    {
        $dto = new self();
        $dto->contentType = $data['content_type'] ?? 'content';
        $dto->targetId = (int)($data['target_id'] ?? 0);
        $dto->targetType = $data['target_type'] ?? 'content';
        $dto->userId = isset($data['user_id']) && $data['user_id'] > 0 ? (int)$data['user_id'] : null;
        return $dto;
    }
}
