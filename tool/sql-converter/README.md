# SQL 转换工具 - MySQL 5.7 → MySQL 5.5.62

## 功能说明

自动将 MySQL 5.7 导出的 SQL 文件转换为 MySQL 5.5.62 兼容格式。

### 处理的语法差异

| 不兼容语法 | 处理方式 |
|-----------|---------|
| `DEFAULT CURRENT_TIMESTAMP` | 移除（MySQL 5.5 不支持） |
| `ON UPDATE CURRENT_TIMESTAMP` | 移除 |
| `DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | 整段移除 |
| 多余空格 | 清理 |

## 使用方法

```bash
# 默认转换（输入 in.sql，输出 out_mysql55.sql）
php convert_for_mysql55.php

# 自定义输入输出文件
php convert_for_mysql55.php 输入文件.sql 输出文件.sql

# 示例
php convert_for_mysql55.php qingzaodushu.sql qingzaodushu_mysql55.sql
```

## 输出示例

```
转换完成!
  输入文件: qingzaodushu.sql
  输出文件: out_mysql55.sql
  原始大小: 12,345 字节
  输出大小: 11,890 字节
  移除内容: 3处 DEFAULT+ON UPDATE, 5处单独DEFAULT

MySQL 5.5兼容性说明:
  - datetime 字段不再有默认值,插入时需手动设置或使用触发器
  - 建议在应用层设置 create_time/update_time
```

## 注意事项

- 转换后的 datetime 字段不再有默认值，插入数据时需手动设置时间
- 建议在 PHP 应用层使用 `date('Y-m-d H:i:s')` 设置 `create_time` / `update_time`
- 输入文件默认名为 `in.sql`，放在同目录下

## 文件说明

| 文件 | 说明 |
|------|------|
| `convert_for_mysql55.php` | PHP 转换脚本 |
| `in.sql` | 输入文件（MySQL 5.7 导出，需自行放置） |
| `out_mysql55.sql` | 输出文件（MySQL 5.5 兼容格式） |
