<?php
declare (strict_types = 1);

namespace app;

use think\App;
use think\exception\ValidateException;
use think\Validate;
use app\library\ResponseTrait;
use app\library\TreeBuilderTrait;
use app\library\PaginatorTrait;

// 引入 PHP 8.2+ 内置的全局属性类（用于兼容历史未显式声明属性的子类）
// 注意：属性名解析时不会自动回退到全局命名空间，必须显式 use 全局类（带前导反斜杠）
use \AllowDynamicProperties;

/**
 * 控制器基础类
 *
 * 提供控制器通用功能：
 * - 统一响应格式（ResponseTrait）
 * - 树形结构构建（TreeBuilderTrait）
 * - 分页处理（PaginatorTrait）
 *
 * PHP 8.2+ 兼容性说明：
 * - 通过 #[\AllowDynamicProperties] 兼容历史未显式声明属性的子类，
 *   防止 PHP 8.2 抛出 "Creation of dynamic property" 废弃警告。
 * - 推荐子类显式声明属性（带类型），逐步迁移后可移除该特性。
 */
#[AllowDynamicProperties]
abstract class BaseController
{
    use ResponseTrait;
    use TreeBuilderTrait;
    use PaginatorTrait;

    /**
     * Request 实例
     * @var \think\Request
     */
    protected \think\Request $request;

    /**
     * 应用实例
     * @var \think\App
     */
    protected App $app;

    /**
     * 是否批量验证
     * @var bool
     */
    protected bool $batchValidate = false;

    /**
     * 控制器中间件列表
     * @var array
     */
    protected array $middleware = [];

    /**
     * 构造方法
     *
     * 注入应用实例与 Request 实例，并触发子类的 initialize 钩子。
     *
     * @access public
     * @param  App  $app  应用对象
     */
    public function __construct(App $app)
    {
        $this->app     = $app;
        $this->request = $this->app->request;

        // 控制器初始化钩子，留给子类覆写
        $this->initialize();
    }

    /**
     * 初始化钩子方法
     *
     * 子类可覆写此方法实现构造完成后的自定义初始化逻辑
     * （如：注入服务、设置默认值等）
     *
     * @access protected
     * @return void
     */
    protected function initialize(): void
    {
    }

    /**
     * 验证数据
     *
     * 支持两种验证器形式：
     * - 字符串：验证器类名（可带场景 "ClassName.scene"）
     * - 数组：直接传入规则数组
     *
     * @access protected
     * @param  array        $data     待验证数据
     * @param  string|array $validate 验证器名或验证规则
     * @param  array        $message  自定义提示信息
     * @param  bool         $batch    是否批量验证
     * @return array|string|true 验证通过返回 true；批量验证时返回错误信息数组
     * @throws ValidateException
     */
    protected function validate(array $data, string|array $validate, array $message = [], bool $batch = false)
    {
        if (is_array($validate)) {
            $v = new Validate();
            $v->rule($validate);
        } else {
            if (strpos($validate, '.')) {
                // 支持场景：ClassName.scene
                [$validate, $scene] = explode('.', $validate);
            }
            $class = false !== strpos($validate, '\\') ? $validate : $this->app->parseClass('validate', $validate);
            $v     = new $class();
            if (!empty($scene)) {
                $v->scene($scene);
            }
        }

        $v->message($message);

        // 批量验证模式：收集所有错误后统一抛出
        if ($batch || $this->batchValidate) {
            $v->batch(true);
        }

        return $v->failException(true)->check($data);
    }

    /**
     * 查找模型或抛出 404 异常
     *
     * 通过主键（默认 id）查询单条记录，未找到时抛出 HttpException(404)。
     * 接受 int|string 类型以兼容 URL 路径参数（如 /tag/edit/t4）。
     *
     * @access protected
     * @param  string      $modelClass     模型完整类名
     * @param  int|string  $id             主键值（接受 int 或 string）
     * @param  string      $notFoundMessage 未找到时的提示消息
     * @param  array       $with           需要预加载的关联关系
     * @return \think\Model 查询到的模型实例
     * @throws \think\exception\HttpException 未找到时抛出 404 异常
     */
    protected function findModelOrFail(string $modelClass, int|string $id, string $notFoundMessage = '记录不存在', array $with = [])
    {
        $modelInstance = new $modelClass();
        // 模型未显式设置主键时，默认使用 id
        $pkField = $modelInstance->getPk() ?: 'id';
        $query = $modelClass::where($pkField, $id);
        if ($with) {
            $query = $query->with($with);
        }
        $model = $query->find();
        if (!$model) {
            throw new \think\exception\HttpException(404, $notFoundMessage);
        }
        return $model;
    }

    /**
     * 标准列表查询方法
     *
     * 自动处理分页、排序、多条件过滤（含 keyword 关键词的 LIKE 搜索）。
     * 支持的 condition.type：
     * - exact（默认）：精确匹配
     * - like：模糊匹配（自动转义 % 和 _）
     * - keyword：在多个字段上做 OR LIKE
     *
     * @access protected
     * @param  string $modelClass 模型完整类名
     * @param  array  $conditions 过滤条件数组，每个元素包含 field、type、search_fields
     * @param  array  $orderBy    排序规则二维数组，如 [['id', 'desc'], ['sort', 'asc']]
     * @param  array  $with       需要预加载的关联关系
     * @return array  ['list' => 数据列表, 'total' => 总数]
     */
    protected function listQuery(string $modelClass, array $conditions = [], array $orderBy = [['id', 'desc']], array $with = [])
    {
        $page = (int) request()->get('page', 1);
        $limit = (int) request()->get('limit', 10);
        $query = new $modelClass();
        if ($with) {
            foreach ($with as $relation) {
                $query = $query->with($relation);
            }
        }
        if ($orderBy) {
            foreach ($orderBy as $order) {
                $query = $query->order($order[0], $order[1] ?? 'desc');
            }
        }
        foreach ($conditions as $condition) {
            $field = $condition['field'];
            $type = $condition['type'] ?? 'exact';
            $param = request()->get($field);
            // 空值（包括纯空格字符串）跳过本条件
            if ($param === null || $param === '' || (is_string($param) && trim($param) === '')) {
                continue;
            }
            if ($type === 'keyword') {
                $searchFields = $condition['search_fields'] ?? $field;
                $fields = explode('|', (string) $searchFields);
                $searchValue = (string) $param;
                if ($searchValue === '') {
                    continue;
                }
                // 转义 LIKE 通配符 % 和 _，避免用户输入被解释为通配符
                $escapedValue = str_replace(['%', '_'], ['\%', '\_'], $searchValue);
                $query = $query->where(function ($q) use ($fields, $escapedValue) {
                    foreach ($fields as $i => $f) {
                        if ($i === 0) {
                            $q->where(trim($f), 'like', '%' . $escapedValue . '%');
                        } else {
                            $q->whereOr(trim($f), 'like', '%' . $escapedValue . '%');
                        }
                    }
                });
            } elseif ($type === 'like') {
                $escapedParam = str_replace(['%', '_'], ['\%', '\_'], (string) $param);
                $query = $query->where($field, 'like', '%' . $escapedParam . '%');
            } else {
                $query = $query->where($field, $param);
            }
        }
        return $this->paginateQuery($query, $page, $limit);
    }

    /**
     * 获取当前登录管理员 ID
     *
     * 从请求上下文（Auth 中间件注入）读取管理员 ID，
     * 未登录时返回 0
     *
     * @access protected
     * @return int 管理员 ID（0 表示未登录）
     */
    protected function getAdminId(): int
    {
        return (int) (request()->admin_id ?? 0);
    }
}
