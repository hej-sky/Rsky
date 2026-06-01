<?php
declare (strict_types = 1);

namespace app\constants;

/**
 * 业务错误码常量
 */
class ErrorCode
{
    const UNAUTHORIZED = 401;
    const FORBIDDEN = 403;
    const NOT_FOUND = 404;
    const SERVER_ERROR = 500;
    const MODULE_NOT_INSTALLED = 1001;
    const MODULE_DISABLED = 1002;
    const WECHAT_SERVICE_DISABLED = 1003;
    const WECHAT_CONFIG_MISSING = 1004;
    const TOKEN_EXPIRED = 2001;
    const TOKEN_INVALID = 2002;
    const ACCOUNT_DISABLED = 2003;
    const NO_ROLE_ASSIGNED = 3001;
    const ROLE_DISABLED = 3002;
    const NO_PERMISSION = 3003;
}
