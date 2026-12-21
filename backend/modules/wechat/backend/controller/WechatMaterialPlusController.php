<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;
use think\facade\Log;

/**
 * 微信永久素材增强控制器
 *
 * 处理永久素材的上传、列表、删除、详情、统计、下载等功能。
 * 已有的 WechatMaterialController 处理临时素材和本地记录，
 * 此控制器专注于永久素材的高级操作。
 */
class WechatMaterialPlusController extends \app\BaseController
{
    /**
     * 允许的素材类型
     */
    protected array $allowedTypes = ['image', 'voice', 'video', 'thumb'];

    /**
     * 各类型文件大小限制（单位：字节）
     * image: 10MB, voice: 2MB/60s, video: 10MB, thumb: 64KB
     */
    protected array $sizeLimits = [
        'image' => 10 * 1024 * 1024,
        'voice' => 2 * 1024 * 1024,
        'video' => 10 * 1024 * 1024,
        'thumb' => 64 * 1024,
    ];

    /**
     * 各类型允许的文件扩展名
     */
    protected array $extMapping = [
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'bmp'],
        'voice' => ['amr', 'mp3'],
        'video' => ['mp4'],
        'thumb' => ['jpg', 'jpeg'],
    ];

    /**
     * 从微信获取永久素材列表
     *
     * 接收参数: type(image/voice/video/thumb), offset, count
     * 调用 WechatApi::batchGetPermanentMedia 获取远程素材列表。
     */
    public function list()
    {
        try {
            $type = request()->get('type', 'image');
            $offset = (int) request()->get('offset', 0);
            $count = (int) request()->get('count', 20);

            if (!in_array($type, $this->allowedTypes)) {
                return $this->error('无效的素材类型，仅支持 ' . implode('/', $this->allowedTypes));
            }

            $count = min($count, 20);

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->batchGetPermanentMedia($offset, $count, $type);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('获取永久素材列表失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $data = $result['data'] ?? [];
            $items = $data['item'] ?? [];
            $totalCount = $data['total_count'] ?? 0;
            $itemCount = $data['item_count'] ?? 0;

            return $this->success([
                'list' => $items,
                'total' => $totalCount,
                'count' => $itemCount,
            ]);
        } catch (\Exception $e) {
            Log::error('获取永久素材列表异常: ' . $e->getMessage());
            return $this->error('获取永久素材列表失败: ' . $e->getMessage());
        }
    }

    /**
     * 上传永久素材（图片/缩略图）
     *
     * 接收文件: file
     * 接收参数: type, title(图文标题，仅图文需要), introduction(简介)
     * 验证文件类型和大小后上传到微信永久素材库，并保存到本地记录。
     */
    public function uploadPermanent()
    {
        try {
            $file = request()->file('file');
            if (!$file) {
                return $this->error('请选择要上传的文件');
            }

            $type = request()->post('type', 'image');
            $title = request()->post('title', '');
            $introduction = request()->post('introduction', '');

            if (!in_array($type, $this->allowedTypes)) {
                return $this->error('无效的素材类型');
            }

            // 验证文件类型
            $ext = strtolower($file->extension());
            $allowedExts = $this->extMapping[$type] ?? [];
            if (!in_array($ext, $allowedExts)) {
                return $this->error('不支持的文件类型，' . $type . ' 类型仅支持 ' . implode('/', $allowedExts));
            }

            // 验证文件大小
            $maxSize = $this->sizeLimits[$type] ?? 10 * 1024 * 1024;
            $fileSize = $file->getSize();
            if ($fileSize > $maxSize) {
                return $this->error('文件大小超过限制，' . $type . ' 类型最大 ' . ($maxSize / 1024 / 1024) . 'MB');
            }

            // move 前先保存文件信息（move 后原临时文件被移走，getSize/getOriginalName 会失败）
            $originalName = $file->getOriginalName();

            // 保存到临时目录
            $tempDir = app()->getRootPath() . 'runtime/wechat_material/';
            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0755, true);
            }
            $localPath = $tempDir . uniqid('perm_') . '.' . $ext;
            $file->move(dirname($localPath), basename($localPath));

            // 上传到微信永久素材
            $wechatApi = WechatApi::getInstance();
            $uploadResult = $wechatApi->uploadPermanentMedia($localPath, $type, $title, $introduction);

            // 清理临时文件
            if (file_exists($localPath)) {
                @unlink($localPath);
            }

            if (($uploadResult['errcode'] ?? 0) !== 0) {
                return $this->error('上传永久素材失败: ' . ($uploadResult['errmsg'] ?? '未知错误'));
            }

            $mediaId = $uploadResult['data']['media_id'] ?? '';
            $url = $uploadResult['data']['url'] ?? '';

            // 保存到本地 wechat_material 表
            Db::name('wechat_material')->insert([
                'title' => $title ?: $originalName,
                'type' => $type,
                'url' => $url,
                'media_id' => $mediaId,
                'thumb_url' => $url,
                'file_size' => $fileSize,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success([
                'media_id' => $mediaId,
                'url' => $url,
            ], '上传永久素材成功');
        } catch (\Exception $e) {
            Log::error('上传永久素材异常: ' . $e->getMessage());
            return $this->error('上传永久素材失败: ' . $e->getMessage());
        }
    }

    /**
     * 上传永久视频素材
     *
     * 接收文件: video_file, thumb_file
     * 接收参数: title, introduction
     * 视频需要先上传缩略图，再上传视频主体。
     */
    public function uploadVideoPermanent()
    {
        try {
            $videoFile = request()->file('video_file');
            $thumbFile = request()->file('thumb_file');
            $title = request()->post('title', '');
            $introduction = request()->post('introduction', '');

            if (!$videoFile) {
                return $this->error('请选择视频文件');
            }
            if (!$thumbFile) {
                return $this->error('请选择视频缩略图文件');
            }

            // 验证视频文件
            $videoExt = strtolower($videoFile->extension());
            if ($videoExt !== 'mp4') {
                return $this->error('视频文件仅支持 mp4 格式');
            }
            $videoSize = $videoFile->getSize();
            if ($videoSize > $this->sizeLimits['video']) {
                return $this->error('视频文件大小不能超过 10MB');
            }
            $videoOriginalName = $videoFile->getOriginalName();

            // 验证缩略图文件
            $thumbExt = strtolower($thumbFile->extension());
            if (!in_array($thumbExt, ['jpg', 'jpeg'])) {
                return $this->error('缩略图仅支持 jpg/jpeg 格式');
            }
            if ($thumbFile->getSize() > $this->sizeLimits['thumb']) {
                return $this->error('缩略图大小不能超过 64KB');
            }

            // 保存到临时目录
            $tempDir = app()->getRootPath() . 'runtime/wechat_material/';
            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0755, true);
            }

            $videoPath = $tempDir . uniqid('vid_') . '.mp4';
            $videoFile->move(dirname($videoPath), basename($videoPath));

            $thumbPath = $tempDir . uniqid('thumb_') . '.' . $thumbExt;
            $thumbFile->move(dirname($thumbPath), basename($thumbPath));

            // 上传视频永久素材
            $wechatApi = WechatApi::getInstance();
            $uploadResult = $wechatApi->uploadPermanentMedia($videoPath, 'video', $title, $introduction);

            // 清理临时文件
            if (file_exists($videoPath)) {
                @unlink($videoPath);
            }
            if (file_exists($thumbPath)) {
                @unlink($thumbPath);
            }

            if (($uploadResult['errcode'] ?? 0) !== 0) {
                return $this->error('上传永久视频素材失败: ' . ($uploadResult['errmsg'] ?? '未知错误'));
            }

            $mediaId = $uploadResult['data']['media_id'] ?? '';
            $url = $uploadResult['data']['url'] ?? '';

            // 保存到本地
            Db::name('wechat_material')->insert([
                'title' => $title ?: $videoOriginalName,
                'type' => 'video',
                'url' => $url,
                'media_id' => $mediaId,
                'thumb_url' => '',
                'file_size' => $videoSize,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success([
                'media_id' => $mediaId,
                'url' => $url,
            ], '上传永久视频素材成功');
        } catch (\Exception $e) {
            Log::error('上传永久视频素材异常: ' . $e->getMessage());
            return $this->error('上传永久视频素材失败: ' . $e->getMessage());
        }
    }

    /**
     * 上传永久语音素材
     *
     * 接收文件: file
     * 接收参数: introduction(简介，可选)
     * 调用 WechatApi::uploadPermanentMedia 上传语音到永久素材库。
     */
    public function uploadVoicePermanent()
    {
        try {
            $file = request()->file('file');
            if (!$file) {
                return $this->error('请选择语音文件');
            }

            // 验证文件类型
            $ext = strtolower($file->extension());
            if (!in_array($ext, ['amr', 'mp3'])) {
                return $this->error('语音文件仅支持 amr/mp3 格式');
            }

            // 验证文件大小
            $fileSize = $file->getSize();
            if ($fileSize > $this->sizeLimits['voice']) {
                return $this->error('语音文件大小不能超过 2MB');
            }

            // move 前先保存文件信息
            $originalName = $file->getOriginalName();

            // 保存到临时目录
            $tempDir = app()->getRootPath() . 'runtime/wechat_material/';
            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0755, true);
            }
            $localPath = $tempDir . uniqid('voice_') . '.' . $ext;
            $file->move(dirname($localPath), basename($localPath));

            // 上传到微信永久素材
            $wechatApi = WechatApi::getInstance();
            $uploadResult = $wechatApi->uploadPermanentMedia($localPath, 'voice');

            // 清理临时文件
            if (file_exists($localPath)) {
                @unlink($localPath);
            }

            if (($uploadResult['errcode'] ?? 0) !== 0) {
                return $this->error('上传永久语音素材失败: ' . ($uploadResult['errmsg'] ?? '未知错误'));
            }

            $mediaId = $uploadResult['data']['media_id'] ?? '';
            $url = $uploadResult['data']['url'] ?? '';

            // 保存到本地
            Db::name('wechat_material')->insert([
                'title' => $originalName,
                'type' => 'voice',
                'url' => $url,
                'media_id' => $mediaId,
                'thumb_url' => '',
                'file_size' => $fileSize,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success([
                'media_id' => $mediaId,
                'url' => $url,
            ], '上传永久语音素材成功');
        } catch (\Exception $e) {
            Log::error('上传永久语音素材异常: ' . $e->getMessage());
            return $this->error('上传永久语音素材失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除永久素材
     *
     * 接收参数: media_id
     * 调用 WechatApi::deletePermanentMedia 删除微信侧素材，
     * 同时删除本地 wechat_material 记录。
     */
    public function delete()
    {
        try {
            $mediaId = request()->post('media_id', '');
            if (empty($mediaId)) {
                return $this->error('media_id不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->deletePermanentMedia($mediaId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('删除永久素材失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 删除本地记录
            Db::name('wechat_material')->where('media_id', $mediaId)->delete();

            return $this->success(null, '删除永久素材成功');
        } catch (\Exception $e) {
            Log::error('删除永久素材异常: ' . $e->getMessage());
            return $this->error('删除永久素材失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取永久素材详情
     *
     * 接收参数: media_id
     * 调用 WechatApi::getPermanentMedia 获取素材详细信息。
     */
    public function getDetail()
    {
        try {
            $mediaId = request()->get('media_id', '');
            if (empty($mediaId)) {
                return $this->error('media_id不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getPermanentMedia($mediaId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('获取素材详情失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 查询本地记录合并返回
            $localRecord = Db::name('wechat_material')
                ->where('media_id', $mediaId)
                ->find();

            $data = $result['data'] ?? [];
            if ($localRecord) {
                $data['local_record'] = $localRecord;
            }

            return $this->success($data);
        } catch (\Exception $e) {
            Log::error('获取永久素材详情异常: ' . $e->getMessage());
            return $this->error('获取永久素材详情失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取各类永久素材数量统计
     *
     * 调用 WechatApi::getPermanentMediaCount 获取素材总数，
     * 返回 image/voice/video/thumb 四种类型的数量。
     */
    public function getCount()
    {
        try {
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getPermanentMediaCount();

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('获取素材数量失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $data = $result['data'] ?? [];

            return $this->success([
                'image_count' => $data['image_count'] ?? 0,
                'voice_count' => $data['voice_count'] ?? 0,
                'video_count' => $data['video_count'] ?? 0,
                'thumb_count' => $data['thumb_count'] ?? 0,
                'total' => ($data['image_count'] ?? 0)
                    + ($data['voice_count'] ?? 0)
                    + ($data['video_count'] ?? 0)
                    + ($data['thumb_count'] ?? 0),
            ]);
        } catch (\Exception $e) {
            Log::error('获取永久素材数量异常: ' . $e->getMessage());
            return $this->error('获取永久素材数量失败: ' . $e->getMessage());
        }
    }

    /**
     * 下载永久素材到本地
     *
     * 接收参数: media_id, save_path(可选)
     * 调用 WechatApi::getPermanentMedia 获取素材URL后下载文件到本地。
     */
    public function download()
    {
        try {
            $mediaId = request()->get('media_id', '');
            if (empty($mediaId)) {
                return $this->error('media_id不能为空');
            }

            $savePath = request()->get('save_path', '');

            // 获取素材信息
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getPermanentMedia($mediaId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('获取素材信息失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $data = $result['data'] ?? [];
            $downloadUrl = $data['url'] ?? '';

            if (empty($downloadUrl)) {
                // 对于非图文类素材，URL可能在 content.url 中
                $downloadUrl = $data['content']['url'] ?? '';
            }

            if (empty($downloadUrl)) {
                return $this->error('素材下载链接为空');
            }

            // 安全(2026-12-19)：download 接口原先直接使用请求传入的 save_path（可任意目录写入）
            // 与 media_id 拼接文件名（可 ../ 穿越），存在任意文件写入风险。
            // 现改为：所有文件强制落在 runtime/wechat_material/ 下，只接受纯文件名，
            // 并拒绝脚本/可执行扩展名，文件名与扩展名均做白名单净化。
            $saveDir = app()->getRootPath() . 'runtime/wechat_material/';
            if (!is_dir($saveDir)) {
                mkdir($saveDir, 0755, true);
            }

            // 从URL推断文件扩展名（仅允许字母数字，最长 8 位）
            $ext = 'dat';
            $pathParts = pathinfo((string)parse_url($downloadUrl, PHP_URL_PATH));
            if (isset($pathParts['extension']) && preg_match('/^[a-zA-Z0-9]{1,8}$/', $pathParts['extension'])) {
                $ext = strtolower($pathParts['extension']);
            }

            $safeMediaId = preg_replace('/[^A-Za-z0-9_-]/', '_', (string)$mediaId);
            if (empty($savePath)) {
                $filename = 'media_' . $safeMediaId . '.' . $ext;
            } else {
                // 仅接受纯文件名：去掉所有路径部分（兼容 / 与 \），禁止目录穿越
                $name = basename(str_replace('\\', '/', trim((string)$savePath)));
                if ($name === '' || $name === '.' || $name === '..') {
                    return $this->error('save_path 不合法');
                }
                $nameExt = strtolower((string)pathinfo($name, PATHINFO_EXTENSION));
                $blockedExt = ['php', 'phtml', 'php5', 'phar', 'asp', 'aspx', 'jsp', 'exe', 'bat', 'cmd', 'sh', 'html', 'htm', 'svg', 'js'];
                if ($nameExt !== '' && in_array($nameExt, $blockedExt, true)) {
                    return $this->error('不允许保存该文件类型');
                }
                $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', $name);
                if ($filename === '' || $filename === '.' || $filename === '..') {
                    return $this->error('save_path 不合法');
                }
            }

            $savePath = $saveDir . $filename;

            // 下载文件（仅允许 http/https 远程地址）
            $scheme = strtolower((string)parse_url($downloadUrl, PHP_URL_SCHEME));
            if (!in_array($scheme, ['http', 'https'], true)) {
                return $this->error('素材下载链接协议不支持');
            }
            $content = @file_get_contents($downloadUrl);
            if ($content === false) {
                return $this->error('文件下载失败');
            }

            file_put_contents($savePath, $content);

            return $this->success([
                'save_path' => $savePath,
                'file_size' => filesize($savePath),
            ], '下载成功');
        } catch (\Exception $e) {
            Log::error('下载永久素材异常: ' . $e->getMessage());
            return $this->error('下载永久素材失败: ' . $e->getMessage());
        }
    }
}
