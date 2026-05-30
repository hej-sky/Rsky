/**
 * RSky CMS 公共脚本文件
 */

var RSky = RSky || {};

RSky.Utils = {
    getUrlParam: function(name) {
        var reg = new RegExp("(^|&)" + name + "=([^&]*)(&|$)");
        var r = window.location.search.substr(1).match(reg);
        if (r != null) return decodeURIComponent(r[2]);
        return null;
    },
    
    showMessage: function(message, type, duration) {
        type = type || 'info';
        duration = duration || 3000;
        
        var iconClass = {
            success: 'fa-check-circle',
            warning: 'fa-exclamation-circle',
            error: 'fa-times-circle',
            info: 'fa-info-circle'
        };
        
        var bgColor = {
            success: '#f0fff4',
            warning: '#fffaf0',
            error: '#fff5f5',
            info: '#ebf8ff'
        };
        
        var textColor = {
            success: '#276749',
            warning: '#744210',
            error: '#742a2a',
            info: '#2c5282'
        };
        
        var messageEl = document.createElement('div');
        messageEl.className = 'rs-message rs-message-' + type;
        messageEl.style.cssText = [
            'position: fixed',
            'top: 20px',
            'right: 20px',
            'padding: 15px 20px',
            'border-radius: 6px',
            'background: ' + bgColor[type],
            'color: ' + textColor[type],
            'z-index: 9999',
            'box-shadow: 0 2px 10px rgba(0,0,0,0.1)',
            'display: flex',
            'align-items: center',
            'gap: 10px',
            'max-width: 400px'
        ].join(';');
        
        messageEl.innerHTML = '<i class="fa ' + iconClass[type] + '" style="font-size: 18px"></i><span>' + message + '</span>';
        document.body.appendChild(messageEl);
        
        setTimeout(function() {
            messageEl.style.opacity = '0';
            messageEl.style.transition = 'opacity 0.3s';
            setTimeout(function() {
                document.body.removeChild(messageEl);
            }, 300);
        }, duration);
    },
    
    showSuccess: function(message, duration) {
        this.showMessage(message, 'success', duration);
    },
    
    showError: function(message, duration) {
        this.showMessage(message, 'error', duration);
    },
    
    showWarning: function(message, duration) {
        this.showMessage(message, 'warning', duration);
    },
    
    showInfo: function(message, duration) {
        this.showMessage(message, 'info', duration);
    }
};

RSky.Ajax = {
    post: function(url, data, success, error) {
        var xhr = new XMLHttpRequest();
        var params = this.buildParams(data);
        
        xhr.open('POST', url, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    try {
                        var response = JSON.parse(xhr.responseText);
                        if (response.code === 0) {
                            success && success(response.data, response);
                        } else {
                            RSky.Utils.showError(response.msg || '操作失败');
                            error && error(response);
                        }
                    } catch (e) {
                        success && success(xhr.responseText);
                    }
                } else {
                    RSky.Utils.showError('网络错误');
                    error && error(xhr);
                }
            }
        };
        
        xhr.send(params);
    },
    
    get: function(url, data, success, error) {
        var xhr = new XMLHttpRequest();
        var params = this.buildParams(data);
        
        if (params) {
            url += (url.indexOf('?') === -1 ? '?' : '&') + params;
        }
        
        xhr.open('GET', url, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    try {
                        var response = JSON.parse(xhr.responseText);
                        success && success(response.data, response);
                    } catch (e) {
                        success && success(xhr.responseText);
                    }
                } else {
                    RSky.Utils.showError('网络错误');
                    error && error(xhr);
                }
            }
        };
        
        xhr.send();
    },
    
    buildParams: function(data) {
        if (!data || typeof data !== 'object') return '';
        var params = [];
        for (var key in data) {
            if (data.hasOwnProperty(key)) {
                params.push(encodeURIComponent(key) + '=' + encodeURIComponent(data[key]));
            }
        }
        return params.join('&');
    }
};

RSky.Form = {
    validate: function(formSelector) {
        var form = document.querySelector(formSelector);
        if (!form) return true;
        
        var inputs = form.querySelectorAll('[data-validate]');
        var isValid = true;
        
        inputs.forEach(function(input) {
            var rules = input.getAttribute('data-validate').split('|');
            var value = input.value.trim();
            var errorMsg = '';
            
            rules.forEach(function(rule) {
                var parts = rule.split(':');
                var ruleName = parts[0];
                var ruleValue = parts[1];
                
                switch (ruleName) {
                    case 'required':
                        if (!value) {
                            errorMsg = input.getAttribute('data-required-msg') || '请填写此字段';
                        }
                        break;
                    case 'email':
                        if (value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                            errorMsg = '请输入正确的邮箱格式';
                        }
                        break;
                    case 'min':
                        if (value && value.length < parseInt(ruleValue)) {
                            errorMsg = '最少需要' + ruleValue + '个字符';
                        }
                        break;
                    case 'equalTo':
                        var target = document.querySelector(ruleValue);
                        if (target && value !== target.value) {
                            errorMsg = '两次输入不一致';
                        }
                        break;
                }
            });
            
            this.showFieldError(input, errorMsg);
            if (errorMsg) isValid = false;
        }, this);
        
        return isValid;
    },
    
    showFieldError: function(field, message) {
        var parent = field.parentElement;
        var errorEl = parent.querySelector('.error-message');
        
        if (message) {
            parent.classList.add('has-error');
            if (!errorEl) {
                errorEl = document.createElement('span');
                errorEl.className = 'error-message';
                parent.appendChild(errorEl);
            }
            errorEl.textContent = message;
        } else {
            parent.classList.remove('has-error');
            if (errorEl) {
                parent.removeChild(errorEl);
            }
        }
    }
};

RSky.Pagination = {
    render: function(options) {
        var defaults = {
            container: '#pagination',
            currentPage: 1,
            totalPages: 10,
            visiblePages: 5,
            prevText: '上一页',
            nextText: '下一页',
            firstText: '首页',
            lastText: '末页',
            onPageClick: function(page) {
                window.location.href = window.location.pathname + '?page=' + page;
            }
        };
        
        var opts = Object.assign({}, defaults, options);
        var container = document.querySelector(opts.container);
        if (!container) return;
        
        var html = [];
        html.push('<ul class="pagination">');
        
        if (opts.currentPage > 1) {
            html.push('<li><a href="javascript:void(0)" data-page="1">' + opts.firstText + '</a></li>');
        }
        
        if (opts.currentPage > 1) {
            html.push('<li><a href="javascript:void(0)" data-page="' + (opts.currentPage - 1) + '">' + opts.prevText + '</a></li>');
        }
        
        var startPage = Math.max(1, opts.currentPage - Math.floor(opts.visiblePages / 2));
        var endPage = Math.min(opts.totalPages, startPage + opts.visiblePages - 1);
        
        for (var i = startPage; i <= endPage; i++) {
            if (i === opts.currentPage) {
                html.push('<li class="active"><a href="javascript:void(0)" data-page="' + i + '">' + i + '</a></li>');
            } else {
                html.push('<li><a href="javascript:void(0)" data-page="' + i + '">' + i + '</a></li>');
            }
        }
        
        if (opts.currentPage < opts.totalPages) {
            html.push('<li><a href="javascript:void(0)" data-page="' + (opts.currentPage + 1) + '">' + opts.nextText + '</a></li>');
        }
        
        if (opts.currentPage < opts.totalPages) {
            html.push('<li><a href="javascript:void(0)" data-page="' + opts.totalPages + '">' + opts.lastText + '</a></li>');
        }
        
        html.push('</ul>');
        container.innerHTML = html.join('');
        
        var links = container.querySelectorAll('a');
        links.forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                var page = parseInt(this.getAttribute('data-page'));
                opts.onPageClick(page);
            });
        });
    }
};

RSky.Table = {
    batchAction: function(tableSelector, actionUrl) {
        var table = document.querySelector(tableSelector);
        if (!table) return;
        
        var checkboxes = table.querySelectorAll('input[type="checkbox"].batch-check');
        var selectAll = table.querySelector('input[type="checkbox"].select-all');
        var batchBtn = document.querySelector('.batch-btn');
        
        selectAll && selectAll.addEventListener('change', function() {
            checkboxes.forEach(function(cb) {
                cb.checked = selectAll.checked;
            });
        });
        
        batchBtn && batchBtn.addEventListener('click', function() {
            var selected = [];
            checkboxes.forEach(function(cb) {
                if (cb.checked) {
                    selected.push(cb.value);
                }
            });
            
            if (selected.length === 0) {
                RSky.Utils.showWarning('请选择要操作的项');
                return;
            }
            
            if (confirm('确定要执行此操作吗？')) {
                RSky.Ajax.post(actionUrl, { ids: selected.join(',') }, function() {
                    RSky.Utils.showSuccess('操作成功');
                    setTimeout(function() {
                        window.location.reload();
                    }, 1500);
                });
            }
        });
    }
};

document.addEventListener('DOMContentLoaded', function() {
    var forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!RSky.Form.validate('#' + form.id)) {
                e.preventDefault();
            }
        });
    });
    
    var deleteBtns = document.querySelectorAll('.btn-delete');
    deleteBtns.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            if (!confirm('确定要删除吗？')) {
                e.preventDefault();
            }
        });
    });
});

window.RSky = RSky;
window.$utils = RSky.Utils;
window.$ajax = RSky.Ajax;
window.$form = RSky.Form;