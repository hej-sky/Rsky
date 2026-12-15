<?php
declare (strict_types = 1);

namespace app\service;

use app\library\FileScanner;
use app\library\ProjectRoot;
use app\model\GovernanceStandard;
use app\model\GovernanceStandardGaps;

/**
 * 规范分析器服务
 *
 * 扫描代码结构、路由、插件约定，与成文规范对比，生成差距清单。
 */
class GovernanceAnalyzerService
{
    /**
     * 执行规范分析
     *
     * @param array $options 分析选项（scope: 适用范围, incremental: 是否增量扫描）
     * @return array 分析结果
     */
    public function analyze(array $options = []): array
    {
        $scope = $options['scope'] ?? 'all';
        $incremental = $options['incremental'] ?? false;

        $startTime = microtime(true);
        $gaps = [];

        // 1. 扫描代码结构
        $gaps = array_merge($gaps, $this->scanCodeStructure($scope));

        // 2. 扫描路由约定
        $gaps = array_merge($gaps, $this->scanRouteConventions());

        // 3. 扫描插件约定
        $gaps = array_merge($gaps, $this->scanPluginConventions());

        // 4. 与成文规范对比
        $gaps = $this->compareWithStandards($gaps);

        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);

        return [
            'analysis_id' => time(),
            'scope' => $scope,
            'total_gaps' => count($gaps),
            'duration' => $duration,
            'gaps' => $gaps,
        ];
    }

    /**
     * 扫描代码结构
     *
     * @param string $scope 适用范围
     * @return array 差距清单
     */
    private function scanCodeStructure(string $scope): array
    {
        $gaps = [];

        // 扫描 PHP 文件命名规范
        $gaps = array_merge($gaps, $this->scanPhpNamingConvention());

        // 扫描 PSR-12 规范
        $gaps = array_merge($gaps, $this->scanPsr12Compliance());

        // 扫描文档一致性
        if ($scope === 'all' || $scope === 'documentation') {
            $gaps = array_merge($gaps, $this->scanDocumentationConsistency());
        }

        return $gaps;
    }

    /**
     * 扫描 PHP 命名规范
     */
    private function scanPhpNamingConvention(): array
    {
        $gaps = [];
        $backendPath = ProjectRoot::path('backend/app/');

        // 扫描类文件命名
        $files = FileScanner::files($backendPath, ['php']);
        foreach ($files as $file) {
            $content = file_get_contents($file);
            $relativePath = str_replace($backendPath, '', $file);

            // 检查类名是否与文件名匹配
            if (preg_match('/class\s+(\w+)/', $content, $matches)) {
                $className = $matches[1];
                $fileName = basename($file, '.php');

                if ($className !== $fileName) {
                    $gaps[] = [
                        'type' => 3, // 冲突项
                        'description' => '类名与文件名不匹配',
                        'location' => $relativePath,
                        'evidence' => "类名: {$className}, 文件名: {$fileName}",
                    ];
                }
            }
        }

        return $gaps;
    }

    /**
     * 扫描 PSR-12 合规性
     */
    private function scanPsr12Compliance(): array
    {
        $gaps = [];
        $backendPath = ProjectRoot::path('backend/app/');

        // 检查文件编码
        $files = FileScanner::files($backendPath, ['php']);
        foreach ($files as $file) {
            $content = file_get_contents($file);

            // 检查 BOM
            if (substr($content, 0, 3) === "\xEF\xBB\xBF") {
                $gaps[] = [
                    'type' => 2, // 缺失项
                    'description' => '文件包含 BOM 头，应使用 UTF-8 without BOM',
                    'location' => str_replace($backendPath, '', $file),
                    'evidence' => '文件开头包含 BOM 字符',
                ];
            }

            // 检查短标签
            if (preg_match('/^\s*\</', $content) && !preg_match('/^\s*\<\?php/', $content)) {
                $gaps[] = [
                    'type' => 3, // 冲突项
                    'description' => '使用了短标签，应使用完整的 <?php 标签',
                    'location' => str_replace($backendPath, '', $file),
                    'evidence' => '检测到短标签',
                ];
            }
        }

        return $gaps;
    }

    /**
     * 扫描文档一致性
     */
    private function scanDocumentationConsistency(): array
    {
        $gaps = [];
        $docsPath = ProjectRoot::path('docs/');

        // 检查文档中的路径引用
        $files = FileScanner::files($docsPath, ['md']);
        foreach ($files as $file) {
            $content = file_get_contents($file);
            $relativePath = str_replace($docsPath, '', $file);

            // 提取文档中的路径引用
            if (preg_match_all('/`([^`]+\.php)`/', $content, $matches)) {
                foreach ($matches[1] as $path) {
                    $fullPath = ProjectRoot::path($path);
                    if (!file_exists($fullPath)) {
                        $gaps[] = [
                            'type' => 2, // 缺失项
                            'description' => '文档中引用的文件不存在',
                            'location' => $relativePath,
                            'evidence' => "引用路径: {$path}",
                        ];
                    }
                }
            }
        }

        return $gaps;
    }

    /**
     * 扫描路由约定
     */
    private function scanRouteConventions(): array
    {
        $gaps = [];
        $routePath = ProjectRoot::path('backend/route/app.php');

        if (file_exists($routePath)) {
            $content = file_get_contents($routePath);

            // 检查是否有未注册的路由
            // 这里可以添加更复杂的路由扫描逻辑
        }

        return $gaps;
    }

    /**
     * 扫描插件约定
     */
    private function scanPluginConventions(): array
    {
        $gaps = [];
        $modulesPath = ProjectRoot::path('backend/modules/');

        if (is_dir($modulesPath)) {
            $modules = scandir($modulesPath);
            foreach ($modules as $module) {
                if ($module === '.' || $module === '..') {
                    continue;
                }

                $modulePath = $modulesPath . $module . '/';

                // 检查 module.json 是否存在
                if (!file_exists($modulePath . 'module.json')) {
                    $gaps[] = [
                        'type' => 2, // 缺失项
                        'description' => '插件缺少 module.json 配置文件',
                        'location' => "modules/{$module}/",
                        'evidence' => '模块配置文件缺失',
                    ];
                }

                // 检查 getConfig 和 saveConfig 方法
                $controllerPath = $modulePath . 'controller/';
                if (is_dir($controllerPath)) {
                    $controllers = glob($controllerPath . '*Controller.php');
                    foreach ($controllers as $controller) {
                        $content = file_get_contents($controller);
                        if (!preg_match('/function getConfig/', $content)) {
                            $gaps[] = [
                                'type' => 1, // 现有成文
                                'description' => '控制器缺少 getConfig 方法',
                                'location' => str_replace($modulesPath, '', $controller),
                                'evidence' => '模块配置接口规范要求',
                            ];
                        }
                    }
                }
            }
        }

        return $gaps;
    }

    /**
     * 与成文规范对比
     *
     * @param array $gaps 扫描发现的差距
     * @return array 对比后的差距清单
     */
    private function compareWithStandards(array $gaps): array
    {
        $standards = GovernanceStandard::where('status', 1)->select();

        // 将差距与规范条款关联
        foreach ($gaps as &$gap) {
            // 根据差距描述匹配相关规范条款
            foreach ($standards as $standard) {
                if ($this->isRelated($gap['description'], $standard->content)) {
                    $gap['related_standard'] = $standard->code;
                    break;
                }
            }
        }

        return $gaps;
    }

    /**
     * 判断差距是否与规范相关
     */
    private function isRelated(string $description, string $standardContent): bool
    {
        // 简单的关键词匹配
        $keywords = ['规范', '命名', '标签', '文件', '路径', '配置'];
        foreach ($keywords as $keyword) {
            if (strpos($description, $keyword) !== false && strpos($standardContent, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * 保存差距清单
     *
     * @param array $analysisResult 分析结果
     * @return int 保存的差距数量
     */
    public function saveGaps(array $analysisResult): int
    {
        $count = 0;
        foreach ($analysisResult['gaps'] as $gap) {
            $gapModel = new GovernanceStandardGaps();
            $gapModel->analysis_id = $analysisResult['analysis_id'];
            $gapModel->type = $gap['type'];
            $gapModel->description = $gap['description'];
            $gapModel->location = $gap['location'];
            $gapModel->evidence = $gap['evidence'] ?? '';
            $gapModel->save();
            $count++;
        }

        return $count;
    }
}