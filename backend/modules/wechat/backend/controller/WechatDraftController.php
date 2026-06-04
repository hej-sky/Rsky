<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;
use think\facade\Log;

/**
 * 微信草稿箱控制器
 *
 * 提供微信草稿的增删改查功能，支持从内容管理模块创建草稿。
 * 所有草稿操作均同步到本地 wechat_draft 表。
 */
class WechatDraftController extends \app\BaseController
{
    /**
     * 获取草稿列表
     *
     * 接收参数: offset(偏移量), count(数量)
     * 同时从微信API和本地表查询数据并合并返回。
     */
    public function list()
    {
        try {
            $offset = (int) request()->param('offset', 0);
            $count = (int) request()->param('count', 20);
            if ($count > 100) {
                $count = 100;
            }

            // 从微信API获取草稿列表
            $wechatApi = WechatApi::getInstance();
            $wechatResult = $wechatApi->batchGetDraft($offset, $count);

            // 从本地表获取草稿列表
            $localList = Db::name('wechat_draft')
                ->order('id', 'desc')
                ->limit($count)
                ->select()
                ->toArray();

            $apiItems = [];
            if (($wechatResult['errcode'] ?? 0) === 0 && isset($wechatResult['data']['item'])) {
                $apiItems = $wechatResult['data']['item'];
            }

            return $this->success([
                'wechat_total' => $wechatResult['data']['total_count'] ?? 0,
                'wechat_list' => $apiItems,
                'local_total' => count($localList),
                'local_list' => $localList,
            ]);
        } catch (\Exception $e) {
            Log::error('获取草稿列表异常: ' . $e->getMessage());
            return $this->error('获取草稿列表失败: ' . $e->getMessage());
        }
    }

    /**
     * 创建草稿
     *
     * 接收参数: articles(数组，每个元素包含 title, author, content, thumb_media_id,
     * digest, show_cover, content_source_url, need_open_comment, only_fans_can_comment)
     */
    public function create()
    {
        try {
            $articles = request()->param('articles', []);
            if (empty($articles) || !is_array($articles)) {
                return $this->error('articles参数不能为空');
            }

            // 规范化文章数据
            $articlesData = [];
            foreach ($articles as $article) {
                $articlesData[] = [
                    'title' => $article['title'] ?? '',
                    'author' => $article['author'] ?? '',
                    'content' => $article['content'] ?? '',
                    'thumb_media_id' => $article['thumb_media_id'] ?? '',
                    'digest' => $article['digest'] ?? '',
                    'show_cover' => $article['show_cover'] ?? 1,
                    'content_source_url' => $article['content_source_url'] ?? '',
                    'need_open_comment' => $article['need_open_comment'] ?? 0,
                    'only_fans_can_comment' => $article['only_fans_can_comment'] ?? 0,
                ];
            }

            // 调用微信API创建草稿
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->addDraft($articlesData);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('创建草稿失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $mediaId = $result['data']['media_id'] ?? '';
            if (empty($mediaId)) {
                return $this->error('草稿media_id获取失败');
            }

            // 保存到本地表（每篇文章一条记录）
            $localIds = [];
            foreach ($articlesData as $article) {
                $article['media_id'] = $mediaId;
                $article['create_time'] = date('Y-m-d H:i:s');
                $id = Db::name('wechat_draft')->insertGetId($article);
                $localIds[] = $id;
            }

            return $this->success([
                'media_id' => $mediaId,
                'local_ids' => $localIds,
            ], '草稿创建成功');
        } catch (\Exception $e) {
            Log::error('创建草稿异常: ' . $e->getMessage());
            return $this->error('创建草稿失败: ' . $e->getMessage());
        }
    }

    /**
     * 更新草稿
     *
     * 接收参数: media_id(草稿ID), index(文章位置从0开始), articles(文章数据)
     */
    public function update()
    {
        try {
            $mediaId = request()->param('media_id', '');
            $index = (int) request()->param('index', 0);
            $articles = request()->param('articles', []);

            if (empty($mediaId)) {
                return $this->error('media_id不能为空');
            }
            if (empty($articles) || !is_array($articles)) {
                return $this->error('articles参数不能为空');
            }

            // 调用微信API更新草稿
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->updateDraft($mediaId, $index, $articles);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('更新草稿失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 更新本地记录
            $article = $articles[0] ?? $articles;
            Db::name('wechat_draft')
                ->where('media_id', $mediaId)
                ->update([
                    'title' => $article['title'] ?? '',
                    'author' => $article['author'] ?? '',
                    'content' => $article['content'] ?? '',
                    'digest' => $article['digest'] ?? '',
                    'content_source_url' => $article['content_source_url'] ?? '',
                    'update_time' => date('Y-m-d H:i:s'),
                ]);

            return $this->success(null, '草稿更新成功');
        } catch (\Exception $e) {
            Log::error('更新草稿异常: ' . $e->getMessage());
            return $this->error('更新草稿失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取草稿详情
     *
     * 接收参数: media_id(微信草稿ID) 或 id(本地记录ID)
     */
    public function detail()
    {
        try {
            $mediaId = request()->param('media_id', '');
            $localId = (int) request()->param('id', 0);

            if (empty($mediaId) && $localId <= 0) {
                return $this->error('请提供media_id或id参数');
            }

            // 如果只有本地ID，先查询获取media_id
            if (empty($mediaId) && $localId > 0) {
                $localDraft = Db::name('wechat_draft')->find($localId);
                if (!$localDraft || empty($localDraft['media_id'])) {
                    return $this->error('草稿不存在');
                }
                $mediaId = $localDraft['media_id'];
            }

            // 调用微信API获取草稿详情
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getDraft($mediaId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('获取草稿详情失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 同时查询本地记录
            $localDraft = Db::name('wechat_draft')
                ->where('media_id', $mediaId)
                ->select()
                ->toArray();

            return $this->success([
                'wechat_detail' => $result['data'] ?? [],
                'local_draft' => $localDraft,
            ]);
        } catch (\Exception $e) {
            Log::error('获取草稿详情异常: ' . $e->getMessage());
            return $this->error('获取草稿详情失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除草稿
     *
     * 接收参数: media_id(微信草稿ID) 或 id(本地记录ID)
     */
    public function delete()
    {
        try {
            $mediaId = request()->param('media_id', '');
            $localId = (int) request()->param('id', 0);

            if (empty($mediaId) && $localId <= 0) {
                return $this->error('请提供media_id或id参数');
            }

            // 如果只有本地ID，先查询获取media_id
            if (empty($mediaId) && $localId > 0) {
                $localDraft = Db::name('wechat_draft')->find($localId);
                if (!$localDraft || empty($localDraft['media_id'])) {
                    return $this->error('草稿不存在');
                }
                $mediaId = $localDraft['media_id'];
            }

            // 调用微信API删除草稿
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->deleteDraft($mediaId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('删除草稿失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 删除本地记录
            Db::name('wechat_draft')->where('media_id', $mediaId)->delete();

            return $this->success(null, '草稿删除成功');
        } catch (\Exception $e) {
            Log::error('删除草稿异常: ' . $e->getMessage());
            return $this->error('删除草稿失败: ' . $e->getMessage());
        }
    }

    /**
     * 从内容管理模块创建草稿
     *
     * 接收参数: content_id(内容管理ID)
     * 从内容表读取标题、内容、缩略图等，上传缩略图到微信后创建草稿。
     */
    public function createFromContent()
    {
        try {
            $contentId = (int) request()->param('content_id', 0);
            if ($contentId <= 0) {
                return $this->error('content_id不能为空');
            }

            // 从内容管理表读取数据（假设表名为 content）
            $content = Db::name('content')->where('id', $contentId)->find();
            if (!$content) {
                return $this->error('内容不存在');
            }

            $thumbMediaId = '';
            // 如果内容缩略图存在，上传到微信获取 thumb_media_id
            if (!empty($content['thumb'])) {
                $thumbPath = $this->resolveImagePath($content['thumb']);
                if ($thumbPath && file_exists($thumbPath)) {
                    $wechatApi = WechatApi::getInstance();
                    $uploadResult = $wechatApi->uploadPermanentMedia($thumbPath, 'image');

                    if (($uploadResult['errcode'] ?? 0) === 0 && !empty($uploadResult['data']['media_id'])) {
                        $thumbMediaId = $uploadResult['data']['media_id'];
                    } else {
                        Log::warning('上传缩略图到微信失败: ' . json_encode($uploadResult));
                    }
                }
            }

            // 构建草稿文章数据
            $article = [
                [
                    'title' => $content['title'] ?? '未命名文章',
                    'author' => $content['author'] ?? '',
                    'content' => $content['content'] ?? '',
                    'thumb_media_id' => $thumbMediaId,
                    'digest' => $content['description'] ?? '',
                    'show_cover' => 1,
                    'content_source_url' => $content['url'] ?? '',
                    'need_open_comment' => 0,
                    'only_fans_can_comment' => 0,
                ]
            ];

            // 调用微信API创建草稿
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->addDraft($article);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('从内容创建草稿失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $mediaId = $result['data']['media_id'] ?? '';

            // 保存本地记录
            $localData = [
                'title' => $content['title'] ?? '未命名文章',
                'author' => $content['author'] ?? '',
                'content' => $content['content'] ?? '',
                'thumb_media_id' => $thumbMediaId,
                'digest' => $content['description'] ?? '',
                'media_id' => $mediaId,
                'create_time' => date('Y-m-d H:i:s'),
            ];
            $localId = Db::name('wechat_draft')->insertGetId($localData);

            return $this->success([
                'media_id' => $mediaId,
                'local_id' => $localId,
            ], '从内容创建草稿成功');
        } catch (\Exception $e) {
            Log::error('从内容创建草稿异常: ' . $e->getMessage());
            return $this->error('从内容创建草稿失败: ' . $e->getMessage());
        }
    }

    /**
     * 解析图片路径为本地物理路径
     */
    protected function resolveImagePath(string $imagePath): string
    {
        // 如果是绝对URL，尝试转换为本地路径
        if (strpos($imagePath, 'http') === 0) {
            $publicPath = root_path() . 'public';
            $imagePath = str_replace(request()->root() . '/', '', $imagePath);
            $imagePath = $publicPath . '/' . $imagePath;
        }

        // 如果是相对路径，拼接public路径
        if ($imagePath[0] === '/') {
            $imagePath = root_path() . 'public' . $imagePath;
        }

        return $imagePath;
    }
}
