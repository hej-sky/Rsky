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
}
