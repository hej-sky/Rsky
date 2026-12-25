<?php

namespace app\controller\index;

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

        for ($i = 0; $i < $codeLen; $i++) {
            $x = (int)(10 + $i * $spacing + mt_rand(-2, 2));
            $y = (int)($height / 2 + $fontSize / 3 + mt_rand(-3, 3));
            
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

        $svg = <<<EOT
        <svg xmlns="http://www.w3.org/2000/svg" width="{$width}" height="{$height}">
        <rect fill="#f0f0f0" width="{$width}" height="{$height}"/>
        <text x="10" y="30" font-family="Arial" font-size="{$this->fontSize}" fill="#333">{$code}</text>
        </svg>
EOT;

        return $svg;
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
}
