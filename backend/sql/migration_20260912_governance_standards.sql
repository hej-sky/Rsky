-- -------------------------------------------------
-- 迁移脚本：governance_standards（规范条款表）
-- 创建时间：2026-09-12
-- 用途：存储项目开发规范条款数据
-- -------------------------------------------------

CREATE TABLE `governance_standards` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL COMMENT '条款编号（如：PSR-001）',
  `title` varchar(200) NOT NULL COMMENT '条款标题',
  `content` text NOT NULL COMMENT '条款内容',
  `scope` varchar(100) NOT NULL DEFAULT 'all' COMMENT '适用范围：all/backend/frontend/database',
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '状态：0待确认,1生效,2废弃',
  `positive_example` text COMMENT '正面示例（代码片段）',
  `negative_example` text COMMENT '反面示例（代码片段）',
  `rationale` text COMMENT '条款依据（如：PSR-12规范）',
  `creator_id` int(10) UNSIGNED NOT NULL COMMENT '创建人',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `discard_time` datetime DEFAULT NULL COMMENT '废弃时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_code` (`code`),
  KEY `idx_status` (`status`),
  KEY `idx_scope` (`scope`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='规范条款表';

-- 初始化数据：基础规范条款
INSERT INTO `governance_standards` (`code`, `title`, `content`, `scope`, `status`, `positive_example`, `negative_example`, `rationale`, `creator_id`) VALUES
('PSR-001', 'PHP文件必须使用<?php标签', '所有PHP文件必须使用完整的<?php标签，禁止使用短标签<?。文件编码必须为UTF-8 without BOM。', 'backend', 1, '<?php\nnamespace app\model;', '<? echo "Hello";', 'PSR-12: 通用代码编码规范', 1),
('PSR-002', '命名空间声明后必须有一个空行', '命名空间声明后必须有一个空行，use导入语句块后也必须有一个空行。', 'backend', 1, '<?php\nnamespace app\model;\n\nuse think\Model;', '<?php\nnamespace app\model;\nuse think\Model;', 'PSR-12: 命名空间和use导入', 1),
('PSR-003', '类名必须使用StudlyCaps驼峰式', '类名必须使用首字母大写的驼峰式命名。接口名必须以Interface结尾。', 'backend', 1, 'class GovernanceStandard extends Model', 'class governance_standard', 'PSR-4: 自动加载规范', 1),
('PSR-004', '方法名必须使用camelCase驼峰式', '方法名必须使用首字母小写的驼峰式命名。', 'backend', 1, 'public function listQuery()', 'public function list_query()', 'PSR-12: 方法命名', 1),
('PSR-005', '常量必须全部大写', '类中常量必须全部大写，单词间用下划线分隔。', 'backend', 1, 'const SUPER_ADMIN_ID = 1;', 'const superAdminId = 1;', 'PSR-12: 常量命名', 1),
('DOC-001', '文档必须与代码同步更新', '当代码发生变更时，相关文档必须同步更新。文档中的路径、命令、端口等引用必须与代码现状一致。', 'all', 1, '代码修改后同步更新README.md', '代码已更新但文档仍使用旧路径', '项目规范治理要求', 1),
('SEC-001', '禁止硬编码敏感信息', '禁止在代码中硬编码密码、密钥、AppSecret等敏感信息。必须使用环境变量或配置中心。', 'backend', 1, 'env(''DB_PASSWORD'')', '$password = ''123456'';', '安全漏洞检查要求', 1),
('SEC-002', '用户输入必须过滤', '所有用户输入必须经过过滤和验证，防止SQL注入、XSS等攻击。', 'backend', 1, 'input(''param.name/s'')', '$_GET[''name'']', 'OWASP安全规范', 1);