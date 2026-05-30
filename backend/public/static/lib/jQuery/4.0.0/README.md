## jQuery源代码已迁移到ES模块
	主分支上的jQuery源代码从AMD迁移到ES模块的那天，是一个特殊的日子。jQuery源代码一直随jQuery版本发布在npm和GitHub上，但如果不使用jQuery首选的构建工具RequireJS，就无法直接作为模块导入。此后，我们改用Rollup打包jQuery，并且确实对ES模块单独运行了所有测试。这使得jQuery通过使用<script type=module>与现代构建工具、开发工作流程和浏览器兼容。
## 已弃用的API已移除
	这些函数在多个版本中已被弃用。鉴于我们已发布了一个主要版本，现在是时候移除它们了。这些函数要么原本就是内部函数，要么在所有支持的浏览器中已有原生等效项。被移除的函数包括：
	jQuery.isArray、jQuery.parseJSON、jQuery.trim、jQuery.type、jQuery.now、jQuery.isNumeric、jQuery.isFunction、jQuery.isWindow、jQuery.camelCase、jQuery.nodeName、jQuery.cssNumber、jQuery.cssProps 以及 jQuery.fx.interval。
	请使用原生的等效函数，如Array.isArray()、JSON.parse()、String.prototype.trim()和Date.now()。
	移除过时API以及支持旧版IE的代码后，压缩后文件大小减少了3k字节以上。
## 从jQuery原型中移除仅限内部使用的方法
	jQuery原型中一直有一些Array方法，它们的行为与其他jQuery方法不同，并且始终仅供内部使用。这些方法是push、sort和splice。现在，它们已从jQuery原型中移除。如果你之前在使用这些方法，那么$ elems.push(elem)可以替换为[].push.call($ elems, elem)。