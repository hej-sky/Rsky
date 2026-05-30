/**
 * RSky CMS 前台视图 - 主脚本文件
 * 
 * 功能说明：
 * - 提供全局JavaScript功能
 * - 处理常见交互事件
 * - 工具函数集合
 * 
 * @author     RSky CMS
 * @version    1.0.0
 */

(function() {
    'use strict';

    /**
     * RSky CMS 全局命名空间
     */
    window.RSkyCMS = window.RSkyCMS || {};

    /**
     * 工具类
     */
    var Utils = {
        /**
         * 判断是否为移动设备
         * @returns {boolean}
         */
        isMobile: function() {
            return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        },

        /**
         * 判断是否为平板设备
         * @returns {boolean}
         */
        isTablet: function() {
            return /iPad|Android/i.test(navigator.userAgent) && !/Mobile/i.test(navigator.userAgent);
        },

        /**
         * 获取URL参数
         * @param {string} name - 参数名
         * @returns {string|null}
         */
        getQueryString: function(name) {
            var reg = new RegExp('(^|&)' + name + '=([^&]*)(&|$)', 'i');
            var r = window.location.search.substr(1).match(reg);
            if (r != null) {
                return decodeURIComponent(r[2]);
            }
            return null;
        },

        /**
         * 格式化日期
         * @param {Date|string|number} date - 日期
         * @param {string} format - 格式
         * @returns {string}
         */
        formatDate: function(date, format) {
            if (!date) return '';
            date = new Date(date);
            
            var map = {
                'Y': date.getFullYear(),
                'm': ('0' + (date.getMonth() + 1)).slice(-2),
                'd': ('0' + date.getDate()).slice(-2),
                'H': ('0' + date.getHours()).slice(-2),
                'i': ('0' + date.getMinutes()).slice(-2),
                's': ('0' + date.getSeconds()).slice(-2)
            };
            
            return format.replace(/Y|m|d|H|i|s/g, function(key) {
                return map[key];
            });
        },

        /**
         * 防抖函数
         * @param {Function} func - 函数
         * @param {number} wait - 等待时间
         * @returns {Function}
         */
        debounce: function(func, wait) {
            var timeout;
            return function() {
                var context = this;
                var args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(function() {
                    func.apply(context, args);
                }, wait);
            };
        },

        /**
         * 节流函数
         * @param {Function} func - 函数
         * @param {number} wait - 等待时间
         * @returns {Function}
         */
        throttle: function(func, wait) {
            var timeout;
            return function() {
                var context = this;
                var args = arguments;
                if (!timeout) {
                    timeout = setTimeout(function() {
                        func.apply(context, args);
                        timeout = null;
                    }, wait);
                }
            };
        },

        /**
         * 深拷贝
         * @param {*} obj - 对象
         * @returns {*}
         */
        deepClone: function(obj) {
            if (obj === null || typeof obj !== 'object') return obj;
            
            var clone = Array.isArray(obj) ? [] : {};
            for (var key in obj) {
                if (obj.hasOwnProperty(key)) {
                    clone[key] = this.deepClone(obj[key]);
                }
            }
            return clone;
        },

        /**
         * 生成随机字符串
         * @param {number} length - 长度
         * @returns {string}
         */
        randomString: function(length) {
            var chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            var result = '';
            for (var i = 0; i < length; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return result;
        },

        /**
         * 本地存储封装
         */
        storage: {
            set: function(key, value, expire) {
                var data = {
                    value: value,
                    expire: expire ? Date.now() + expire : null
                };
                try {
                    localStorage.setItem(key, JSON.stringify(data));
                } catch (e) {
                    console.warn('LocalStorage set failed:', e);
                }
            },

            get: function(key) {
                try {
                    var item = localStorage.getItem(key);
                    if (!item) return null;
                    
                    var data = JSON.parse(item);
                    if (data.expire && Date.now() > data.expire) {
                        localStorage.removeItem(key);
                        return null;
                    }
                    return data.value;
                } catch (e) {
                    console.warn('LocalStorage get failed:', e);
                    return null;
                }
            },

            remove: function(key) {
                try {
                    localStorage.removeItem(key);
                } catch (e) {
                    console.warn('LocalStorage remove failed:', e);
                }
            },

            clear: function() {
                try {
                    localStorage.clear();
                } catch (e) {
                    console.warn('LocalStorage clear failed:', e);
                }
            }
        }
    };

    /**
     * 消息提示组件
     */
    var Toast = {
        container: null,

        init: function() {
            if (!this.container) {
                this.container = document.createElement('div');
                this.container.className = 'toast-container';
                this.container.style.cssText = [
                    'position: fixed',
                    'top: 20px',
                    'right: 20px',
                    'z-index: 10000',
                    'display: flex',
                    'flex-direction: column',
                    'gap: 10px'
                ].join(';');
                document.body.appendChild(this.container);
            }
        },

        show: function(message, type, duration) {
            this.init();
            
            type = type || 'info';
            duration = duration || 3000;
            
            var toast = document.createElement('div');
            toast.className = 'toast toast-' + type;
            toast.textContent = message;
            toast.style.cssText = [
                'padding: 15px 20px',
                'border-radius: 5px',
                'color: white',
                'font-size: 14px',
                'box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1)',
                'animation: slideDown 0.3s ease'
            ].join(';');
            
            var colors = {
                'success': '#2ecc71',
                'error': '#e74c3c',
                'warning': '#f39c12',
                'info': '#3498db'
            };
            toast.style.backgroundColor = colors[type] || colors.info;
            
            this.container.appendChild(toast);
            
            setTimeout(function() {
                toast.style.animation = 'fadeOut 0.3s ease';
                setTimeout(function() {
                    toast.parentNode.removeChild(toast);
                }, 300);
            }, duration);
        },

        success: function(message, duration) {
            this.show(message, 'success', duration);
        },

        error: function(message, duration) {
            this.show(message, 'error', duration);
        },

        warning: function(message, duration) {
            this.show(message, 'warning', duration);
        },

        info: function(message, duration) {
            this.show(message, 'info', duration);
        }
    };

    /**
     * 模态框组件
     */
    var Modal = {
        show: function(options) {
            var defaults = {
                title: '提示',
                content: '',
                width: '500px',
                confirmText: '确定',
                cancelText: '取消',
                showCancel: true,
                onConfirm: function() {},
                onCancel: function() {}
            };
            
            options = Object.assign(defaults, options);
            
            var overlay = document.createElement('div');
            overlay.className = 'modal-overlay';
            overlay.style.cssText = [
                'position: fixed',
                'top: 0',
                'left: 0',
                'right: 0',
                'bottom: 0',
                'background-color: rgba(0, 0, 0, 0.5)',
                'display: flex',
                'align-items: center',
                'justify-content: center',
                'z-index: 10000'
            ].join(';');
            
            var modal = document.createElement('div');
            modal.className = 'modal-content';
            modal.style.cssText = [
                'background-color: white',
                'border-radius: 8px',
                'width: ' + options.width,
                'max-width: ' + (parseInt(options.width) + 40) + 'px',
                'box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2)',
                'animation: fadeIn 0.3s ease'
            ].join(';');
            
            modal.innerHTML = [
                '<div style="padding: 20px; border-bottom: 1px solid #e0e0e0;">',
                '<h3 style="margin: 0; font-size: 18px; color: #333;">' + options.title + '</h3>',
                '</div>',
                '<div style="padding: 20px; color: #666; line-height: 1.6;">',
                options.content,
                '</div>',
                '<div style="padding: 15px 20px; border-top: 1px solid #e0e0e0; display: flex; justify-content: flex-end; gap: 10px;">',
                options.showCancel ? '<button class="modal-cancel-btn" style="padding: 8px 20px; border: 1px solid #ddd; background: white; border-radius: 5px; cursor: pointer;">' + options.cancelText + '</button>' : '',
                '<button class="modal-confirm-btn" style="padding: 8px 20px; border: none; background: #3498db; color: white; border-radius: 5px; cursor: pointer;">' + options.confirmText + '</button>',
                '</div>'
            ].join('');
            
            overlay.appendChild(modal);
            document.body.appendChild(overlay);
            
            var closeModal = function() {
                overlay.style.animation = 'fadeOut 0.3s ease';
                setTimeout(function() {
                    document.body.removeChild(overlay);
                }, 300);
            };
            
            modal.querySelector('.modal-confirm-btn').onclick = function() {
                options.onConfirm();
                closeModal();
            };
            
            if (options.showCancel) {
                modal.querySelector('.modal-cancel-btn').onclick = function() {
                    options.onCancel();
                    closeModal();
                };
            }
            
            overlay.onclick = function(e) {
                if (e.target === overlay) {
                    closeModal();
                }
            };
        },

        alert: function(message, callback) {
            this.show({
                title: '提示',
                content: message,
                showCancel: false,
                confirmText: '确定',
                onConfirm: callback || function() {}
            });
        },

        confirm: function(message, callback) {
            this.show({
                title: '确认',
                content: message,
                showCancel: true,
                confirmText: '确定',
                cancelText: '取消',
                onConfirm: function() {
                    callback && callback(true);
                },
                onCancel: function() {
                    callback && callback(false);
                }
            });
        }
    };

    /**
     * 表单验证
     */
    var Validator = {
        rules: {
            required: function(value) {
                return value.trim() !== '';
            },
            
            email: function(value) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
            },
            
            phone: function(value) {
                return /^1[3-9]\d{9}$/.test(value);
            },
            
            url: function(value) {
                return /^https?:\/\/.+/.test(value);
            },
            
            number: function(value) {
                return !isNaN(parseFloat(value)) && isFinite(value);
            },
            
            integer: function(value) {
                return /^\d+$/.test(value);
            },
            
            minLength: function(value, length) {
                return value.length >= length;
            },
            
            maxLength: function(value, length) {
                return value.length <= length;
            },
            
            min: function(value, min) {
                return parseFloat(value) >= min;
            },
            
            max: function(value, max) {
                return parseFloat(value) <= max;
            },
            
            pattern: function(value, pattern) {
                return new RegExp(pattern).test(value);
            },
            
            equal: function(value, target) {
                return value === target;
            }
        },

        validate: function(value, rules) {
            var errors = [];
            
            for (var rule in rules) {
                if (this.rules[rule]) {
                    var params = rules[rule];
                    if (!this.rules[rule](value, params)) {
                        errors.push(rule);
                    }
                }
            }
            
            return {
                valid: errors.length === 0,
                errors: errors
            };
        }
    };

    /**
     * 滚动监听
     */
    var ScrollObserver = {
        callbacks: [],
        
        init: function() {
            window.addEventListener('scroll', Utils.throttle(function() {
                var scrollTop = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop;
                this.callbacks.forEach(function(callback) {
                    callback(scrollTop);
                });
            }.bind(this), 100));
        },
        
        subscribe: function(callback) {
            if (typeof callback === 'function') {
                this.callbacks.push(callback);
            }
        }
    };

    /**
     * 图片懒加载
     */
    var LazyLoad = {
        init: function() {
            var images = document.querySelectorAll('img[data-src]');
            
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            var img = entry.target;
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                            observer.unobserve(img);
                        }
                    });
                });
                
                images.forEach(function(img) {
                    observer.observe(img);
                });
            } else {
                // 降级处理
                images.forEach(function(img) {
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                });
            }
        }
    };

    /**
     * 平滑滚动
     */
    var SmoothScroll = {
        init: function() {
            document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
                anchor.addEventListener('click', function(e) {
                    var targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    var target = document.querySelector(targetId);
                    if (target) {
                        e.preventDefault();
                        var headerOffset = 80;
                        var elementPosition = target.getBoundingClientRect().top;
                        var offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                        
                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        }
    };

    /**
     * AJAX 请求封装
     */
    var Request = {
        defaultOptions: {
            type: 'GET',
            dataType: 'json',
            timeout: 30000,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        },

        ajax: function(options) {
            var xhr = new XMLHttpRequest();
            var opts = Object.assign({}, this.defaultOptions, options);
            
            xhr.open(opts.type, opts.url, true);
            
            // 设置请求头
            for (var header in opts.headers) {
                xhr.setRequestHeader(header, opts.headers[header]);
            }
            
            xhr.timeout = opts.timeout;
            
            xhr.onload = function() {
                if (xhr.status >= 200 && xhr.status < 300) {
                    var response = xhr.responseText;
                    if (opts.dataType === 'json') {
                        try {
                            response = JSON.parse(response);
                        } catch (e) {
                            console.error('JSON parse error:', e);
                        }
                    }
                    opts.success && opts.success(response, xhr.status, xhr);
                } else {
                    opts.error && opts.error(xhr, xhr.status, xhr.statusText);
                }
            };
            
            xhr.onerror = function() {
                opts.error && opts.error(xhr, xhr.status, xhr.statusText);
            };
            
            xhr.ontimeout = function() {
                opts.error && opts.error(xhr, 408, 'Request Timeout');
            };
            
            // 处理请求数据
            var data = opts.data;
            if (opts.type === 'GET' && data) {
                var queryString = typeof data === 'string' ? data : Object.keys(data).map(function(key) {
                    return encodeURIComponent(key) + '=' + encodeURIComponent(data[key]);
                }).join('&');
                opts.url += (opts.url.indexOf('?') > -1 ? '&' : '?') + queryString;
                data = null;
            } else if (data && typeof data === 'object') {
                data = JSON.stringify(data);
                xhr.setRequestHeader('Content-Type', 'application/json');
            }
            
            xhr.send(data);
        },

        get: function(url, data, success, error) {
            if (typeof data === 'function') {
                error = success;
                success = data;
                data = null;
            }
            this.ajax({
                url: url,
                type: 'GET',
                data: data,
                success: success,
                error: error
            });
        },

        post: function(url, data, success, error) {
            if (typeof data === 'function') {
                error = success;
                success = data;
                data = null;
            }
            this.ajax({
                url: url,
                type: 'POST',
                data: data,
                success: success,
                error: error
            });
        }
    };

    /**
     * 初始化
     */
    RSkyCMS.Utils = Utils;
    RSkyCMS.Toast = Toast;
    RSkyCMS.Modal = Modal;
    RSkyCMS.Validator = Validator;
    RSkyCMS.Request = Request;
    RSkyCMS.ScrollObserver = ScrollObserver;
    RSkyCMS.LazyLoad = LazyLoad;
    RSkyCMS.SmoothScroll = SmoothScroll;

    /**
     * DOM准备完成后初始化
     */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            ScrollObserver.init();
            LazyLoad.init();
            SmoothScroll.init();
        });
    } else {
        ScrollObserver.init();
        LazyLoad.init();
        SmoothScroll.init();
    }

    // 添加淡出动画样式
    var style = document.createElement('style');
    style.textContent = [
        '@keyframes fadeOut {',
        'from { opacity: 1; }',
        'to { opacity: 0; }',
        '}'
    ].join('');
    document.head.appendChild(style);

}).call(this);
