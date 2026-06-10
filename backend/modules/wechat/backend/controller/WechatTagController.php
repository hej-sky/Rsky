<?php

namespace app\modules\wechat\backend\controller;

use app\modules\wechat\backend\service\WechatApi;
use think\facade\Db;
use think\facade\Log;

/**
 * 微信标签管理控制器
 */
class WechatTagController extends \app\BaseController
{
    /**
     * 获取标签列表
     *
     * 优先从微信API同步最新标签数据，同步后保存到本地 wechat_tag 表，
     * 最终返回本地标签列表供前端展示。
     */
    public function list()
    {
        try {
            // 从微信同步标签
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getTagList();

            if (($result['errcode'] ?? 0) === 0 && !empty($result['data']['tags'])) {
                // 同步到本地表
                $this->syncTagsToLocal($result['data']['tags']);
            } elseif (($result['errcode'] ?? 0) !== 0) {
                Log::warning('获取微信标签失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 返回本地标签列表
            $tags = Db::name('wechat_tag')->order('id', 'desc')->select()->toArray();

            return $this->success(['list' => $tags, 'total' => count($tags)]);
        } catch (\Exception $e) {
            Log::error('获取标签列表异常: ' . $e->getMessage());
            return $this->error('获取标签列表失败: ' . $e->getMessage());
        }
    }

    /**
     * 从微信同步标签
     *
     * 调用微信API获取标签列表，更新本地 wechat_tag 表（tag_id/name/count），
     * 返回同步的标签数量。
     */
    public function sync()
    {
        try {
            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getTagList();

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('获取微信标签失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $tags = $result['data']['tags'] ?? [];
            if (empty($tags)) {
                return $this->success(['count' => 0], '暂无需要同步的标签');
            }

            $count = $this->syncTagsToLocal($tags);

            return $this->success(['count' => $count], "成功同步 {$count} 个标签");
        } catch (\Exception $e) {
            Log::error('同步标签异常: ' . $e->getMessage());
            return $this->error('同步标签失败: ' . $e->getMessage());
        }
    }

    /**
     * 创建标签
     *
     * 接收参数: name - 标签名称
     * 调用微信API创建标签，成功后在本地 wechat_tag 表创建记录。
     */
    public function create()
    {
        try {
            $name = request()->post('name', '');
            if (empty($name)) {
                return $this->error('标签名称不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->createTag($name);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('创建微信标签失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $tagData = $result['data']['tag'] ?? [];
            $tagId = $tagData['id'] ?? 0;

            // 写入本地表
            Db::name('wechat_tag')->insert([
                'tag_id' => $tagId,
                'name' => $name,
                'count' => $tagData['count'] ?? 0,
                'create_time' => date('Y-m-d H:i:s'),
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success(['tag_id' => $tagId], '创建标签成功');
        } catch (\Exception $e) {
            Log::error('创建标签异常: ' . $e->getMessage());
            return $this->error('创建标签失败: ' . $e->getMessage());
        }
    }

    /**
     * 更新标签
     *
     * 接收参数: id - 本地记录ID, name - 新标签名称
     * 调用微信API更新标签，成功后更新本地记录。
     */
    public function update()
    {
        try {
            $id = request()->post('id');
            $name = request()->post('name', '');

            if (empty($id) || empty($name)) {
                return $this->error('参数不能为空');
            }

            // 查找本地记录获取微信 tag_id
            $localTag = Db::name('wechat_tag')->where('id', $id)->find();
            if (!$localTag) {
                return $this->error('标签记录不存在');
            }

            $tagId = (int) $localTag['tag_id'];

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->updateTag($tagId, $name);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('更新微信标签失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 更新本地记录
            Db::name('wechat_tag')->where('id', $id)->update([
                'name' => $name,
                'update_time' => date('Y-m-d H:i:s'),
            ]);

            return $this->success(null, '更新标签成功');
        } catch (\Exception $e) {
            Log::error('更新标签异常: ' . $e->getMessage());
            return $this->error('更新标签失败: ' . $e->getMessage());
        }
    }

    /**
     * 删除标签
     *
     * 接收参数: id - 本地记录ID
     * 调用微信API删除标签，成功后删除本地记录。
     */
    public function delete()
    {
        try {
            $id = request()->post('id');
            if (empty($id)) {
                return $this->error('参数不能为空');
            }

            $localTag = Db::name('wechat_tag')->where('id', $id)->find();
            if (!$localTag) {
                return $this->error('标签记录不存在');
            }

            $tagId = (int) $localTag['tag_id'];

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->deleteTag($tagId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('删除微信标签失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            // 删除本地记录
            Db::name('wechat_tag')->where('id', $id)->delete();

            return $this->success(null, '删除标签成功');
        } catch (\Exception $e) {
            Log::error('删除标签异常: ' . $e->getMessage());
            return $this->error('删除标签失败: ' . $e->getMessage());
        }
    }

    /**
     * 给用户打标签
     *
     * 接收参数: openid - 用户openid, tag_id - 微信标签ID
     * 调用微信API给用户添加标签。
     */
    public function tagUser()
    {
        try {
            $openid = request()->post('openid', '');
            $tagId = (int) request()->post('tag_id', 0);

            if (empty($openid) || empty($tagId)) {
                return $this->error('参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->tagUser($openid, $tagId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('给用户打标签失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success(null, '给用户打标签成功');
        } catch (\Exception $e) {
            Log::error('给用户打标签异常: ' . $e->getMessage());
            return $this->error('给用户打标签失败: ' . $e->getMessage());
        }
    }

    /**
     * 取消用户标签
     *
     * 接收参数: openid - 用户openid, tag_id - 微信标签ID
     * 调用微信API取消用户标签。
     */
    public function untagUser()
    {
        try {
            $openid = request()->post('openid', '');
            $tagId = (int) request()->post('tag_id', 0);

            if (empty($openid) || empty($tagId)) {
                return $this->error('参数不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->untagUser($openid, $tagId);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('取消用户标签失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            return $this->success(null, '取消用户标签成功');
        } catch (\Exception $e) {
            Log::error('取消用户标签异常: ' . $e->getMessage());
            return $this->error('取消用户标签失败: ' . $e->getMessage());
        }
    }

    /**
     * 获取用户标签列表
     *
     * 接收参数: openid - 用户openid
     * 调用微信API获取用户的所有标签ID列表。
     */
    public function getUserTags()
    {
        try {
            $openid = request()->get('openid', '');
            if (empty($openid)) {
                return $this->error('openid不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getUserTags($openid);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('获取用户标签失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $tagIds = $result['data']['tagid_list'] ?? [];

            // 同时查询本地标签名称
            $tags = [];
            if (!empty($tagIds)) {
                $tags = Db::name('wechat_tag')
                    ->whereIn('tag_id', $tagIds)
                    ->select()
                    ->toArray();
            }

            return $this->success([
                'tagid_list' => $tagIds,
                'tags' => $tags,
            ]);
        } catch (\Exception $e) {
            Log::error('获取用户标签异常: ' . $e->getMessage());
            return $this->error('获取用户标签失败: ' . $e->getMessage());
        }
    }

    /**
     * 按标签获取用户列表
     *
     * 接收参数: tag_id - 微信标签ID, next_openid - 分页起始openid（可选）
     * 调用微信API获取该标签下的用户openid列表。
     */
    public function getUserByTag()
    {
        try {
            $tagId = (int) request()->get('tag_id', 0);
            $nextOpenid = request()->get('next_openid', '');

            if (empty($tagId)) {
                return $this->error('tag_id不能为空');
            }

            $wechatApi = WechatApi::getInstance();
            $result = $wechatApi->getUserByTag($tagId, $nextOpenid);

            if (($result['errcode'] ?? 0) !== 0) {
                return $this->error('获取标签用户失败: ' . ($result['errmsg'] ?? '未知错误'));
            }

            $data = $result['data'] ?? [];

            return $this->success([
                'count' => $data['count'] ?? 0,
                'openid_list' => $data['openid_list'] ?? [],
                'next_openid' => $data['next_openid'] ?? '',
                'has_more' => !empty($data['next_openid']),
            ]);
        } catch (\Exception $e) {
            Log::error('按标签获取用户异常: ' . $e->getMessage());
            return $this->error('按标签获取用户失败: ' . $e->getMessage());
        }
    }

    /**
     * 同步标签到本地表
     *
     * @param array $tags 微信返回的标签数组
     * @return int 同步的标签数量
     */
    protected function syncTagsToLocal(array $tags): int
    {
        $count = 0;
        foreach ($tags as $tag) {
            $tagId = $tag['id'] ?? 0;
            if (empty($tagId)) {
                continue;
            }

            $data = [
                'tag_id' => $tagId,
                'name' => $tag['name'] ?? '',
                'count' => $tag['count'] ?? 0,
                'update_time' => date('Y-m-d H:i:s'),
            ];

            $exists = Db::name('wechat_tag')->where('tag_id', $tagId)->find();
            if ($exists) {
                Db::name('wechat_tag')->where('tag_id', $tagId)->update($data);
            } else {
                $data['create_time'] = date('Y-m-d H:i:s');
                Db::name('wechat_tag')->insert($data);
            }
            $count++;
        }
        return $count;
    }
}
