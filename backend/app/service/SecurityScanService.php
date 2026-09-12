<?php
declare (strict_types = 1);

namespace app\service;

use app\model\GovernanceVulnerability;
use app\model\GovernanceSecretDetection;
use think\Service;

/**
 * 安全扫描服务
 *
 * 负责敏感信息检测、漏洞扫描等安全相关功能。
 */
class SecurityScanService extends Service
{
    /**
     * 检测敏感信息
     *
     * 扫描代码中的硬编码密钥、密码、AppSecret。
     *
     * @param array $options 扫描选项
     * @return array 检测结果
     */
    public function detectSecrets(array $options = []): array
    {
        $report = [
            'scan_time' => date('Y-m-d H:i:s'),
            'total_files' => 0,
            'total_findings' => 0,
            'findings' => [],
        ];

        // 扫描目录
        $scanPaths = [
            app()->getRootPath() . 'backend/app/',
            app()->getRootPath() . 'backend/config/',
            app()->getRootPath() . 'backend/extend/',
        ];

        foreach ($scanPaths as $path) {
            $findings = $this->scanPath($path, $options);
            $report['findings'] = array_merge($report['findings'], $findings);
        }

        $report['total_files'] = count($report['findings']);
        $report['total_findings'] = count($report['findings']);

        return $report;
    }

    /**
     * 扫描指定路径
     */
    private function scanPath(string $path, array $options): array
    {
        $findings = [];
        $extensions = $options['extensions'] ?? ['php', 'js', 'json', 'env', 'xml'];

        if (!is_dir($path)) {
            return $findings;
        }

        $files = glob($path . '*.{' . implode(',', $extensions) . '}', GLOB_BRACE);
        foreach ($files as $file) {
            $fileFindings = $this->scanFile($file);
            $findings = array_merge($findings, $fileFindings);
        }

        return $findings;
    }

    /**
     * 扫描单个文件
     */
    private function scanFile(string $file): array
    {
        $findings = [];
        $content = file_get_contents($file);
        $lines = explode("\n", $content);
        $relativePath = str_replace(app()->getRootPath(), '', $file);

        foreach ($lines as $lineNum => $line) {
            // 检测硬编码密码
            if (preg_match('/[\"\']password[\"\']\s*=>\s*[\"\'][^\"\']+[\"\']/i', $line)) {
                $findings[] = [
                    'file_path' => $relativePath,
                    'secret_type' => 'password',
                    'line_number' => $lineNum + 1,
                    'matched_content' => trim($line),
                    'suggestion' => '请使用环境变量存储密码，避免硬编码',
                    'status' => 0,
                ];
            }

            // 检测 AppSecret
            if (preg_match('/[\"\']app_secret[\"\']\s*=>\s*[\"\'][^\"\']+[\"\']/i', $line)) {
                $findings[] = [
                    'file_path' => $relativePath,
                    'secret_type' => 'app_secret',
                    'line_number' => $lineNum + 1,
                    'matched_content' => trim($line),
                    'suggestion' => '请使用环境变量存储 AppSecret，避免硬编码',
                    'status' => 0,
                ];
            }

            // 检测 API Key
            if (preg_match('/[\"\']api_key[\"\']\s*=>\s*[\"\'][^\"\']+[\"\']/i', $line)) {
                $findings[] = [
                    'file_path' => $relativePath,
                    'secret_type' => 'secret_key',
                    'line_number' => $lineNum + 1,
                    'matched_content' => trim($line),
                    'suggestion' => '请使用环境变量存储 API Key，避免硬编码',
                    'status' => 0,
                ];
            }

            // 检测 Secret Key
            if (preg_match('/[\"\']secret_key[\"\']\s*=>\s*[\"\'][^\"\']+[\"\']/i', $line)) {
                $findings[] = [
                    'file_path' => $relativePath,
                    'secret_type' => 'secret_key',
                    'line_number' => $lineNum + 1,
                    'matched_content' => trim($line),
                    'suggestion' => '请使用环境变量存储 Secret Key，避免硬编码',
                    'status' => 0,
                ];
            }

            // 检测数据库密码
            if (preg_match('/[\"\']password[\"\']\s*\(\s*[\"\'][^\"\']+[\"\']\s*\)/i', $line)) {
                $findings[] = [
                    'file_path' => $relativePath,
                    'secret_type' => 'password',
                    'line_number' => $lineNum + 1,
                    'matched_content' => trim($line),
                    'suggestion' => '请使用环境变量存储数据库密码，避免硬编码',
                    'status' => 0,
                ];
            }
        }

        return $findings;
    }

    /**
     * 保存检测结果
     *
     * @param array $findings 检测结果
     * @return int 保存的数量
     */
    public function saveFindings(array $findings): int
    {
        $count = 0;
        foreach ($findings as $finding) {
            $record = new GovernanceSecretDetection();
            $record->file_path = $finding['file_path'];
            $record->secret_type = $finding['secret_type'];
            $record->line_number = $finding['line_number'];
            $record->matched_content = $finding['matched_content'];
            $record->suggestion = $finding['suggestion'];
            $record->status = $finding['status'];
            $record->save();
            $count++;
        }

        return $count;
    }

    /**
     * 获取敏感信息检测结果
     *
     * @param int $status 状态筛选
     * @return array 检测结果列表
     */
    public function getFindings(int $status = -1): array
    {
        $model = GovernanceSecretDetection::order('create_time', 'desc');

        if ($status >= 0) {
            $model = $model->where('status', $status);
        }

        return $model->select()->toArray();
    }

    /**
     * 扫描 SQL 注入漏洞
     *
     * @return array 扫描结果
     */
    public function detectSqlInjection(): array
    {
        $findings = [];
        $backendPath = app()->getRootPath() . 'backend/app/';

        $files = glob($backendPath . '**/*.php');
        foreach ($files as $file) {
            $content = file_get_contents($file);
            $relativePath = str_replace($backendPath, '', $file);

            // 检测直接拼接 SQL
            if (preg_match('/\$this->db->query\([^)]*\+[^)]*\)/', $content)) {
                $findings[] = [
                    'category' => 'sql_injection',
                    'location' => $relativePath,
                    'description' => '检测到直接拼接 SQL 语句，可能存在 SQL 注入风险',
                    'risk_level' => 2,
                    'suggestion' => '请使用参数绑定或预编译语句',
                ];
            }

            // 检测未过滤的用户输入
            if (preg_match('/\$_GET\[|$_POST\[|$_REQUEST\[/', $content)) {
                $findings[] = [
                    'category' => 'sql_injection',
                    'location' => $relativePath,
                    'description' => '检测到直接使用全局变量，可能存在 SQL 注入风险',
                    'risk_level' => 2,
                    'suggestion' => '请使用 input() 助手函数过滤输入',
                ];
            }
        }

        return $findings;
    }

    /**
     * 扫描 XSS 漏洞
     *
     * @return array 扫描结果
     */
    public function detectXss(): array
    {
        $findings = [];
        $backendPath = app()->getRootPath() . 'backend/app/';

        $files = glob($backendPath . '**/*.php');
        foreach ($files as $file) {
            $content = file_get_contents($file);
            $relativePath = str_replace($backendPath, '', $file);

            // 检测直接输出用户输入
            if (preg_match('/echo\s+\$_(GET|POST|REQUEST)/', $content)) {
                $findings[] = [
                    'category' => 'xss',
                    'location' => $relativePath,
                    'description' => '检测到直接输出用户输入，可能存在 XSS 风险',
                    'risk_level' => 2,
                    'suggestion' => '请使用 htmlspecialchars() 对输出进行转义',
                ];
            }
        }

        return $findings;
    }

    /**
     * 扫描 CSRF 漏洞
     *
     * @return array 扫描结果
     */
    public function detectCsrf(): array
    {
        $findings = [];
        $routePath = app()->getRootPath() . 'backend/route/app.php';

        if (file_exists($routePath)) {
            $content = file_get_contents($routePath);

            // 检查写操作是否有 CSRF 中间件
            if (!preg_match('/Csrf::class/', $content)) {
                $findings[] = [
                    'category' => 'csrf',
                    'location' => 'route/app.php',
                    'description' => '路由配置中未检测到 CSRF 防护中间件',
                    'risk_level' => 1,
                    'suggestion' => '请在写操作路由中添加 CSRF 防护中间件',
                ];
            }
        }

        return $findings;
    }

    /**
     * 执行全量安全扫描
     *
     * @return array 扫描结果
     */
    public function fullScan(): array
    {
        return [
            'sql_injection' => $this->detectSqlInjection(),
            'xss' => $this->detectXss(),
            'csrf' => $this->detectCsrf(),
            'sensitive_info' => $this->detectSecrets(),
        ];
    }
}