#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
RskyCMS 文档与 Skill 一致性校验脚本

用途：代码/文档更新后，校验 docs、code-wiki、skills、README 等文档与当前仓库
      是否保持一致。无需第三方依赖（Python 3.8+ 标准库即可）。

校验项：
  1. Markdown 相对链接的目标存在
  2. 文档反引号里引用的项目路径存在
  3. 模块数量与 backend/modules/ 实际模块一致
  4. skill 配置 JSON / routeMappings / package.json 可解析，配置中列出的路径存在
  5. package.json 中被引用的 npm 脚本存在
  6. skills frontmatter 含 name / description
  7. docs/数据库表结构.md 的表名与 SQL 脚本一致，且表数量描述正确
  8. 已废弃的旧版本号 / 旧模块数 / 旧路径不再出现（白名单说明除外）

用法：
  python tool/tests/check-docs.py [--root ..]
退出码：0 全部通过；1 存在失败项。
"""
from __future__ import annotations

import argparse
import json
import os
import re
import sys
from pathlib import Path

# 跳过扫描的目录（构建产物 / 第三方依赖 / 本地工具目录）
SKIP_DIRS = {
    ".git", ".idea", ".trae", ".workbuddy", ".codeartsdoer", "node_modules",
    "vendor", "dist", "runtime", "logs", ".loomy-browser-downloads",
    "readme", "rename_cms",
}

# 明确按仓库根目录为基准的路径前缀
PATH_PREFIXES = (
    "backend/", "admin/", "frontend/", "miniprogram/", "tool/", "skills/",
    "docs/", "code-wiki/", "start-all.bat", "start-all.vbs", "dev-manager.exe",
    "batch_copy.bat", "README.md", "CHANGELOG.md", "DEPLOY.md", ".gitignore",
)

# 文档中允许保留的“历史/错误示例”白名单（命中则不判失败）
ALLOW_MISSING = {
    "backend/sql/migration_permission_refinement_20260612.sql",
    "backend/sql/migration_operation_log_20260612.sql",
    "backend/app/service/OperationPermissionService.php",
    "admin/src/views/UserGroupList.vue",
    "admin/src/views/CategoryList.vue",
    "admin/src/views/OperationLogList.vue",
    # 文档中明确说明不存在 / 为历史旧路径或模板的引用（白名单）
    "tool/batch_copy.bat",
    "backend/Dockerfile",
    "admin/Dockerfile",
    "frontend/Dockerfile",
    "dev-manager.exe.swap",
    "backend/.env.development",
    "backend/.env.production",
    # 方案文档中规划新建、尚未落地的文件
    "admin/src/utils/publicUrl.ts",
    "frontend/src/utils/publicUrl.ts",
    "backend/tests/Unit/FrontendDomainTest.php",
    "frontend/public/static/images",
}

DOCS_MD = [
    "README.md", "CHANGELOG.md", "DEPLOY.md", "docs", "code-wiki", "skills",
    "tool/README.md", "tool/dev-launcher/README.md", "tool/dev-launcher/usage.md",
    "tool/tests/README.md",
]


class Checker:
    def __init__(self, root: Path):
        self.root = root
        self.failures: list[str] = []
        self.passed = 0
        self.md_files: list[Path] = []

    # ---------- 工具 ----------
    def fail(self, msg: str) -> None:
        self.failures.append(msg)

    def ok(self, n: int = 1) -> None:
        self.passed += n

    def collect(self) -> None:
        for item in DOCS_MD:
            p = self.root / item
            if p.is_dir():
                for dirpath, dirnames, filenames in os.walk(p):
                    dirnames[:] = [d for d in dirnames if d not in SKIP_DIRS]
                    for f in filenames:
                        if f.endswith((".md", ".mmd")):
                            self.md_files.append(Path(dirpath) / f)
            elif p.exists():
                self.md_files.append(p)

    # ---------- 1. 相对链接 ----------
    def check_links(self) -> None:
        bad = 0
        for f in self.md_files:
            text = f.read_text(encoding="utf-8", errors="ignore")
            for m in re.finditer(r"\[([^\]]*)\]\(([^)]+)\)", text):
                target = m.group(2).strip()
                if not target or target.startswith(("http://", "https://", "#", "mailto:", "file://")):
                    continue
                target = target.split("#")[0].split("?")[0].strip()
                if not target or " " in target or "<" in target:
                    continue
                target = target.replace("%20", " ")
                base = f.parent
                resolved = (base / target).resolve()
                if not resolved.exists():
                    rel = f.relative_to(self.root).as_posix()
                    self.fail(f"链接失效: {rel} -> {target}")
                    bad += 1
        self.ok()
        print(f"  [{'FAIL' if bad else 'PASS'}] Markdown 相对链接（{len(self.md_files)} 个文件，失效 {bad}）")

    # ---------- 2. 反引号中的项目路径 ----------
    def check_code_paths(self) -> None:
        bad = 0
        checked = 0
        skip_tokens = {"http", "https"}
        for f in self.md_files:
            if f.suffix == ".mmd":
                continue
            text = f.read_text(encoding="utf-8", errors="ignore")
            # 去掉 fenced code（里面多为示例代码/命令）只保留行内 code
            text_no_fence = re.sub(r"```.*?```", "", text, flags=re.S)
            for m in re.finditer(r"`([^`\n]+)`", text_no_fence):
                tok = m.group(1).strip().rstrip("。，、；：）)")
                if not tok or tok in skip_tokens:
                    continue
                if not tok.startswith(PATH_PREFIXES):
                    continue
                if any(ch in tok for ch in "{}$<>*|… \"'（）()"):
                    continue
                if "新工具名" in tok:
                    continue
                if tok.startswith(("backend/public/", "tool/rename_cms/", "backend/vendor/", "admin/node_modules/")):
                    continue
                # 允许 "path:line" 或带锚点写法
                tok_clean = tok.split("#")[0].split("?")[0]
                # 支持 "path:123" / "path:56-58" 行号写法：校验前去掉行号后缀
                tok_clean = re.sub(r":\d+(?:-\d+)?$", "", tok_clean)
                if tok_clean in ALLOW_MISSING:
                    continue
                # 路由路径（/module/...）不在本检查范围内
                checked += 1
                if not (self.root / tok_clean).exists():
                    rel = f.relative_to(self.root).as_posix()
                    self.fail(f"路径不存在: {rel} 引用了 `{tok}`")
                    bad += 1
        self.ok()
        print(f"  [{'FAIL' if bad else 'PASS'}] 文档引用的项目路径（{checked} 处，缺失 {bad}）")

    # ---------- 3. 模块数量 ----------
    def check_module_counts(self) -> None:
        mods_dir = self.root / "backend" / "modules"
        codes = sorted([d.name for d in mods_dir.iterdir() if (d / "module.json").is_file()]) if mods_dir.is_dir() else []
        n = len(codes)
        bad = 0

        cfg_path = self.root / "skills" / "rskycms-config.json"
        cfg = json.loads(cfg_path.read_text(encoding="utf-8"))
        cfg_codes = sorted([m["code"] for m in cfg.get("modules", [])])
        if cfg_codes != codes:
            self.fail(f"rskycms-config.json 模块清单与 backend/modules 不一致: {cfg_codes} != {codes}")
            bad += 1

        checks = [
            ("skills/rskycms-skill.md", "内置模块（%d 个）" % n),
            ("skills/rskycms.skil", "内置模块（%d 个）" % n),
            ("code-wiki/README.md", "%d 个独立模块" % n),
            ("skills/architecture-mindmap.mmd", "%d个内置模块" % n),
            ("skills/architecture-mindmap.md", "%d个内置模块" % n),
        ]
        for rel, needle in checks:
            p = self.root / rel
            if not p.is_file():
                continue
            if needle not in p.read_text(encoding="utf-8"):
                self.fail(f"{rel} 未包含模块数量描述「{needle}」")
                bad += 1

        for rel in ("skills/rskycms-skill.md", "skills/rskycms.skil"):
            text = (self.root / rel).read_text(encoding="utf-8")
            missing = [c for c in codes if f"`{c}`" not in text]
            if missing:
                self.fail(f"{rel} 模块清单缺少: {missing}")
                bad += 1
        self.ok()
        print(f"  [{'FAIL' if bad else 'PASS'}] 模块数量与清单（实际 {n} 个，问题 {bad}）")
        return codes

    # ---------- 4. JSON 解析与配置路径 ----------
    def check_json_and_config(self) -> None:
        bad = 0
        json_files = [
            "skills/rskycms-config.json", "admin/src/config/routeMappings.json",
            "backend/config/route-permissions.json", "tool/dev-launcher/project-config.json",
            "tool/dev-launcher/sites-config.json", "admin/package.json", "frontend/package.json",
            "miniprogram/package.json",
        ]
        parsed_map = {}
        for rel in json_files:
            p = self.root / rel
            if not p.is_file():
                self.fail(f"JSON 文件缺失: {rel}")
                bad += 1
                continue
            try:
                parsed_map[rel] = json.loads(p.read_text(encoding="utf-8"))
                self.ok()
            except Exception as e:  # noqa: BLE001
                self.fail(f"JSON 解析失败: {rel} -> {e}")
                bad += 1

        # 配置内列出的路径必须存在
        cfg = parsed_map.get("skills/rskycms-config.json", {})
        path_like = re.compile(r"^(backend|admin|frontend|miniprogram|tool|skills|docs|code-wiki)/")

        def walk(obj, where):
            nonlocal bad
            if isinstance(obj, dict):
                for k, v in obj.items():
                    walk(v, f"{where}.{k}")
            elif isinstance(obj, list):
                for i, v in enumerate(obj):
                    walk(v, f"{where}[{i}]")
            elif isinstance(obj, str) and path_like.match(obj):
                if any(ch in obj for ch in "*{}<>| "):
                    return
                if obj in ALLOW_MISSING:
                    return
                if not (self.root / obj).exists():
                    self.fail(f"rskycms-config.json{where} 路径不存在: {obj}")
                    bad += 1

        walk(cfg, "")
        self.ok()
        print(f"  [{'FAIL' if bad else 'PASS'}] JSON 解析与 skill 配置路径（问题 {bad}）")

    # ---------- 5. npm 脚本命令 ----------
    def check_npm_scripts(self) -> None:
        bad = 0
        scripts = {
            "admin": json.loads((self.root / "admin/package.json").read_text(encoding="utf-8")).get("scripts", {}),
            "frontend": json.loads((self.root / "frontend/package.json").read_text(encoding="utf-8")).get("scripts", {}),
        }
        expect = {
            "admin": ["dev", "build", "build:prod", "typecheck", "preview"],
            "frontend": ["dev", "build", "build:prod", "typecheck", "test:run"],
        }
        for proj, names in expect.items():
            for n in names:
                if n not in scripts[proj]:
                    self.fail(f"{proj}/package.json 缺少脚本 {n}")
                    bad += 1
        # skills 文档中明确写的 npm run xxx 需存在（按紧邻上下文粗判项目）
        for rel, proj in (("skills/rskycms.skil", None), ("skills/rskycms-skill.md", None)):
            text = (self.root / rel).read_text(encoding="utf-8")
            for m in re.finditer(r"npm run ([a-zA-Z0-9:_\-]+)", text):
                name = m.group(1)
                if name not in scripts["admin"] and name not in scripts["frontend"]:
                    self.fail(f"{rel} 引用了不存在的 npm 脚本: {name}")
                    bad += 1
        self.ok()
        print(f"  [{'FAIL' if bad else 'PASS'}] npm 脚本命令存在性（问题 {bad}）")

    # ---------- 6. Skill frontmatter ----------
    def check_frontmatter(self) -> None:
        bad = 0
        for rel in ("skills/rskycms-skill.md", "skills/rskycms.skil", "skills/vue3-ts-dev-rules/SKILL.md"):
            p = self.root / rel
            text = p.read_text(encoding="utf-8")
            if not text.startswith("---"):
                self.fail(f"{rel} 缺少 YAML frontmatter")
                bad += 1
                continue
            block = text.split("---", 2)[1]
            for key in ("name:", "description:"):
                if key not in block:
                    self.fail(f"{rel} frontmatter 缺少 {key}")
                    bad += 1
        self.ok()
        print(f"  [{'FAIL' if bad else 'PASS'}] Skill frontmatter（问题 {bad}）")

    # ---------- 7. 数据库表与菜单一致性 ----------
    def check_database_docs(self) -> None:
        bad = 0
        sql = (self.root / "backend/sql/cms_rsky_cn.sql").read_text(encoding="utf-8")
        create_re = r"CREATE TABLE (?:IF NOT EXISTS )?`([^`]+)`"
        tables = set(re.findall(create_re, sql))
        order_sql = (self.root / "backend/modules/order/backend/sql/install.sql").read_text(encoding="utf-8")
        tables |= set(re.findall(create_re, order_sql))
        doc = (self.root / "docs/数据库表结构.md").read_text(encoding="utf-8")

        # 文档中表名行：| `table_name` | 说明 |
        doc_tables = set(re.findall(r"^\|\s*`?([a-z0-9_]+)`?\s*\|", doc, flags=re.M))
        doc_tables = {t for t in doc_tables if not t.isdigit()}
        missing = sorted(t for t in doc_tables if t not in tables)
        if missing:
            self.fail(f"docs/数据库表结构.md 引用了不存在的表: {missing}")
            bad += 1
        core_count = len(re.findall(r"CREATE TABLE `", sql))
        if f"（{core_count} 张表）" not in doc and f"{core_count} 张表" not in doc:
            self.fail(f"docs/数据库表结构.md 未声明 cms_rsky_cn.sql 的表数量（应为 {core_count}）")
            bad += 1
        # 表覆盖完整性
        doc_all = [t for t in re.findall(r"^\|\s*`?([a-z0-9_]+)`?\s*\|", doc, flags=re.M) if not t.isdigit()]
        not_documented = sorted(t for t in tables if t not in doc_all and not t.startswith("governance_"))
        if not_documented:
            self.fail(f"docs/数据库表结构.md 缺少表: {not_documented}")
            bad += 1

        # 菜单 ID 60-71 与关键菜单存在
        for mid in (60, 61, 62, 63, 64, 65, 66, 67):
            if f"INSERT INTO `menu` VALUES ({mid}," not in sql:
                self.fail(f"cms_rsky_cn.sql 缺少 menu id={mid}")
                bad += 1
        perms_text = (self.root / "backend/config/route-permissions.json").read_text(encoding="utf-8")
        if "user-group" not in perms_text:
            self.fail("route-permissions.json 的 menu_api_map 缺少 user-group")
            bad += 1
        if "governance" not in perms_text:
            self.fail("route-permissions.json 的 menu_api_map 缺少 governance")
            bad += 1
        self.ok()
        print(f"  [{'FAIL' if bad else 'PASS'}] 数据库文档 / 菜单 / 权限映射一致性（问题 {bad}）")

    # ---------- 8. 已废弃事实 ----------
    def check_stale_facts(self) -> None:
        bad = 0
        stale = [
            ("v1.2.16", "开发管理器版本应为 v1.2.17"),
            ("v3.6.0", "code-wiki 版本描述已过期"),
            ("9 个内置模块", "模块数量应为 11"),
            ("9个内置模块", "模块数量应为 11"),
            ("modules 9个插件", "模块数量应为 11"),
            ("modules/     9 个插件", "模块数量应为 11"),
            ("UPLOAD_ALLOW_TYPES = jpg,jpeg,png,gif,bmp,webp,svg", "上传白名单不应包含 svg"),
        ]
        for f in self.md_files:
            if f.suffix != ".md":
                continue
            rel = f.relative_to(self.root).as_posix()
            if rel == "CHANGELOG.md":
                continue  # 更新日志本身就是历史记录，保留旧版本号
            text = f.read_text(encoding="utf-8", errors="ignore")
            for needle, why in stale:
                if needle in text:
                    # 允许在“历史/加固记录”语境中出现
                    self.fail(f"{rel} 仍包含过期事实「{needle}」（{why}）")
                    bad += 1
        self.ok()
        print(f"  [{'FAIL' if bad else 'PASS'}] 过期事实检查（问题 {bad}）")

    # ---------- 9. 生成来源标记清理 ----------
    def check_no_ai_footer(self) -> None:
        """文档中不允许残留生成来源声明与机器可读元数据尾注。"""
        bad = 0
        # 拼装关键词，避免校验脚本自身命中检测词
        needles = (
            "内容由" + "AI" + "生成",
            "AI" + "GC" + ":",
            "Content" + "Producer",
            "Produce" + "ID",
            "Propagate" + "ID",
            "Reserved" + "Code",
        )
        for f in self.md_files:
            if f.suffix not in (".md", ".mmd"):
                continue
            text = f.read_text(encoding="utf-8", errors="ignore")
            for n in needles:
                if n in text:
                    rel = f.relative_to(self.root).as_posix()
                    self.fail(f"{rel} 残留生成来源声明（第 {len(self.failures) + 1} 处）")
                    bad += 1
        self.ok()
        print(f"  [{'FAIL' if bad else 'PASS'}] 生成来源标记清理（问题 {bad}）")

    # ---------- 10. 代码内不写死域名/端口（URL 统一方案） ----------
    def check_no_hardcoded_host(self) -> None:
        """源码中不允许写死域名/端口：生成链接应来自环境变量（APP_URL / VITE_PUBLIC_ORIGIN）。"""
        bad = 0
        targets = [
            "admin/src", "frontend/src", "miniprogram/src",
            "backend/app", "backend/modules", "backend/config",
        ]
        exts = (".php", ".vue", ".ts", ".js")
        # 有正当理由的例外（运行时同源判断，不用于生成链接）
        allow_files = {
            "miniprogram/src/pages/webview/webview.vue",
        }
        patterns = [
            (re.compile(r"window\.location\.origin"), "window.location.origin"),
            (re.compile(r"https?://localhost(?::\d+)?"), "http(s)://localhost"),
            (re.compile(r"https?://127\.0\.0\.1(?::\d+)?"), "http(s)://127.0.0.1"),
            (re.compile(r":(?:5173|5174|8000)"), "写死的开发端口"),
        ]
        checked = 0
        for t in targets:
            base = self.root / t
            if not base.is_dir():
                continue
            for f in base.rglob("*"):
                if not f.is_file() or f.suffix not in exts:
                    continue
                if any(part in ("node_modules", "dist", "vendor") for part in f.parts):
                    continue
                rel = f.relative_to(self.root).as_posix()
                if rel in allow_files:
                    continue
                try:
                    lines = f.read_text(encoding="utf-8", errors="ignore").splitlines()
                except OSError:
                    continue
                for idx, line in enumerate(lines, 1):
                    stripped = line.strip()
                    # 跳过整行注释（PHP / JS / TS / Vue 注释）
                    if stripped.startswith(("*", "//", "/*", "<!--", "#")):
                        continue
                    for pat, label in patterns:
                        if pat.search(line):
                            checked += 1
                            self.fail(f"{rel}:{idx} 代码内写死 {label}（应改为读取环境变量）")
                            bad += 1
        self.ok()
        print(f"  [{'FAIL' if bad else 'PASS'}] 代码内不写死域名/端口（命中 {checked} 处）")

    # ---------- 11. Node 版本要求一致（.nvmrc 与 engines） ----------
    def check_node_engine(self) -> None:
        """仓库根 .nvmrc 与三个子项目 package.json 的 engines.node 必须声明且互相满足。"""
        bad = 0
        nvmrc = self.root / ".nvmrc"
        if not nvmrc.is_file():
            self.fail("缺少 .nvmrc（声明项目使用的 Node 版本）")
            bad += 1
            self.ok()
            print(f"  [{'FAIL' if bad else 'PASS'}] Node 版本要求（问题 {bad}）")
            return
        version = nvmrc.read_text(encoding="utf-8").strip().lstrip("v")
        try:
            vtuple = tuple(int(x) for x in version.split(".")[:3])
        except ValueError:
            self.fail(f".nvmrc 版本号无法解析: {version!r}")
            bad += 1
            self.ok()
            print(f"  [{'FAIL' if bad else 'PASS'}] Node 版本要求（问题 {bad}）")
            return

        def satisfies(ver, rng):
            """极简 semver 范围判断：支持 ^x.y.z 与 >=x.y.z，按 || 分隔。"""
            for clause in rng.split("||"):
                clause = clause.strip()
                if not clause:
                    continue
                if clause.startswith("^"):
                    base = tuple(int(x) for x in clause[1:].split(".")[:3])
                    if ver[0] == base[0] and ver >= base:
                        return True
                elif clause.startswith(">="):
                    base = tuple(int(x) for x in clause[2:].split(".")[:3])
                    if ver >= base:
                        return True
                else:
                    if ver == tuple(int(x) for x in clause.split(".")[:3]):
                        return True
            return False

        seen = set()
        for rel in ("admin/package.json", "frontend/package.json", "miniprogram/package.json"):
            f = self.root / rel
            if not f.is_file():
                continue
            data = json.loads(f.read_text(encoding="utf-8"))
            rng = (data.get("engines") or {}).get("node")
            if not rng:
                self.fail(f"{rel} 缺少 engines.node（Node 版本要求）")
                bad += 1
                continue
            seen.add(rng)
            if not satisfies(vtuple, rng):
                self.fail(f"{rel} 的 engines.node={rng!r} 不包含 .nvmrc 的 {version}")
                bad += 1
        if len(seen) > 1:
            self.fail(f"三个子项目的 engines.node 不一致: {sorted(seen)}")
            bad += 1
        self.ok()
        print(f"  [{'FAIL' if bad else 'PASS'}] Node 版本要求（.nvmrc={version}，问题 {bad}）")

    # ---------- 运行 ----------
    def run(self) -> int:
        print(f"检查根目录: {self.root}")
        self.collect()
        self.check_links()
        self.check_code_paths()
        self.check_module_counts()
        self.check_json_and_config()
        self.check_npm_scripts()
        self.check_frontmatter()
        self.check_database_docs()
        self.check_stale_facts()
        self.check_no_ai_footer()
        self.check_no_hardcoded_host()
        self.check_node_engine()
        print("-" * 50)
        if self.failures:
            print(f"结果：{len(self.failures)} 项失败")
            for i, msg in enumerate(self.failures, 1):
                print(f"  {i}. {msg}")
            return 1
        print("结果：全部通过 ✅")
        return 0


def main() -> int:
    parser = argparse.ArgumentParser(description="RskyCMS 文档与 Skill 一致性校验")
    parser.add_argument("--root", default=None, help="仓库根目录（默认自动推断）")
    args = parser.parse_args()
    root = Path(args.root).resolve() if args.root else Path(__file__).resolve().parents[2]
    return Checker(root).run()


if __name__ == "__main__":
    sys.exit(main())