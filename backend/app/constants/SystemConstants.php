<?php
declare (strict_types = 1);

namespace app\constants;

/**
 * 系统常量定义
 *
 * 集中管理系统中使用的固定值，避免硬编码
 */
class SystemConstants
{
    /**
     * 超级管理员 ID
     *
     * 系统初始化时创建的第一个管理员账号，拥有所有权限且不可删除/禁用
     */
    const SUPER_ADMIN_ID = 1;

    /**
     * 超级管理员角色 ID
     *
     * 系统初始化时创建的第一个3第一个角色，拥有所有权限（permission_ids='*'），
     * 不可删除、不可修改、不可重新分配权限
     */
    const SUPER_ADMIN_ROLE_ID = 1;

    /**
     * 权限检查中间件 admin+role 查询缓存时长（秒）
     *
     * 性能优化：PermissionCheck 中间件对每个 API 请求的 admin+role
     * 数据库查询加缓存，权限变更最迟该时长后生效
     */
    const PERM_ADMIN_CACHE_TTL = 60;

    /**
     * 默认分页大小
     */
    const DEFAULT_PAGE_SIZE = 10;

    /**
     * 最大分页大小
     */
    const MAX_PAGE_SIZE = 100;

    /**
     * JWT Token 默认有效期（秒）
     */
    const JWT_DEFAULT_EXPIRE = 86400;

    /**
     * 登录失败最大尝试次数
     */
    const LOGIN_MAX_ATTEMPTS = 5;

    /**
     * 登录锁定时间（秒）
     */
    const LOGIN_LOCKOUT_TIME = 900;

    /**
     * 密码最小长度
     */
    const PASSWORD_MIN_LENGTH = 6;

    /**
     * 用户名最小长度
     */
    const USERNAME_MIN_LENGTH = 3;

    /**
     * 用户名最大长度
     */
    const USERNAME_MAX_LENGTH = 20;

    /**
     * 规范条款状态：待确认
     */
    const GOVERNANCE_STATUS_PENDING = 0;

    /**
     * 规范条款状态：生效
     */
    const GOVERNANCE_STATUS_ACTIVE = 1;

    /**
     * 规范条款状态：废弃
     */
    const GOVERNANCE_STATUS_DISCARDED = 2;
}
