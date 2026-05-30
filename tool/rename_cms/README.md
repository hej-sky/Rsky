# CMS名称批量替换工具

## 简介

这是一个用于批量替换项目中CMS名称的自动化工具。采用**上下文感知替换引擎**，智能区分变量名、字符串值、CSS类名等不同场景，确保替换后的代码正确可用。

### 核心特性

- **上下文感知替换**：变量名用英文，字符串值用中文，CSS类名用品牌前缀
- **三个核心名称输入**：中文名称、英文名称（首字母大写）、驼峰命名（首字母小写）
- **智能品牌前缀生成**：自动从英文名称提取品牌前缀
- **严格名称验证**：每个名称都有格式校验，防止输入错误
- **自动项目定位**：自动查找项目根目录，无需手动指定路径
- **自动备份**：执行前自动创建备份，支持一键恢复

### 适用场景

- 基于RskyCMS二次开发，需要修改为自己品牌的CMS名称
- 需要保留版权信息的情况下进行名称替换
- 批量替换项目中的多个相关名称变体
- 使用中文品牌名（如"随心CMS"）但代码中保持英文变量名

## 目录结构

```
rename_cms/
├── rename_cms.bat      # Windows批处理脚本（快捷启动，GBK编码）
├── rename_cms.py       # Python核心脚本
└── README.md           # 本文档
```

## 快速开始

### 前置要求

- **Python 3.x** - 确保已安装Python并添加到系统PATH
- 工具支持自动定位项目根目录，也支持手动指定

### 方法一：使用批处理脚本（推荐）

双击运行 `rename_cms.bat`，按提示输入三个核心名称即可。

### 方法二：使用Python命令行

```bash
# 基本用法（完全替换）
python tool/rename_cms/rename_cms.py --name "随心CMS" --english "SuixinCMS" --camel "suixinCms"

# 保留版权模式
python tool/rename_cms/rename_cms.py --name "随心CMS" --english "SuixinCMS" --camel "suixinCms" --reserved

# 试运行模式（预览变更，不修改文件）
python tool/rename_cms/rename_cms.py --name "随心CMS" --english "SuixinCMS" --camel "suixinCms" --dry-run

# 指定项目目录
python tool/rename_cms/rename_cms.py --name "随心CMS" --english "SuixinCMS" --camel "suixinCms" --dir "D:\path\to\project"

# 不创建备份
python tool/rename_cms/rename_cms.py --name "随心CMS" --english "SuixinCMS" --camel "suixinCms" --no-backup
```

## 三个核心名称

工具要求输入**三个核心名称**，这是确保替换正确性的关键：

| 输入项 | 规则 | 示例 | 用途 |
|--------|------|------|------|
| **中文名称** | 至少2个字符 | 随心CMS | 页面title、版权说明、介绍文字、author字段值 |
| **英文名称** | 首字母**必须大写**，只能包含字母和数字 | SuixinCMS | 变量名、类名、命名空间、对象名 |
| **驼峰命名** | 首字母**必须小写**，必须包含大写字母 | suixinCms | 变量名、函数名、JS对象属性 |

### 名称验证规则

工具会对每个名称进行严格验证，**不符合规则直接报错，不自动修正**：

```
中文名称验证：
  ✅ 至少2个字符

英文名称验证：
  ❌ 首字母必须大写（输入 suixinCMS → 报错）
  ❌ 只能包含字母和数字（输入 Suixin-CMS → 报错）

驼峰命名验证：
  ❌ 首字母必须小写（输入 SuixinCms → 报错）
  ❌ 必须包含大写字母（输入 suixincms → 报错，不符合驼峰规则）
  ❌ 只能包含字母和数字（输入 suixin-cms → 报错）
```

## 自动派生名称

根据三个核心名称，工具自动生成以下派生名称：

```
输入:
  中文名称: 随心CMS
  英文名称: SuixinCMS
  驼峰命名: suixinCms

自动派生:
  短横线格式: suixin-cms     （用于URL、目录名、包名）
  下划线格式: suixin_cms     （用于配置文件、变量名）
  品牌前缀:   suixin         （用于CSS类名、变量前缀、命名空间）
  数据库名:   suixincms      （用于MySQL数据库名）
  数据库前缀: suixin_cms_    （用于数据表名前缀）
```

**品牌前缀生成规则**：从短横线名称中去除末尾的 `-cms` 后缀，只保留纯品牌前缀。
例如 `SuixinCMS` → `suixin-cms` → `suixin`

## 使用步骤

### 步骤1：准备三个名称

在运行工具前，先想好你的三个核心名称：
- 中文品牌名（用户看到的名称）
- 英文类名（首字母大写）
- 驼峰变量名（首字母小写）

### 步骤2：选择替换模式

| 模式 | 说明 | 适用场景 |
|------|------|----------|
| 完全替换 | 替换所有出现的旧名称，包括版权信息 | 彻底去除原品牌信息 |
| 保留版权 | 保留版权信息、代码注释中的作者信息 | 尊重原作者，仅修改品牌名 |
| 试运行 | 预览将要进行的变更，不修改任何文件 | 谨慎操作前先预览（强烈推荐） |

### 步骤3：执行替换

1. 运行 `rename_cms.bat` 或使用命令行
2. 选择替换模式（输入 1/2/3）
3. 依次输入三个核心名称
4. 查看替换规则预览
5. 确认操作（输入 y）
6. 等待处理完成

### 步骤4：验证结果

替换完成后，建议进行以下验证：

1. **试运行验证**：先使用 `--dry-run` 模式预览变更
2. 检查前端项目是否正常编译
3. 检查后端PHP是否正常启动
4. 检查数据库配置是否正确
5. 如有问题，使用自动创建的备份恢复

## 命令行参数详解

| 参数 | 简写 | 说明 | 示例 |
|------|------|------|------|
| --name | -n | CMS中文名称（必填） | --name "随心CMS" |
| --english | -e | CMS英文名称（首字母大写，必填） | --english "SuixinCMS" |
| --camel | -c | 驼峰命名（首字母小写，必填） | --camel "suixinCms" |
| --reserved | -r | 保留版权模式 | --reserved |
| --dry-run | -d | 试运行模式，不修改文件 | --dry-run |
| --no-backup | - | 不创建备份目录 | --no-backup |
| --dir | - | 项目根目录路径（留空自动检测） | --dir "D:\project" |

## 上下文感知替换

这是本工具的核心特性——根据代码行的**上下文环境**智能选择替换目标：

### 替换规则表

| 上下文类型 | 触发场景 | 替换目标 | 示例 |
|-----------|---------|---------|------|
| **变量名** | `window.RskyCMS`、`namespace app\rsky\`、`class RskyCms` | 英文名称/驼峰 | `window.SuixinCMS`、`namespace app\suixin\` |
| **字符串值** | `'RskyCMS'`、`title: RskyCMS`、`author = 'RskyCMS'` | 中文名称 | `'随心CMS'`、`title: 随心CMS`、`author = '随心CMS'` |
| **CSS类名** | `.rsky-header`、`.rsky-footer` | 品牌前缀 | `.suixin-header`、`.suixin-footer` |
| **通用** | 目录名、URL、数据库名、配置文件值 | 对应格式 | `suixin-cms`、`suixin_cms_` |

### 实际替换示例

```javascript
// 变量名 → 英文（不用中文）
window.RskyCMS              →  window.SuixinCMS
RskyCMS.layout              →  SuixinCMS.layout
RskyCMS.common.logout()     →  SuixinCMS.common.logout()

// 字符串值 → 中文
default: 'RskyCMS'          →  default: '随心CMS'
siteConfig.siteName = 'RskyCMS'  →  siteConfig.siteName = '随心CMS'
<title>RskyCMS</title>      →  <title>随心CMS</title>

// CSS类名 → 品牌前缀
.rsky-header                →  .suixin-header
.rsky-footer                →  .suixin-footer
.rsky-content-section       →  .suixin-content-section

// 通用 → 对应格式
'rsky-cms'                  →  'suixin-cms'
DB_NAME = 'rsky_cms'        →  DB_NAME = 'suixin_cms'
rsky_                       →  suixin_cms_
```

## 高级配置

### 自定义名称映射

编辑 [rename_cms.py](file:///d:/gitee/rsky-cms/tool/rename_cms/rename_cms.py) 文件中的配置区：

```python
# 新配置 - 手动指定核心名称
NEW_CMS_NAME = "随心CMS"        # 中文名称
NEW_ENGLISH_NAME = "SuixinCMS"  # 英文名称（首字母大写）
NEW_CAMEL_NAME = "suixinCms"    # 驼峰命名（首字母小写）

# 可选：覆盖自动生成的值
NEW_DB_NAME = "customdb"        # 数据库名（覆盖自动生成）
NEW_DB_PREFIX = "custom_"       # 数据库前缀（覆盖自动生成）
NEW_API_PHP_URL = "https://api.example.com/api.php"
NEW_DEFAULT_URL = "api.example.com"
```

### 修改忽略列表

```python
# 需要忽略的目录
IGNORE_DIRS = [
    '.git', '.svn', 'node_modules',
    # 添加需要忽略的目录...
]

# 需要忽略的文件
IGNORE_FILES = [
    'rename_cms.py',
    # 添加需要忽略的文件...
]
```

### 自定义版权保护规则

在保留版权模式下，以下模式的内容不会被替换：

```python
COPYRIGHT_PATTERNS = [
    r'版权',
    r'copyright',
    r'作者',
    r'author.*:',
    r'祝您工作愉快',
    r'# ',   # Markdown一级标题
    r'\*\*RskyCMS\*\*',  # Markdown加粗
]
```

## 文件处理规则

### 会处理的文件

- PHP文件（.php）
- JavaScript/TypeScript文件（.js, .ts, .tsx, .jsx）
- Vue组件（.vue）
- HTML文件（.html）
- 样式文件（.css, .scss, .less）
- 配置文件（.json, .yaml, .yml, .env, .ini）
- 文档文件（.md, .txt）
- SQL文件（.sql）

### 不会处理的文件

- `.git`、`.svn` 等版本控制目录
- `node_modules`、`vendor` 等依赖目录
- `dist`、`build` 等构建输出目录
- `__pycache__` 等Python缓存目录
- `rename_cms.py`、`rename_cms.bat` 等工具脚本本身
- 二进制文件（图片、字体等）

## 备份与恢复

### 自动备份

默认情况下，工具会在执行替换前自动创建备份：

```
项目根目录/
└── backup_20240101_120000/    # 时间戳命名的备份目录
    ├── admin/
    └── backend/
```

备份会排除以下目录以节省空间：
- `node_modules`
- `vendor`
- `dist`
- `build`
- `__pycache__`

### 手动恢复

```powershell
# Windows PowerShell示例
Copy-Item -Path backup_20240101_120000\admin\* -Destination admin\ -Recurse -Force
Copy-Item -Path backup_20240101_120000\backend\* -Destination backend\ -Recurse -Force
```

## 常见问题

### Q: 替换后项目无法启动怎么办？

A: 
1. **先使用 `--dry-run` 模式预览**，确认替换规则正确
2. 检查是否有遗漏的手动配置项（如.env文件中的数据库配置）
3. 使用备份恢复原始文件

### Q: 英文名称首字母没大写怎么办？

A: 工具会**直接报错**，不会自动修正。这是为了防止自动修正导致不符合预期的结果。请按要求重新输入。

### Q: 驼峰命名全小写怎么办？

A: 同样会报错。驼峰命名必须包含大写字母，如 `suixinCms`（C大写）。

### Q: 可以只替换部分目录吗？

A: 当前工具会处理 `admin/`、`backend/` 两个目录。如需自定义，修改 [rename_cms.py](file:///d:/gitee/rsky-cms/tool/rename_cms/rename_cms.py) 中的 `subdirs` 列表。

### Q: 替换后Git显示大量变更怎么办？

A: 这是正常现象，因为工具修改了多个文件。建议：
1. 替换前提交当前工作
2. 替换后仔细检查变更
3. 确认无误后再提交

### Q: 可以撤销替换吗？

A: 可以通过以下方式撤销：
1. 使用自动创建的备份目录恢复
2. 使用 `git checkout .` 恢复（如果替换前有提交）
3. 重新运行工具，将新旧名称互换

## 技术细节

### 编码处理

工具支持多种文件编码：
- 优先尝试 UTF-8 编码读取
- 失败时尝试 GBK 编码
- 写入时统一使用 UTF-8 编码

### 上下文识别算法

```
字符串上下文识别：
  ✅ 引号内的值：'RskyCMS'、"RskyCMS"
  ✅ title字段：title: 'RskyCMS'
  ✅ description字段：description: 'RskyCMS'
  ✅ author字段：'author': 'RskyCMS'、$module->author = 'RskyCMS'

变量上下文识别：
  ✅ 对象属性：window.RskyCMS
  ✅ 命名空间：namespace app\rsky\
  ✅ 类/函数声明：class RskyCms
  ✅ PHP use语句：use app\rsky\controller

CSS上下文识别：
  ✅ CSS选择器：.rsky-header、.rsky-footer
```

### 品牌前缀生成

```
英文名称: SuixinCMS
  ↓ 转短横线（智能分割）
短横线格式: suixin-cms
  ↓ 去除 -cms 后缀
品牌前缀: suixin

特殊处理：
  SuixinCMS    → suixin-cms → suixin
  MyApp        → my-app     → my
  FastCMS      → fast-cms   → fast
```

### 替换算法

使用正则表达式进行精确替换：
- `re.escape()` 转义特殊字符
- `re.sub()` 执行替换
- 避免部分匹配问题（如 `rsky` 不会匹配 `rskycms`）
- 上下文过滤确保替换目标正确

## 更新日志

### v2.0
- 新增上下文感知替换引擎
- 新增三个核心名称输入（中文、英文、驼峰）
- 新增严格名称验证
- 新增品牌前缀自动提取（去除-cms后缀）
- 新增自动项目根目录定位
- 修复中文名称错误替换到变量名的bug
- 修复CSS前缀带-cms后缀的bug
- 优化批量处理目录（admin/backend）

### v1.0
- 初始版本
- 支持完全替换和保留版权两种模式
- 支持试运行模式
- 自动备份功能

## 技术支持

如遇问题，请检查：
1. Python版本是否为 3.x
2. 是否在项目根目录下执行
3. 是否有文件权限问题
4. 查看控制台输出的错误信息
5. 使用 `--dry-run` 模式预览替换规则
