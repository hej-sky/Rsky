window.RskyCMSAdmin = window.RskyCMSAdmin || {};

(function() {
  // 从 localStorage 恢复持久化的用户信息
  let savedUserInfo = null;
  try {
    const raw = localStorage.getItem('userInfo');
    if (raw) savedUserInfo = JSON.parse(raw);
  } catch (e) {
    localStorage.removeItem('userInfo');
  }

  const store = {
    _token: localStorage.getItem('token') || '',
    _userInfo: savedUserInfo,

    get isLoggedIn() {
      return !!this._token;
    },

    get token() {
      return this._token;
    },

    get userInfo() {
      return this._userInfo;
    },

    setToken(token) {
      this._token = token;
      localStorage.setItem('token', token);
    },

    setUserInfo(info) {
      this._userInfo = info;
      if (info) {
        try {
          localStorage.setItem('userInfo', JSON.stringify(info));
        } catch (e) {
          // 存储空间不足时忽略
        }
      } else {
        localStorage.removeItem('userInfo');
      }
    },

    logout() {
      this._token = '';
      this._userInfo = null;
      localStorage.removeItem('token');
      localStorage.removeItem('userInfo');
      sessionStorage.removeItem('admin_menu_tree');
    },

    async fetchUserInfo() {
      try {
        const res = await RskyCMSAdmin.request.get('/auth/info');
        this.setUserInfo(res.data);
        return res.data;
      } catch (error) {
        console.error('获取用户信息失败:', error);
        return this._userInfo;
      }
    },

    checkAuth() {
      if (!this._token) {
        window.location.href = '/admin-cdn/login.html';
        throw new Error('未登录');
      }
    }
  };

  RskyCMSAdmin.store = store;
})();
