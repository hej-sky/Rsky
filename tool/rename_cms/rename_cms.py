# -*- coding: utf-8 -*-
"""
CMS名称批量替换工具
支持两种模式：
  1. 完全替换：替换项目中所有相关名称
  2. 保留版权：保留版权信息和代码注释中的名称

使用方法：
  python rename_cms.py
"""

import os
import re
import sys
import shutil
import datetime
import argparse
from pathlib import Path

# ==========================================
# 配置区 - 修改以下变量实现自定义替换
# ==========================================

# 原始配置
OLD_CMS_NAME = "RskyCMS"          # 原始CMS名称
OLD_NAME_KEBAB = "rsky-cms"       # 原始名称（短横线分隔）
OLD_NAME_SNAKE = "rsky_cms"       # 原始名称（下划线分隔）
OLD_NAME_CAMEL = "RskyCms"        # 原始名称（驼峰）
OLD_NAME_LOWER = "rsky"           # 原始名称（小写，用于变量前缀）

# 数据库相关
OLD_DB_NAME = "rskycms"           # 原始数据库名
OLD_DB_PREFIX = "rsky_"           # 原始数据库表前缀

# API和URL相关
OLD_DEFAULT_URL = "localhost:8000"    # 原始默认URL
OLD_API_PHP_URL = "http://localhost:8000/api.php"  # 原始api.php完整URL

# 新配置 - 在此处修改为你的新名称
# 示例：
# NEW_CMS_NAME = "随心所欲CMS"
# NEW_ENGLISH_NAME = "SuoxinCMS"
# NEW_CAMEL_NAME = "suoxinCms"
NEW_CMS_NAME = ""                 # CMS中文名称（必填，如：随心所欲CMS）
NEW_ENGLISH_NAME = ""             # CMS英文名称（首字母大写，如：SuoxinCMS）
NEW_CAMEL_NAME = ""               # 驼峰命名（首字母小写，必须有大写，如：suoxinCms）

# 数据库相关
NEW_DB_NAME = ""                  # 新数据库名（留空自动生成）
NEW_DB_PREFIX = ""                # 新数据库表前缀（留空自动生成）

# API和URL相关
NEW_DEFAULT_URL = ""              # 新默认URL（留空使用localhost:8000）
NEW_API_PHP_URL = ""              # 新api.php完整URL（留空自动生成）

# ==========================================
# 文件过滤配置
# ==========================================

# 需要忽略的目录
IGNORE_DIRS = [
    '.git', '.svn', '.idea', '.vscode',
    'node_modules', 'vendor', 'dist', 'build',
    '__pycache__', '.pytest_cache',
    '.DS_Store', 'Thumbs.db',
]

# 需要忽略的文件（不会进行替换）
IGNORE_FILES = [
    'rename_cms.py',              # 本脚本
    'rename_cms.bat',             # Windows批处理
    'rename_cms_wrapper.py',      # 根目录入口脚本
]

# 需要处理的文件扩展名
TEXT_EXTENSIONS = [
    '.php', '.js', '.vue', '.ts', '.tsx', '.jsx',
    '.html', '.css', '.scss', '.less',
    '.md', '.txt', '.json', '.yaml', '.yml',
    '.sql', '.xml', '.env', '.conf', '.ini',
    '.gitignore', '.editorconfig', '.babelrc',
    '.htaccess', '.htpasswd',
]

# 保留版权模式下，不替换的内容模式
COPYRIGHT_PATTERNS = [
    r'版权',
    r'copyright',
    r'Copyright',
    r'COPYRIGHT',
    r'作者',
    r'author.*:',
    r'作者.*:',
    r'维护者',
    r'Team',
    r'祝您工作愉快',
    r'# ',   # Markdown一级标题（文档标题）
    r'\*\*RskyCMS\*\*',  # Markdown加粗
]

# ==========================================
# 核心功能
# ==========================================

def to_pinyin_initial(name):
    """将中文名称转换为拼音首字母（简化版）"""
    # 这里简单返回名称本身，实际使用时需要手动配置
    return name


def generate_new_names(cms_name):
    """根据输入的CMS名称自动生成各种格式的名称"""
    import re
    
    # 生成短横线分隔格式（小写）
    kebab = re.sub(r'[^a-zA-Z0-9\u4e00-\u9fff]+', '-', cms_name).strip('-').lower()
    # 移除中文，只保留字母数字
    kebab = re.sub(r'[\u4e00-\u9fff]+', '', kebab).strip('-')
    if not kebab:
        kebab = 'mycms'
    
    # 生成下划线分隔格式
    snake = kebab.replace('-', '_')
    
    # 生成驼峰格式（首字母大写）
    parts = kebab.split('-')
    camel = ''.join(p.capitalize() for p in parts)
    if camel:
        camel = camel[0].upper() + camel[1:]
    
    # 生成小写格式
    lower = kebab
    
    # 数据库名
    db_name = kebab.replace('-', '')
    
    # 数据库前缀
    db_prefix = kebab.replace('-', '_') + '_'
    
    # CSS前缀
    css_prefix = kebab.replace('_', '-') + '-'
    
    # API URL
    api_php_url = f"http://localhost:8000/api.php"
    
    return {
        'cms_name': cms_name,
        'kebab': kebab,
        'snake': snake,
        'camel': camel,
        'lower': lower,
        'db_name': db_name,
        'db_prefix': db_prefix,
        'api_php_url': api_php_url,
        'default_url': 'localhost:8000',
    }


def is_text_file(filepath):
    """判断是否为文本文件"""
    ext = Path(filepath).suffix.lower()
    name = Path(filepath).name.lower()
    
    # 检查扩展名
    if ext in TEXT_EXTENSIONS:
        return True
    
    # 检查特殊文件名
    if name in ['.gitignore', '.editorconfig', '.babelrc', '.env']:
        return True
    
    # 无扩展名的配置文件
    if '.' not in name and name.lower() in ['makefile', 'dockerfile', 'vagrantfile']:
        return True
    
    return False


def should_ignore_dir(dir_name):
    """判断是否应忽略该目录"""
    return dir_name in IGNORE_DIRS


def should_ignore_file(file_name):
    """判断是否应忽略该文件"""
    return file_name in IGNORE_FILES


def is_copyright_line(line, patterns=None):
    """判断某行是否包含版权信息"""
    if patterns is None:
        patterns = COPYRIGHT_PATTERNS
    
    line_lower = line.lower()
    for pattern in patterns:
        if re.search(pattern, line, re.IGNORECASE):
            return True
    return False


def replace_in_line(line, replacements, reserved_copyright=False, filepath=''):
    """在单行中进行替换
    
    核心策略：根据行上下文决定使用哪种名称替换
    - 变量名/类名/命名空间/对象名 → 使用英文名称（SuixinCMS）
    - 字符串值（页面title、版权说明、介绍、author字段） → 使用中文名称（随心CMS）
    - CSS类名前缀（.rsky-） → 使用短横线前缀（suixin-）
    - 目录/文件名中的旧名称 → 使用短横线名称（suixin-cms）
    """
    # 保留版权模式下，跳过版权相关行
    if reserved_copyright and is_copyright_line(line):
        return line, False
    
    changed = False
    result = line
    
    for rule in replacements:
        old = rule['old']
        new = rule['new']
        
        if old == new:
            continue
        
        pattern = re.escape(old)
        if not re.search(pattern, result):
            continue
        
        # 如果规则指定了上下文过滤条件，检查当前行是否匹配
        if 'context' in rule:
            if not _match_context(line, rule['context'], filepath):
                continue
        
        result = re.sub(pattern, new, result)
        changed = True
    
    return result, changed


def _match_context(line, context, filepath):
    """检查当前行是否匹配指定的上下文
    
    上下文类型：
    - 'variable': 变量名/类名/命名空间上下文（不用中文）
    - 'string': 字符串值上下文（可以用中文）
    - 'css': CSS类名上下文
    - 'any': 任何上下文都可以替换
    """
    if context == 'any':
        return True
    
    if context == 'string':
        # 字符串上下文：行中包含引号/反引号包裹的内容
        # 或者出现在 title、copyright、description、author 等字段值中
        string_patterns = [
            r"['\"].*?" + re.escape(OLD_CMS_NAME) + r".*?['\"]",  # 在引号内
            r'title.*[=:]\s*.*' + re.escape(OLD_CMS_NAME),         # title字段
            r'description.*[=:]\s*.*' + re.escape(OLD_CMS_NAME),   # description字段
            r'copyright.*[=:]\s*.*' + re.escape(OLD_CMS_NAME),      # copyright字段
            r"['\"]author['\"].*?" + re.escape(OLD_CMS_NAME),       # author字段
            r'author\s*=\s*.*' + re.escape(OLD_CMS_NAME),           # author赋值
            r'祝.*工作愉快',                                          # 祝福语
        ]
        for pat in string_patterns:
            if re.search(pat, line, re.IGNORECASE):
                return True
        return False
    
    if context == 'variable':
        # 变量上下文：出现在代码标识符位置（不在引号字符串值内）
        # 例如：window.RskyCMS、namespace app\rsky\、class RskyCms
        variable_patterns = [
            r'\b\w*\.' + re.escape(OLD_CMS_NAME) + r'\b',          # 对象属性：window.RskyCMS
            r'namespace\s+.*' + re.escape(OLD_CMS_NAME),            # 命名空间
            r'(class|function)\s+' + re.escape(OLD_CMS_NAME),        # 类/函数声明
            r'window\.' + re.escape(OLD_CMS_NAME),                   # window.RskyCMS
            r'use\s+.*' + re.escape(OLD_CMS_NAME),                   # PHP use语句
        ]
        for pat in variable_patterns:
            if re.search(pat, line, re.IGNORECASE):
                return True
        return False
    
    if context == 'css':
        # CSS上下文：出现在类名中
        if re.search(r'\.' + re.escape(OLD_NAME_LOWER), line):
            return True
        return False
    
    return True


def process_file(filepath, replacements, reserved_copyright=False, dry_run=False):
    """处理单个文件"""
    try:
        with open(filepath, 'r', encoding='utf-8') as f:
            lines = f.readlines()
    except UnicodeDecodeError:
        try:
            with open(filepath, 'r', encoding='gbk') as f:
                lines = f.readlines()
        except Exception:
            return False, 0, []
    except Exception:
        return False, 0, []
    
    new_lines = []
    changes = []
    changed_count = 0
    
    for line_num, line in enumerate(lines, 1):
        new_line, changed = replace_in_line(line, replacements, reserved_copyright, filepath)
        new_lines.append(new_line)
        if changed:
            changed_count += 1
            # 记录变更信息
            for rule in replacements:
                old = rule['old']
                new = rule['new']
                if old != new and old in line:
                    changes.append({
                        'line': line_num,
                        'old': old,
                        'new': new,
                        'content': line.strip()
                    })
    
    if dry_run:
        return True, changed_count, changes
    
    # 写入文件
    if changed_count > 0:
        try:
            with open(filepath, 'w', encoding='utf-8') as f:
                f.writelines(new_lines)
        except Exception:
            return False, 0, []
    
    return True, changed_count, changes


def process_directory(base_dir, replacements, reserved_copyright=False, dry_run=False):
    """处理整个目录"""
    results = {
        'processed': 0,
        'changed': 0,
        'errors': 0,
        'files': []
    }
    
    for root, dirs, files in os.walk(base_dir):
        # 过滤忽略的目录
        dirs[:] = [d for d in dirs if not should_ignore_dir(d)]
        
        for filename in files:
            if should_ignore_file(filename):
                continue
            
            filepath = os.path.join(root, filename)
            
            if not is_text_file(filepath):
                continue
            
            success, count, changes = process_file(
                filepath, replacements, reserved_copyright, dry_run
            )
            
            if success:
                results['processed'] += 1
                if count > 0:
                    results['changed'] += 1
                    results['files'].append({
                        'path': os.path.relpath(filepath, base_dir),
                        'count': count,
                        'changes': changes
                    })
            else:
                results['errors'] += 1
    
    return results


def print_banner():
    """打印程序标题"""
    print("=" * 60)
    print("          CMS名称批量替换工具 v1.0")
    print("          支持完全替换 / 保留版权两种模式")
    print("=" * 60)
    print()


def print_config(old_config, new_config):
    """打印替换配置"""
    print("📋 替换配置对照表：")
    print("-" * 60)
    labels = [
        ("CMS中文名称", "cms_name"),
        ("CMS英文名称", "english"),
        ("驼峰命名", "camel"),
        ("短横线名称", "kebab"),
        ("下划线名称", "snake"),
        ("小写名称", "lower"),
        ("数据库名", "db_name"),
        ("数据库前缀", "db_prefix"),
        ("API PHP URL", "api_php_url"),
        ("默认URL", "default_url"),
    ]
    
    for label, key in labels:
        old_val = old_config.get(key, '')
        new_val = new_config.get(key, '')
        marker = "✏️ " if old_val != new_val else "✅ "
        print(f"  {marker}{label:12s}: {str(old_val):30s} → {new_val}")
    print("-" * 60)
    print()


def print_results(results):
    """打印处理结果"""
    print("\n" + "=" * 60)
    print("📊 处理结果统计：")
    print("-" * 60)
    print(f"  扫描文件数: {results['processed']}")
    print(f"  修改文件数: {results['changed']}")
    print(f"  错误文件数: {results['errors']}")
    print("-" * 60)
    
    if results['files']:
        print("\n📝 变更详情：")
        print("-" * 60)
        for file_info in results['files']:
            print(f"\n  📄 {file_info['path']}")
            print(f"     变更数: {file_info['count']}")
            for change in file_info['changes'][:5]:  # 只显示前5条
                print(f"     行 {change['line']:4d}: {change['old']} → {change['new']}")
            if len(file_info['changes']) > 5:
                print(f"     ... 及其他 {len(file_info['changes']) - 5} 处变更")
    print("=" * 60)


def create_backup(base_dir):
    """创建备份目录"""
    timestamp = datetime.datetime.now().strftime('%Y%m%d_%H%M%S')
    backup_dir = os.path.join(base_dir, f'backup_{timestamp}')
    
    # 创建备份目录结构
    dirs_to_backup = ['admin', 'backend']
    
    for dir_name in dirs_to_backup:
        src_dir = os.path.join(base_dir, dir_name)
        if os.path.exists(src_dir):
            # 复制目录到备份
            dst_dir = os.path.join(backup_dir, dir_name)
            shutil.copytree(src_dir, dst_dir, ignore=shutil.ignore_patterns(
                'node_modules', 'vendor', 'dist', 'build', '__pycache__'
            ))
            print(f"  ✅ 已备份: {dir_name}/")
    
    print(f"\n  📁 备份目录: {backup_dir}")
    return backup_dir


def validate_cms_name(name):
    """验证CMS中文名称
    
    参数:
        name: CMS中文名称
    
    返回:
        tuple: (是否有效, 错误信息)
    """
    if not name or not name.strip():
        return False, "CMS名称不能为空"
    
    name = name.strip()
    if len(name) < 2:
        return False, "CMS名称至少需要2个字符"
    
    print(f"  ✅ CMS中文名称验证通过: [{name}]")
    return True, ""


def validate_english_name(name):
    """验证英文名称（首字母大写，用于类名、命名空间等）
    如果首字母不大写，直接报错，不自动修正
    
    参数:
        name: 英文名称
    
    返回:
        tuple: (是否有效, 错误信息)
    """
    if not name or not name.strip():
        return False, "英文名称不能为空"
    
    name = name.strip()
    
    if not name[0].isupper():
        return False, f"英文名称首字母必须大写！你输入的是 [{name}]，首字母 [{name[0]}] 是小写。请修正后重新输入（例如：SuoxinCMS）"
    
    if not re.match(r'^[A-Z][a-zA-Z0-9]*$', name):
        return False, f"英文名称只能包含字母和数字！你输入的是 [{name}]，包含非法字符"
    
    print(f"  ✅ CMS英文名称验证通过: [{name}]")
    return True, ""


def validate_camel_name(name):
    """验证驼峰命名（首字母小写，必须有大写字母，用于变量名）
    
    参数:
        name: 驼峰命名
    
    返回:
        tuple: (是否有效, 错误信息)
    """
    if not name or not name.strip():
        return False, "驼峰命名不能为空"
    
    name = name.strip()
    
    if not name[0].islower():
        return False, f"驼峰命名首字母必须小写！你输入的是 [{name}]，首字母 [{name[0]}] 是大写。请修正后重新输入（例如：suoxinCms）"
    
    has_upper = any(c.isupper() for c in name)
    if not has_upper:
        return False, f"驼峰命名中必须包含大写字母！你输入的是 [{name}]，全小写不符合驼峰规则（正确示例：suoxinCms）"
    
    if not re.match(r'^[a-z][a-zA-Z0-9]*$', name):
        return False, f"驼峰命名只能包含字母和数字！你输入的是 [{name}]，包含非法字符"
    
    print(f"  ✅ 驼峰命名验证通过: [{name}]")
    return True, ""


def generate_derived_names(cms_name, english_name, camel_name):
    """根据用户输入的3个核心名称生成所有派生名称
    
    参数:
        cms_name: CMS中文名称
        english_name: 英文名称（首字母大写）
        camel_name: 驼峰命名（首字母小写）
    
    返回:
        dict: 所有名称配置
    """
    import re
    
    print("\n🔧 开始自动生成派生名称...")
    print(f"  输入: 中文=[{cms_name}], 英文=[{english_name}], 驼峰=[{camel_name}]")
    
    # 短横线格式（小写）
    # 规则1: 小写字母后面跟大写字母 → 插入分隔符（如 nC → n-C）
    # 规则2: 大写字母后面跟"大写+小写" → 插入分隔符（如 CMSApi → CMS-Api）
    kebab = re.sub(r'(?<=[a-z])(?=[A-Z])|(?<=[A-Z])(?=[A-Z][a-z])', '-', english_name).lower()
    kebab = re.sub(r'[^\w\u4e00-\u9fff]+', '-', kebab).strip('-')
    print(f"  生成短横线格式: [{kebab}]")
    
    # 下划线格式
    snake = re.sub(r'(?<=[a-z])(?=[A-Z])|(?<=[A-Z])(?=[A-Z][a-z])', '_', english_name).lower()
    snake = re.sub(r'[^\w\u4e00-\u9fff]+', '_', snake).strip('_')
    print(f"  生成下划线格式: [{snake}]")
    
    # 小写格式（品牌前缀，用于CSS类名、变量前缀等）
    # 从短横线名称中去掉末尾的 -cms 部分，只保留品牌前缀
    # 例如：suixin-cms → suixin，myapp → myapp
    lower = re.sub(r'[-_]cms$', '', kebab)
    print(f"  生成品牌前缀: [{lower}]")
    
    # 数据库名（去除分隔符的小写）
    db_name = kebab.replace('-', '').replace('_', '')
    print(f"  生成数据库名: [{db_name}]")
    
    # 数据库前缀
    db_prefix = snake.replace('-', '_') + '_'
    print(f"  生成数据库前缀: [{db_prefix}]")
    
    result = {
        'cms_name': cms_name,                  # 中文名称：随心所欲CMS
        'english': english_name,               # 英文名称：SuoxinCMS
        'camel': camel_name,                   # 驼峰命名：suoxinCms
        'kebab': kebab,                        # 短横线：suoxin-cms
        'snake': snake,                        # 下划线：suoxin_cms
        'lower': lower,                        # 小写：suoxincms
        'db_name': db_name,                    # 数据库名：suoxincms
        'db_prefix': db_prefix,                # 数据库前缀：suoxin_cms_
        'api_php_url': f"http://localhost:8000/api.php",
        'default_url': 'localhost:8000',
    }
    
    print(f"  ✅ 所有派生名称生成完成！\n")
    return result


def find_project_root(start_dir=None):
    """自动查找项目根目录
    
    通过查找项目特征文件/目录来定位根目录：
    1. 查找包含 admin/、backend/ 目录的父目录
    2. 或查找包含 composer.json（PHP项目标志）的目录
    
    参数:
        start_dir: 起始查找目录（默认当前工作目录）
    
    返回:
        str: 项目根目录路径，未找到返回None
    """
    if start_dir is None:
        start_dir = os.getcwd()
    
    current = os.path.abspath(start_dir)
    
    # 最多向上查找10层
    for _ in range(10):
        # 检查是否是项目根目录（包含 admin 和 backend）
        has_admin = os.path.isdir(os.path.join(current, 'admin'))
        has_backend = os.path.isdir(os.path.join(current, 'backend'))
        has_composer = os.path.isfile(os.path.join(current, 'composer.json'))
        
        if has_admin and has_backend:
            return current
        
        if has_composer and has_admin:
            return current
        
        # 向上查找
        parent = os.path.dirname(current)
        if parent == current:  # 已到根目录
            break
        current = parent
    
    return None


def main():
    """主函数"""
    print_banner()
    
    # 解析命令行参数
    parser = argparse.ArgumentParser(description='CMS名称批量替换工具')
    parser.add_argument('--name', '-n', type=str, help='CMS中文名称')
    parser.add_argument('--english', '-e', type=str, help='CMS英文名称（首字母大写）')
    parser.add_argument('--camel', '-c', type=str, help='驼峰命名（首字母小写）')
    parser.add_argument('--reserved', '-r', action='store_true', help='保留版权模式')
    parser.add_argument('--dry-run', '-d', action='store_true', help='试运行（不实际修改文件）')
    parser.add_argument('--no-backup', action='store_true', help='不创建备份')
    parser.add_argument('--dir', type=str, default=None, help='项目根目录（留空自动检测）')
    
    args = parser.parse_args()
    
    # 获取项目根目录
    if args.dir:
        # 用户指定了目录
        base_dir = os.path.abspath(args.dir)
        if not os.path.isdir(base_dir):
            print(f"❌ 错误：目录不存在: {base_dir}")
            return
    else:
        # 自动查找项目根目录
        base_dir = find_project_root()
        if not base_dir:
            print("❌ 错误：无法自动定位项目根目录")
            print("   请确保在RskyCMS项目中运行，或使用 --dir 参数指定项目路径")
            return
        print(f"📁 自动检测到项目根目录: {base_dir}")
    
    if not os.path.isdir(base_dir):
        print(f"❌ 错误：目录不存在: {base_dir}")
        return
    
    # 获取新CMS名称
    cms_name = args.name or NEW_CMS_NAME
    if not cms_name:
        print("\n请输入以下名称（必填）：")
        while True:
            cms_name = input("1. CMS中文名称（如：随心所欲CMS）: ").strip()
            valid, error = validate_cms_name(cms_name)
            if valid:
                break
            print(f"   ❌ 错误: {error}")
    else:
        print(f"\n📝 使用命令行指定的中文名称: [{cms_name}]")
        valid, error = validate_cms_name(cms_name)
        if not valid:
            print(f"   ❌ 错误: {error}")
            return
    
    # 获取英文名称
    english_name = args.english or NEW_ENGLISH_NAME
    if not english_name:
        while True:
            english_name = input("2. CMS英文名称（首字母大写，如：SuoxinCMS）: ").strip()
            valid, error = validate_english_name(english_name)
            if valid:
                break
            print(f"   ❌ 错误: {error}")
    else:
        print(f"📝 使用命令行指定的英文名称: [{english_name}]")
        valid, error = validate_english_name(english_name)
        if not valid:
            print(f"   ❌ 错误: {error}")
            return
    
    # 获取驼峰命名
    camel_name = args.camel or NEW_CAMEL_NAME
    if not camel_name:
        while True:
            camel_name = input("3. 驼峰命名（首字母小写，如：suoxinCms）: ").strip()
            valid, error = validate_camel_name(camel_name)
            if valid:
                break
            print(f"   ❌ 错误: {error}")
    else:
        print(f"📝 使用命令行指定的驼峰命名: [{camel_name}]")
        valid, error = validate_camel_name(camel_name)
        if not valid:
            print(f"   ❌ 错误: {error}")
            return
    
    print(f"\n✅ 三个核心名称全部验证通过！")
    print(f"   中文: [{cms_name}]")
    print(f"   英文: [{english_name}]")
    print(f"   驼峰: [{camel_name}]\n")
    
    # 生成所有派生名称
    new_config = generate_derived_names(cms_name, english_name, camel_name)
    
    # 如果配置文件指定了其他值，覆盖自动生成
    if NEW_DB_NAME:
        new_config['db_name'] = NEW_DB_NAME
    if NEW_DB_PREFIX:
        new_config['db_prefix'] = NEW_DB_PREFIX
    if NEW_API_PHP_URL:
        new_config['api_php_url'] = NEW_API_PHP_URL
    if NEW_DEFAULT_URL:
        new_config['default_url'] = NEW_DEFAULT_URL
    
    # 旧配置
    old_config = {
        'cms_name': OLD_CMS_NAME,
        'english': OLD_NAME_CAMEL,
        'camel': OLD_NAME_LOWER + 'Cms',
        'kebab': OLD_NAME_KEBAB,
        'snake': OLD_NAME_SNAKE,
        'lower': OLD_NAME_LOWER,
        'db_name': OLD_DB_NAME,
        'db_prefix': OLD_DB_PREFIX,
        'api_php_url': OLD_API_PHP_URL,
        'default_url': OLD_DEFAULT_URL,
    }
    
    # 打印配置
    print_config(old_config, new_config)
    
    # 构建替换列表（上下文感知）
    # 核心原则：
    # - 变量名/类名/命名空间 → 英文/驼峰（绝不用中文）
    # - 字符串值（title、版权、介绍、author字段值） → 中文
    # - CSS类名 → 短横线前缀
    replacements = [
        # 1. 变量/对象名：window.RskyCMS → window.SuixinCMS（仅变量上下文）
        {
            'old': OLD_NAME_CAMEL,
            'new': new_config['english'],
            'context': 'variable',
            'label': f'变量名: {OLD_NAME_CAMEL} → {new_config["english"]}',
        },
        # 2. 字符串值中的RskyCMS → 中文名称（仅字符串上下文）
        {
            'old': OLD_CMS_NAME,
            'new': new_config['cms_name'],
            'context': 'string',
            'label': f'字符串值: {OLD_CMS_NAME} → {new_config["cms_name"]}',
        },
        # 3. 驼峰变量名：rskyCms → suixinCms（仅变量上下文）
        {
            'old': OLD_NAME_LOWER + 'Cms',
            'new': new_config['camel'],
            'context': 'variable',
            'label': f'驼峰变量: {OLD_NAME_LOWER}Cms → {new_config["camel"]}',
        },
        # 4. 短横线名称：rsky-cms → suixin-cms（通用，目录/URL/包名等）
        {
            'old': OLD_NAME_KEBAB,
            'new': new_config['kebab'],
            'context': 'any',
            'label': f'短横线名: {OLD_NAME_KEBAB} → {new_config["kebab"]}',
        },
        # 5. 下划线名称：rsky_cms → suixin_cms（通用，配置/变量等）
        {
            'old': OLD_NAME_SNAKE,
            'new': new_config['snake'],
            'context': 'any',
            'label': f'下划线名: {OLD_NAME_SNAKE} → {new_config["snake"]}',
        },
        # 6. 小写前缀（变量/命名空间）：rsky → suixin（仅变量上下文）
        {
            'old': OLD_NAME_LOWER,
            'new': new_config['lower'],
            'context': 'variable',
            'label': f'小写前缀: {OLD_NAME_LOWER} → {new_config["lower"]}',
        },
        # 7. CSS类名前缀：.rsky- → .suixin-（仅CSS上下文）
        {
            'old': '.' + OLD_NAME_LOWER,
            'new': '.' + new_config['lower'],
            'context': 'css',
            'label': f'CSS前缀: .{OLD_NAME_LOWER} → .{new_config["lower"]}',
        },
        # 8. 数据库名：rskycms → suixincms
        {
            'old': OLD_DB_NAME,
            'new': new_config['db_name'],
            'context': 'any',
            'label': f'数据库名: {OLD_DB_NAME} → {new_config["db_name"]}',
        },
        # 9. 数据库前缀：rsky_ → suixin_cms_
        {
            'old': OLD_DB_PREFIX,
            'new': new_config['db_prefix'],
            'context': 'any',
            'label': f'数据库前缀: {OLD_DB_PREFIX} → {new_config["db_prefix"]}',
        },
        # 10. API URL
        {
            'old': OLD_API_PHP_URL,
            'new': new_config['api_php_url'],
            'context': 'any',
            'label': f'API URL: {OLD_API_PHP_URL} → {new_config["api_php_url"]}',
        },
        # 11. 默认URL
        {
            'old': OLD_DEFAULT_URL,
            'new': new_config['default_url'],
            'context': 'any',
            'label': f'默认URL: {OLD_DEFAULT_URL} → {new_config["default_url"]}',
        },
    ]
    
    # 打印实际替换对列表
    print("🔍 实际替换规则（按上下文分类）：")
    print("-" * 80)
    for rule in replacements:
        ctx = rule.get('context', 'any')
        ctx_label = {'any': '通用', 'string': '字符串值', 'variable': '变量名', 'css': 'CSS类名'}.get(ctx, ctx)
        print(f"  [{ctx_label:4s}] {rule['label']}")
    print("-" * 80)
    print()
    
    # 确认模式
    mode_name = "保留版权模式" if args.reserved else "完全替换模式"
    print(f"📌 当前模式: {mode_name}")
    
    if args.dry_run:
        print("🔍 试运行模式（不会修改文件）\n")
    
    # 询问是否继续
    if not args.dry_run:
        confirm = input("是否继续? (y/n): ").strip().lower()
        if confirm != 'y':
            print("已取消操作")
            return
        
        # 创建备份
        if not args.no_backup:
            print("\n📦 创建备份...")
            backup_dir = create_backup(base_dir)
            print(f"  提示：如需恢复，请使用备份目录: {os.path.basename(backup_dir)}")
    
    # 处理项目目录
    print("\n🔄 开始处理...\n")
    
    # 需要处理的子目录
    subdirs = ['admin', 'backend']
    
    total_results = {
        'processed': 0,
        'changed': 0,
        'errors': 0,
        'files': []
    }
    
    for subdir in subdirs:
        dir_path = os.path.join(base_dir, subdir)
        if not os.path.isdir(dir_path):
            print(f"⚠️ 跳过不存在的目录: {subdir}/")
            continue
        
        print(f"📂 处理 {subdir}/ ...")
        results = process_directory(
            dir_path, replacements, args.reserved, args.dry_run
        )
        
        total_results['processed'] += results['processed']
        total_results['changed'] += results['changed']
        total_results['errors'] += results['errors']
        total_results['files'].extend(results['files'])
        
        print(f"  ✅ 完成: 扫描 {results['processed']} 个文件, 修改 {results['changed']} 个文件\n")
    
    # 打印结果
    print_results(total_results)
    
    if args.dry_run:
        print("\n✅ 试运行完成，未修改任何文件。")
        print("   如需实际执行，请移除 --dry-run 参数重新运行。")
    else:
        print("\n✅ 替换完成！")
        print("   提示：建议进行以下验证：")
        print("   1. 检查前端项目是否正常编译")
        print("   2. 检查后端PHP是否正常启动")
        print("   3. 检查数据库配置是否正确")
        print("   4. 如有问题，请使用备份目录恢复")


if __name__ == '__main__':
    main()
