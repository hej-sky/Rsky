<?php

declare(strict_types=1);

namespace app\library\Storage;

/**
 * 存储相关异常
 *
 * 统一一个异常类，便于 UploadController 统一捕获后转成友好的 API 错误。
 * 上层不直接处理 AWS / Qiniu 的原生异常，避免泄露 SDK 内部信息。
 */
class StorageException extends \RuntimeException
{
}
