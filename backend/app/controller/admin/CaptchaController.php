<?php

namespace app\controller\admin;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\facade\Cache;
class CaptchaController extends BaseController
{
    protected $width = 140;
    protected $height = 50;
    protected $codeSet = '2345678abcdefhijkmnpqrstuvwxyzABCDEFGHJKLMNPQRTUVWXY';
    protected $length = 4;
    protected $fontSize = 28;

    public function generate()
    {
        $captchaKey = 'captcha:' . md5(request()->ip() . '_' . session_id());
        $code = $this->createCode();
        $image = $this->createImage($code);

        Cache::set($captchaKey, strtolower($code), 300);

        return response($image, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => 0
        ]);
    }

    protected function createCode(): string
    {
        $code = '';
        for ($i = 0; $i < $this->length; $i++) {
            $code .= $this->codeSet[mt_rand(0, strlen($this->codeSet) - 1)];
        }
        return $code;
    }

    protected function createImage(string $code): string
    {
        $width = $this->width;
        $height = $this->height;

        // 真彩色画布：避免调色板模式下 imagettftext 抗锯齿产生杂色/黑底
        $img = imagecreatetruecolor($width, $height);
        if (!$img) {
            return $this->createFallbackImage($code);
        }

        $bgColor = imagecolorallocate($img, 255, 255, 255);
        $textColor = imagecolorallocate($img, mt_rand(0, 100), mt_rand(0, 100), mt_rand(0, 100));
        $lineColor = imagecolorallocate($img, mt_rand(150, 220), mt_rand(150, 220), mt_rand(150, 220));

        imagefilledrectangle($img, 0, 0, $width, $height, $bgColor);

        for ($i = 0; $i < 3; $i++) {
            imageline($img, mt_rand(0, $width), mt_rand(0, $height), mt_rand(0, $width), mt_rand(0, $height), $lineColor);
        }

        for ($i = 0; $i < 50; $i++) {
            imagesetpixel($img, mt_rand(0, $width), mt_rand(0, $height), $lineColor);
        }

        $fontSize = $this->fontSize;
        $codeLen = strlen($code);
        $spacing = ($width - 20) / $codeLen;

        $fontFile = root_path() . 'public' . DIRECTORY_SEPARATOR . 'static' . DIRECTORY_SEPARATOR . 'fonts' . DIRECTORY_SEPARATOR . 'captcha.ttf';
        if (!file_exists($fontFile)) {
            $fontFile = 'C:\Windows\Fonts\arial.ttf';
        }
        if (!file_exists($fontFile)) {
            $fontFile = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
        }
        if (!file_exists($fontFile)) {
            $fontFile = '/usr/share/fonts/dejavu/DejaVuSans.ttf';
        }

        for ($i = 0; $i < $codeLen; $i++) {
            $x = (int)(10 + $i * $spacing + mt_rand(-2, 2));
            $y = (int)($height / 2 + $fontSize / 2 + mt_rand(-3, 3));
            
            if (file_exists($fontFile)) {
                imagettftext($img, $fontSize, mt_rand(-10, 10), $x, $y, $textColor, $fontFile, $code[$i]);
            } else {
                imagestring($img, 5, $x, $y, $code[$i], $textColor);
            }
        }

        ob_start();
        imagepng($img);
        $imageData = ob_get_contents();
        ob_end_clean();
        imagedestroy($img);

        return $imageData;
    }

    protected function createFallbackImage(string $code): string
    {
        $width = $this->width;
        $height = $this->height;

        $im = imagecreate($width, $height);
        if ($im) {
            $bg = imagecolorallocate($im, 240, 240, 240);
            $textColor = imagecolorallocate($im, 50, 50, 50);
            imagefilledrectangle($im, 0, 0, $width, $height, $bg);
            imagestring($im, 5, 20, 15, $code, $textColor);
            ob_start();
            imagepng($im);
            $imageData = ob_get_contents();
            ob_end_clean();
            imagedestroy($im);
            return $imageData;
        }

        return '';
    }

    public static function verify(string $captcha): bool
    {
        $captchaKey = 'captcha:' . md5(request()->ip() . '_' . session_id());
        $storedCode = Cache::get($captchaKey);

        if (!$storedCode) {
            return false;
        }

        $result = strtolower($captcha) === $storedCode;
        if ($result) {
            Cache::delete($captchaKey);
        }

        return $result;
    }

    /**
     * 生成滑块验证通过凭证（Vben Admin 拖动验证）
     * 凭证绑定 IP + session，一次性、300 秒有效
     */
    public function slider()
    {
        $token = bin2hex(random_bytes(16));
        $key = 'slider_captcha:' . md5(request()->ip() . '_' . session_id());
        Cache::set($key, $token, 300);

        return $this->success(['token' => $token]);
    }

    /**
     * 校验滑块验证凭证并消费（一次性）
     */
    public static function verifySlider(string $token): bool
    {
        $key = 'slider_captcha:' . md5(request()->ip() . '_' . session_id());
        $stored = Cache::get($key);

        if (!$stored) {
            return false;
        }

        $result = hash_equals((string) $stored, $token);
        if ($result) {
            Cache::delete($key);
        }

        return $result;
    }
}
