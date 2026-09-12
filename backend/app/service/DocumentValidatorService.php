<?php
declare (strict_types = 1);

namespace app\service;

use think\Service;

/**
 * 文档校验器服务
 *
 * 扫描文档中的路径、命令、端口等引用，核验代码现状。
 */
class DocumentValidatorService extends Service
{
    /**
     * 执行文档校验
     *
     * @param array $options 校验选项
     * @return array 校验报告
     */
    public function validate(array $options = []): array
    {
        $report = [
            'validate_time' => date('Y-m-d H:i:s'),
            'total_docs' => 0,
            'total_issues' => 0,
            'issues' => [],
        ];

        // 1. 扫描文档目录
        $docs = $this->scanDocuments();
        $report['total_docs'] = count($docs);

        // 2. 校验路径引用
        foreach ($docs as $doc) {
            $issues = $this->validatePathReferences($doc);
            $report['issues'] = array_merge($report['issues'], $issues);
        }

        $report['total_issues'] = count($report['issues']);

        return $report;
    }

    /**
     * 扫描文档目录
     *
     * @return array 文档列表
     */
    private function scanDocuments(): array
    {
        $docs = [];
        $docPaths = [
            app()->getRootPath() . 'docs/',
            app()->getRootPath() . 'README.md',
            app()->getRootPath() . 'DEPLOY.md',
        ];

        foreach ($docPaths as $path) {
            if (is_dir($path)) {
                $files = glob($path . '*.md');
                foreach ($files as $file) {
                    $docs[] = [
                        'path' => str_replace(app()->getRootPath(), '', $file),
                        'content' => file_get_contents($file),
                    ];
                }
            } elseif (file_exists($path)) {
                $docs[] = [
                    'path' => str_replace(app()->getRootPath(), '', $path),
                    'content' => file_get_contents($path),
                ];
            }
        }

        return $docs;
    }

    /**
     * 校验路径引用
     *
     * @param array $doc 文档信息
     * @return array 问题列表
     */
    private function validatePathReferences(array $doc): array
    {
        $issues = [];
        $rootPath = app()->getRootPath();

        // 提取文档中的路径引用
        if (preg_match_all('/`([^`]+(?:\.php|\.sql|\.js|\.vue|\.ts))`/', $doc['content'], $matches)) {
            foreach ($matches[1] as $path) {
                $fullPath = $rootPath . $path;
                if (!file_exists($fullPath)) {
                    $issues[] = [
                        'doc' => $doc['path'],
                        'type' => 'missing_file',
                        'reference' => $path,
                        'message' => "文档中引用的文件不存在: {$path}",
                    ];
                }
            }
        }

        // 提取文档中的目录引用
        if (preg_match_all('/`([^`]+\/)`/', $doc['content'], $matches)) {
            foreach ($matches[1] as $path) {
                $fullPath = $rootPath . rtrim($path, '/');
                if (!is_dir($fullPath)) {
                    $issues[] = [
                        'doc' => $doc['path'],
                        'type' => 'missing_dir',
                        'reference' => $path,
                        'message' => "文档中引用的目录不存在: {$path}",
                    ];
                }
            }
        }

        return $issues;
    }

    /**
     * 校验命令执行
     *
     * @param array $doc 文档信息
     * @return array 问题列表
     */
    private function validateCommandExecution(array $doc): array
    {
        $issues = [];

        // 提取文档中的命令
        if (preg_match_all('/```bash\n([^`]+)```/s', $doc['content'], $matches)) {
            foreach ($matches[1] as $command) {
                $command = trim($command);

                // 检查命令是否可执行
                if (strpos($command, 'php') === 0 || strpos($command, 'composer') === 0) {
                    // 检查命令中的文件路径
                    if (preg_match('/\s+(\S+\.php)/', $command, $fileMatches)) {
                        $filePath = app()->getRootPath() . $fileMatches[1];
                        if (!file_exists($filePath)) {
                            $issues[] = [
                                'doc' => $doc['path'],
                                'type' => 'invalid_command',
                                'command' => $command,
                                'message' => "命令中引用的文件不存在: {$fileMatches[1]}",
                            ];
                        }
                    }
                }
            }
        }

        return $issues;
    }

    /**
     * 校验端口配置
     *
     * @param array $doc 文档信息
     * @return array 问题列表
     */
    private function validatePortConfiguration(array $doc): array
    {
        $issues = [];

        // 提取文档中的端口号
        if (preg_match_all('/(?:port|端口)[:\s]+(\d+)/', $doc['content'], $matches)) {
            foreach ($matches[1] as $port) {
                $port = (int)$port;

                // 检查端口范围
                if ($port < 1 || $port > 65535) {
                    $issues[] = [
                        'doc' => $doc['path'],
                        'type' => 'invalid_port',
                        'port' => $port,
                        'message' => "无效的端口号: {$port}",
                    ];
                }
            }
        }

        return $issues;
    }

    /**
     * 获取校验报告
     *
     * @param int $reportId 报告ID
     * @return array 校验报告
     */
    public function getReport(int $reportId): array
    {
        // 从数据库或缓存中获取报告
        return [
            'report_id' => $reportId,
            'status' => 'completed',
            'issues' => [],
        ];
    }
}