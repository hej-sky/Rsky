RskyCMS.store = (function () {
  var state = Vue.reactive({
    token: localStorage.getItem('user_token'),
    userInfo: null,
    wechatUserInfo: null,
    isLoggedIn: !!localStorage.getItem('user_token')
  });

  var savedInfo = localStorage.getItem('user_info');
  if (savedInfo) { try { state.userInfo = JSON.parse(savedInfo); } catch (e) {} }
  var savedWechat = localStorage.getItem('wechat_user_info');
  if (savedWechat) { try { state.wechatUserInfo = JSON.parse(savedWechat); } catch (e) {} }

  return {
    state: state,
    setToken: function (token) { localStorage.setItem('user_token', token); state.token = token; state.isLoggedIn = true; },
    setUser: function (userInfo, wechatUserInfo) {
      localStorage.setItem('user_info', JSON.stringify(userInfo));
      state.userInfo = userInfo;
      if (wechatUserInfo) { localStorage.setItem('wechat_user_info', JSON.stringify(wechatUserInfo)); state.wechatUserInfo = wechatUserInfo; }
      state.isLoggedIn = true;
    },
    login: function (username, password) {
      return RskyCMS.api.post('/user/login', { username: username, password: password }).then(function (res) {
        localStorage.setItem('user_token', res.data.token);
        localStorage.setItem('user_info', JSON.stringify(res.data.user));
        state.token = res.data.token; state.userInfo = res.data.user; state.isLoggedIn = true;
      });
    },
    register: function (data) {
      return RskyCMS.api.post('/user/register', data).then(function (res) {
        localStorage.setItem('user_token', res.data.token);
        localStorage.setItem('user_info', JSON.stringify(res.data.user));
        state.token = res.data.token; state.userInfo = res.data.user; state.isLoggedIn = true;
      });
    },
    logout: function () {
      localStorage.removeItem('user_token'); localStorage.removeItem('user_info'); localStorage.removeItem('wechat_user_info');
      state.token = null; state.userInfo = null; state.wechatUserInfo = null; state.isLoggedIn = false;
    },
    fetchUserInfo: function () {
      if (!state.token) return Promise.resolve();
      return RskyCMS.api.get('/user/info').then(function (res) {
        state.userInfo = res.data; localStorage.setItem('user_info', JSON.stringify(res.data));
      }).catch(function () { RskyCMS.store.logout(); });
    },
    updateUserInfo: function (data) {
      return RskyCMS.api.post('/user/update', data).then(function (res) {
        state.userInfo = res.data; localStorage.setItem('user_info', JSON.stringify(res.data));
      });
    }
  };
})();
