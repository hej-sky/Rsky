<?php
declare(strict_types=1);

namespace app\modules\order\backend\service;

use app\model\Config as ConfigModel;
use think\facade\Cache;
use think\facade\Log;

/**
 * 微信支付服务
 *
 * 基于微信支付 API V2（XML格式），与项目现有微信模块风格一致。
 * 支持统一下单、回调验证、订单查询、退款等核心能力。
 *
 * 所有方法返回统一格式：['code' => int, 'data' => array, 'message' => string]
 *
 * @package app\modules\order\backend\service
 */
class WechatPayService
{
    /**
     * 微信支付网关
     */
    const PAY_URL = 'https://api.mch.weixin.qq.com';

    /**
     * 获取微信支付配置
     *
     * 从模块配置或系统配置读取支付参数
     *
     * @return array
     */
    public static function getConfig(): array
    {
        return [
            'appid'          => ConfigModel::getValue('wechat_appid', ''),
            'mch_id'         => ConfigModel::getValue('order_wechat_mch_id', ''),
            'mch_key'        => ConfigModel::getValue('order_wechat_mch_key', ''),
            'cert_path'      => ConfigModel::getValue('order_wechat_cert_path', ''),
            'key_path'       => ConfigModel::getValue('order_wechat_key_path', ''),
            'pay_notify_url' => ConfigModel::getValue('order_wechat_pay_notify_url', ''),
        ];
    }

    /**
     * 统一下单
     *
     * 支持JSAPI/H5/Native三种支付方式
     *
     * @param string $orderNo  商户订单号
     * @param int    $totalFee 订单金额（分）
     * @param string $body     商品描述
     * @param string $openid   用户openid（JSAPI支付必填）
     * @param string $tradeType 支付类型 JSAPI/H5/NATIVE
     * @param string $ip       终端IP
     * @return array ['code' => int, 'data' => array, 'message' => string]
     */
    public static function unifiedOrder(string $orderNo, int $totalFee, string $body, string $openid = '', string $tradeType = 'JSAPI', string $ip = ''): array
    {
        $config = self::getConfig();
        if (empty($config['appid']) || empty($config['mch_id']) || empty($config['mch_key'])) {
            return ['code' => 400, 'data' => [], 'message' => '微信支付配置不完整'];
        }

        if (empty($ip)) {
            $ip = request()->ip();
        }

        $params = [
            'appid'            => $config['appid'],
            'mch_id'           => $config['mch_id'],
            'nonce_str'        => self::getNonceStr(),
            'body'             => $body,
            'out_trade_no'     => $orderNo,
            'total_fee'        => $totalFee,
            'spbill_create_ip' => $ip,
            'notify_url'       => $config['pay_notify_url'],
            'trade_type'       => $tradeType,
        ];

        // JSAPI支付需要openid
        if ($tradeType === 'JSAPI') {
            if (empty($openid)) {
                return ['code' => 400, 'data' => [], 'message' => 'JSAPI支付需要openid'];
            }
            $params['openid'] = $openid;
        }

        // H5支付需要scene_info
        if ($tradeType === 'MWEB') {
            $params['scene_info'] = json_encode([
                'h5_info' => ['type' => 'Wap', 'wap_url' => request()->domain(), 'wap_name' => $body],
            ], JSON_UNESCAPED_UNICODE);
        }

        $params['sign'] = self::generateSign($params, $config['mch_key']);

        $xml = self::arrayToXml($params);
        $result = self::postXmlCurl(self::PAY_URL . '/pay/unifiedorder', $xml);

        if ($result === false) {
            return ['code' => 500, 'data' => [], 'message' => '微信支付请求失败'];
        }

        $data = self::xmlToArray($result);
        if (empty($data)) {
            return ['code' => 500, 'data' => [], 'message' => '微信支付响应解析失败'];
        }

        if (($data['return_code'] ?? '') !== 'SUCCESS') {
            Log::error('[WechatPayService] 统一下单通信失败: ' . ($data['return_msg'] ?? ''));
            return ['code' => 500, 'data' => [], 'message' => '通信失败: ' . ($data['return_msg'] ?? '')];
        }

        if (($data['result_code'] ?? '') !== 'SUCCESS') {
            Log::error('[WechatPayService] 统一下单业务失败: ' . ($data['err_code_des'] ?? $data['err_code'] ?? ''));
            return ['code' => 500, 'data' => [], 'message' => '下单失败: ' . ($data['err_code_des'] ?? $data['err_code'] ?? '')];
        }

        // JSAPI支付返回调起支付所需参数
        if ($tradeType === 'JSAPI') {
            $payParams = self::buildJsapiPayParams($data['prepay_id'], $config);
            return ['code' => 200, 'data' => ['prepay_id' => $data['prepay_id'], 'pay_params' => $payParams], 'message' => '下单成功'];
        }

        // Native支付返回二维码链接
        if ($tradeType === 'NATIVE') {
            return ['code' => 200, 'data' => ['prepay_id' => $data['prepay_id'], 'code_url' => $data['code_url'] ?? ''], 'message' => '下单成功'];
        }

        // H5支付返回跳转链接
        if ($tradeType === 'MWEB') {
            return ['code' => 200, 'data' => ['prepay_id' => $data['prepay_id'], 'mweb_url' => $data['mweb_url'] ?? ''], 'message' => '下单成功'];
        }

        return ['code' => 200, 'data' => $data, 'message' => '下单成功'];
    }

    /**
     * 构建JSAPI调起支付参数
     *
     * @param string $prepayId 预支付ID
     * @param array  $config   支付配置
     * @return array
     */
    protected static function buildJsapiPayParams(string $prepayId, array $config): array
    {
        $params = [
            'appId'     => $config['appid'],
            'timeStamp' => (string) time(),
            'nonceStr'  => self::getNonceStr(),
            'package'   => 'prepay_id=' . $prepayId,
            'signType'  => 'MD5',
        ];
        $params['paySign'] = self::generateSign($params, $config['mch_key']);
        return $params;
    }

    /**
     * 验证支付回调签名
     *
     * @param string $xml 回调XML数据
     * @return array ['code' => int, 'data' => array, 'message' => string]
     */
    public static function verifyNotify(string $xml): array
    {
        $config = self::getConfig();
        if (empty($config['mch_key'])) {
            return ['code' => 400, 'data' => [], 'message' => '微信支付配置不完整'];
        }

        $data = self::xmlToArray($xml);
        if (empty($data)) {
            return ['code' => 400, 'data' => [], 'message' => 'XML解析失败'];
        }

        if (($data['return_code'] ?? '') !== 'SUCCESS' || ($data['result_code'] ?? '') !== 'SUCCESS') {
            return ['code' => 400, 'data' => [], 'message' => '支付结果非成功'];
        }

        // 验证签名
        $sign = $data['sign'] ?? '';
        unset($data['sign']);
        $calculatedSign = self::generateSign($data, $config['mch_key']);

        // 安全：用 hash_equals 防时序攻击；日志不输出（收到的/计算出的）签名值
        if (!hash_equals(strtoupper($calculatedSign), strtoupper($sign))) {
            Log::error('[WechatPayService] 回调签名验证失败：签名不匹配');
            return ['code' => 400, 'data' => [], 'message' => '签名验证失败'];
        }

        return ['code' => 200, 'data' => $data, 'message' => '验证成功'];
    }

    /**
     * 查询订单支付状态
     *
     * @param string $orderNo 商户订单号
     * @return array ['code' => int, 'data' => array, 'message' => string]
     */
    public static function queryOrder(string $orderNo): array
    {
        $config = self::getConfig();
        if (empty($config['appid']) || empty($config['mch_id']) || empty($config['mch_key'])) {
            return ['code' => 400, 'data' => [], 'message' => '微信支付配置不完整'];
        }

        $params = [
            'appid'        => $config['appid'],
            'mch_id'       => $config['mch_id'],
            'out_trade_no' => $orderNo,
            'nonce_str'    => self::getNonceStr(),
        ];
        $params['sign'] = self::generateSign($params, $config['mch_key']);

        $xml = self::arrayToXml($params);
        $result = self::postXmlCurl(self::PAY_URL . '/pay/orderquery', $xml);

        if ($result === false) {
            return ['code' => 500, 'data' => [], 'message' => '查询请求失败'];
        }

        $data = self::xmlToArray($result);
        if (empty($data)) {
            return ['code' => 500, 'data' => [], 'message' => '查询响应解析失败'];
        }

        if (($data['return_code'] ?? '') !== 'SUCCESS') {
            return ['code' => 500, 'data' => [], 'message' => '通信失败: ' . ($data['return_msg'] ?? '')];
        }

        if (($data['result_code'] ?? '') !== 'SUCCESS') {
            return ['code' => 400, 'data' => [], 'message' => '查询失败: ' . ($data['err_code_des'] ?? $data['err_code'] ?? '')];
        }

        $tradeState = $data['trade_state'] ?? '';
        return [
            'code'    => 200,
            'data'    => [
                'trade_state'      => $tradeState,
                'transaction_id'   => $data['transaction_id'] ?? '',
                'out_trade_no'     => $data['out_trade_no'] ?? '',
                'total_fee'        => (int) ($data['total_fee'] ?? 0),
                'trade_state_desc' => $data['trade_state_desc'] ?? '',
            ],
            'message' => '查询成功',
        ];
    }

    /**
     * 申请退款
     *
     * @param string $orderNo      商户订单号
     * @param string $refundNo     商户退款单号
     * @param int    $totalFee     订单金额（分）
     * @param int    $refundFee    退款金额（分）
     * @param string $refundReason 退款原因
     * @return array ['code' => int, 'data' => array, 'message' => string]
     */
    public static function refund(string $orderNo, string $refundNo, int $totalFee, int $refundFee, string $refundReason = ''): array
    {
        $config = self::getConfig();
        if (empty($config['appid']) || empty($config['mch_id']) || empty($config['mch_key'])) {
            return ['code' => 400, 'data' => [], 'message' => '微信支付配置不完整'];
        }

        if (empty($config['cert_path']) || empty($config['key_path'])) {
            return ['code' => 400, 'data' => [], 'message' => '退款需要配置证书'];
        }

        $params = [
            'appid'          => $config['appid'],
            'mch_id'         => $config['mch_id'],
            'nonce_str'      => self::getNonceStr(),
            'out_trade_no'   => $orderNo,
            'out_refund_no'  => $refundNo,
            'total_fee'      => $totalFee,
            'refund_fee'     => $refundFee,
        ];
        if (!empty($refundReason)) {
            $params['refund_desc'] = $refundReason;
        }
        $params['sign'] = self::generateSign($params, $config['mch_key']);

        $xml = self::arrayToXml($params);
        $result = self::postXmlCurl(self::PAY_URL . '/secapi/pay/refund', $xml, true, $config);

        if ($result === false) {
            return ['code' => 500, 'data' => [], 'message' => '退款请求失败'];
        }

        $data = self::xmlToArray($result);
        if (empty($data)) {
            return ['code' => 500, 'data' => [], 'message' => '退款响应解析失败'];
        }

        if (($data['return_code'] ?? '') !== 'SUCCESS') {
            Log::error('[WechatPayService] 退款通信失败: ' . ($data['return_msg'] ?? ''));
            return ['code' => 500, 'data' => [], 'message' => '通信失败: ' . ($data['return_msg'] ?? '')];
        }

        if (($data['result_code'] ?? '') !== 'SUCCESS') {
            Log::error('[WechatPayService] 退款业务失败: ' . ($data['err_code_des'] ?? $data['err_code'] ?? ''));
            return ['code' => 500, 'data' => [], 'message' => '退款失败: ' . ($data['err_code_des'] ?? $data['err_code'] ?? '')];
        }

        Log::info('[WechatPayService] 退款申请成功: ' . $orderNo . ', 退款单号: ' . $refundNo);

        return [
            'code'    => 200,
            'data'    => [
                'refund_id'      => $data['refund_id'] ?? '',
                'out_refund_no'  => $data['out_refund_no'] ?? '',
                'refund_fee'     => (int) ($data['refund_fee'] ?? 0),
            ],
            'message' => '退款申请成功',
        ];
    }

    /**
     * 生成签名
     *
     * 按微信支付V2规范：ASCII字典序排列 + key拼接 + MD5
     *
     * @param array  $params 参数数组
     * @param string $key    商户密钥
     * @return string
     */
    public static function generateSign(array $params, string $key): string
    {
        // 过滤空值和sign
        $params = array_filter($params, function ($v) {
            return $v !== '' && $v !== null;
        });
        unset($params['sign']);

        // ASCII字典序排列
        ksort($params);

        // 拼接键值对
        $string = '';
        foreach ($params as $k => $v) {
            if (is_array($v)) {
                $v = json_encode($v, JSON_UNESCAPED_UNICODE);
            }
            $string .= $k . '=' . $v . '&';
        }
        $string .= 'key=' . $key;

        return strtoupper(md5($string));
    }

    /**
     * 发送XML请求到微信
     *
     * @param string $url     请求地址
     * @param string $xml     XML数据
     * @param bool   $useCert 是否使用证书（退款等接口需要）
     * @param array  $config  支付配置（useCert=true时需要）
     * @return string|false
     */
    public static function postXmlCurl(string $url, string $xml, bool $useCert = false, array $config = [])
    {
        $ch = curl_init();
        $verify = env('APP_ENV') === 'production';

        $opts = [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => $verify,
            CURLOPT_SSL_VERIFYHOST => $verify ? 2 : 0,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $xml,
        ];

        // 使用双向证书
        if ($useCert && !empty($config['cert_path']) && !empty($config['key_path'])) {
            $opts[CURLOPT_SSLCERTTYPE] = 'PEM';
            $opts[CURLOPT_SSLCERT]     = $config['cert_path'];
            $opts[CURLOPT_SSLKEYTYPE]  = 'PEM';
            $opts[CURLOPT_SSLKEY]      = $config['key_path'];
        }

        curl_setopt_array($ch, $opts);
        $response = curl_exec($ch);
        $errNo    = curl_errno($ch);
        $errMsg   = curl_error($ch);
        curl_close($ch);

        if ($errNo) {
            Log::error('[WechatPayService] HTTP请求失败: ' . $errMsg);
            return false;
        }

        return $response;
    }

    /**
     * 生成随机字符串
     *
     * @param int $length 长度，默认32位
     * @return string
     */
    protected static function getNonceStr(int $length = 32): string
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $str = '';
        for ($i = 0; $i < $length; $i++) {
            // 安全：使用密码学随机数而非 mt_rand
            $str .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $str;
    }

    /**
     * 数组转XML
     *
     * @param array $data 数据数组
     * @return string
     */
    protected static function arrayToXml(array $data): string
    {
        $xml = '<xml>';
        foreach ($data as $key => $value) {
            if (is_numeric($value)) {
                $xml .= '<' . $key . '>' . $value . '</' . $key . '>';
            } else {
                $xml .= '<' . $key . '><![CDATA[' . $value . ']]></' . $key . '>';
            }
        }
        $xml .= '</xml>';
        return $xml;
    }

    /**
     * XML转数组
     *
     * @param string $xml XML字符串
     * @return array
     */
    protected static function xmlToArray(string $xml): array
    {
        if (empty($xml)) {
            return [];
        }
        // 安全：不再使用 LIBXML_NOENT —— 它会启用实体替换，XML 由外部（微信回调）传入时应避免 XXE 风险；
        // 同时不加载外部 DTD，只用 LIBXML_NOCDATA 去除 CDATA 包装。
        $previous = libxml_use_internal_errors(true);
        $result = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
        libxml_use_internal_errors($previous);
        if ($result === false) {
            return [];
        }
        return (array) json_decode(json_encode($result), true);
    }
}
