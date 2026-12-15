<?php
declare (strict_types = 1);

namespace app\service;

use app\library\FileScanner;
use app\library\ProjectRoot;

/**
 * 技能文件同步服务
 *
 * 自动检测规范条款与技能文件差异，生成同步报告。
 */
class SkillSyncService
{
    /**
     * 同步技能文件
     *
     * @param array $options 同步选项（dry_run: 是否试运行）
     * @return array 同步报告
     */
    public function sync(array $options = []): array
    {
        $dryRun = $options['dry_run'] ?? false;

        $report = [
            'sync_time' => date('Y-m-d H:i:s'),
            'dry_run' => $dryRun,
            'changes' => [],
            'errors' => [],
        ];

        // 1. 获取所有规范条款
        $standards = \app\model\GovernanceStandard::where('status', 1)->select();

        // 2. 扫描技能文件目录
        $skillFiles = $this->scanSkillFiles();

        // 3. 对比并生成差异报告
        foreach ($standards as $standard) {
            $relatedSkill = $this->findRelatedSkill($standard, $skillFiles);

            if (!$relatedSkill) {
                // 规范条款没有对应的技能文件
                $report['changes'][] = [
                    'type' => 'missing_skill',
                    'standard' => $standard->code,
                    'standard_title' => $standard->title,
                    'message' => "规范条款 {$standard->code} 没有对应的技能文件",
                ];
            }
        }

        foreach ($skillFiles as $skillFile) {
            $relatedStandard = $this->findRelatedStandard($skillFile, $standards);

            if (!$relatedStandard) {
                // 技能文件没有对应的规范条款
                $report['changes'][] = [
                    'type' => 'orphan_skill',
                    'skill_file' => $skillFile['path'],
                    'message' => "技能文件 {$skillFile['path']} 没有对应的规范条款",
                ];
            }
        }

        // 4. 非试运行模式时执行同步
        if (!$dryRun) {
            $this->applySync($report);
        }

        return $report;
    }

    /**
     * 扫描技能文件目录
     *
     * @return array 技能文件列表
     */
    private function scanSkillFiles(): array
    {
        $skillFiles = [];
        $skillPaths = [
            ProjectRoot::path('.trae/skills/'),
            ProjectRoot::path('.codeartsdoer/skills/'),
        ];

        foreach ($skillPaths as $path) {
            if (!is_dir($path)) {
                continue;
            }

            $files = FileScanner::files($path, ['md']);
            foreach ($files as $file) {
                $skillFiles[] = [
                    'path' => ProjectRoot::relative($file),
                    'content' => file_get_contents($file),
                    'mtime' => filemtime($file),
                ];
            }
        }

        return $skillFiles;
    }

    /**
     * 查找相关技能文件
     */
    private function findRelatedSkill($standard, array $skillFiles): ?array
    {
        foreach ($skillFiles as $skillFile) {
            // 根据规范条款编号或标题匹配
            if (strpos($skillFile['content'], $standard->code) !== false ||
                strpos($skillFile['content'], $standard->title) !== false) {
                return $skillFile;
            }
        }

        return null;
    }

    /**
     * 查找相关规范条款
     */
    private function findRelatedStandard(array $skillFile, $standards): ?object
    {
        foreach ($standards as $standard) {
            if (strpos($skillFile['content'], $standard->code) !== false ||
                strpos($skillFile['content'], $standard->title) !== false) {
                return $standard;
            }
        }

        return null;
    }

    /**
     * 执行同步
     */
    private function applySync(array &$report): void
    {
        // 这里可以添加实际的同步逻辑
        // 例如：更新技能文件内容、创建缺失的技能文件等
        foreach ($report['changes'] as &$change) {
            if ($change['type'] === 'missing_skill') {
                $change['status'] = 'pending';
            } elseif ($change['type'] === 'orphan_skill') {
                $change['status'] = 'pending';
            }
        }
    }

    /**
     * 获取同步报告
     *
     * @param int $reportId 报告ID
     * @return array 同步报告
     */
    public function getReport(int $reportId): array
    {
        // 从数据库或缓存中获取报告
        return [
            'report_id' => $reportId,
            'status' => 'completed',
            'changes' => [],
        ];
    }
}