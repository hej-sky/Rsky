CREATE TABLE IF NOT EXISTS `code_generator` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name_zh` varchar(100) NOT NULL COMMENT '插件中文名',
  `name_en` varchar(100) NOT NULL COMMENT '插件英文名(目录名)',
  `description` varchar(500) DEFAULT '' COMMENT '描述',
  `icon` varchar(50) DEFAULT '' COMMENT '图标',
  `table_name` varchar(100) NOT NULL COMMENT '数据表名',
  `table_comment` varchar(200) DEFAULT '' COMMENT '表注释',
  `search_fields` varchar(500) DEFAULT '' COMMENT '可搜索字段(逗号分隔)',
  `status` tinyint(1) DEFAULT 0 COMMENT '状态: 0=未生成, 1=已生成, 2=已卸载',
  `sort` int(5) DEFAULT 0 COMMENT '排序',
  `backup_path` varchar(500) DEFAULT '' COMMENT '备份目录路径',
  `generate_time` datetime DEFAULT NULL COMMENT '代码生成时间',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_en` (`name_en`),
  UNIQUE KEY `table_name` (`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='代码生成配置表';

CREATE TABLE IF NOT EXISTS `code_generator_field` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `generator_id` int(10) UNSIGNED NOT NULL COMMENT '所属生成器ID',
  `field_name` varchar(100) NOT NULL COMMENT '字段名',
  `field_type` varchar(50) NOT NULL DEFAULT 'varchar' COMMENT '数据库字段类型',
  `field_length` varchar(50) DEFAULT '255' COMMENT '字段长度/值',
  `field_default` varchar(200) DEFAULT '' COMMENT '默认值',
  `is_null` tinyint(1) DEFAULT 1 COMMENT '是否允许为空',
  `field_comment` varchar(200) DEFAULT '' COMMENT '字段注释',
  `is_primary` tinyint(1) DEFAULT 0 COMMENT '是否主键',
  `is_auto_increment` tinyint(1) DEFAULT 0 COMMENT '是否自增',
  `is_searchable` tinyint(1) DEFAULT 0 COMMENT '是否可搜索',
  `form_type` varchar(50) DEFAULT 'text' COMMENT '表单类型: text,textarea,number,date,datetime,select,radio,checkbox,image,file,other',
  `form_options` text COMMENT '表单选项(JSON格式,用于下拉/单选/多选)',
  `is_required` tinyint(1) DEFAULT 0 COMMENT '表单是否必填',
  `is_list_column` tinyint(1) DEFAULT 1 COMMENT '是否在列表显示',
  `list_width` varchar(20) DEFAULT '' COMMENT '列表列宽',
  `sort` int(5) DEFAULT 0 COMMENT '排序',
  PRIMARY KEY (`id`),
  KEY `generator_id` (`generator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='代码生成字段配置表';

CREATE TABLE IF NOT EXISTS `code_generator_injection` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `generator_id` int(10) UNSIGNED NOT NULL COMMENT '所属生成器ID',
  `file_path` varchar(500) NOT NULL COMMENT '文件路径(相对项目根目录)',
  `file_type` varchar(20) NOT NULL COMMENT '文件类型: created=新建, modified=修改',
  `injection_type` varchar(50) DEFAULT '' COMMENT '注入类型: controller,model,sql,vue,route,config',
  `marker` varchar(100) DEFAULT '' COMMENT '注入标记: CODEGEN-START:xxx',
  `backup_file` varchar(500) DEFAULT '' COMMENT '备份文件路径(仅modified类型)',
  `line_start` int(10) DEFAULT 0 COMMENT '注入起始行号',
  `line_end` int(10) DEFAULT 0 COMMENT '注入结束行号',
  `file_hash` varchar(64) DEFAULT '' COMMENT '文件内容哈希(用于检测手动修改)',
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `generator_id` (`generator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='代码生成注入记录表';
