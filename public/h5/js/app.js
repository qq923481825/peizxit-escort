// 智慧陪诊 H5 公共脚本
const App = {
  // 部署后后端与 H5 同域，接口前缀留空；如需独立域名可改为 https://api.example.com
  baseURL: '',
  token: localStorage.getItem('pz_token') || '',

  request(method, url, data = {}) {
    const headers = { 'Content-Type': 'application/json' };
    if (this.token) headers['Authorization'] = 'Bearer ' + this.token;
    return fetch(this.baseURL + url, {
      method,
      headers,
      body: ['GET', 'DELETE'].includes(method) ? undefined : JSON.stringify(data),
    }).then(r => r.json()).then(res => {
      if (res.code === 40100) {
        localStorage.removeItem('pz_token');
        location.href = '/h5/login.html';
        throw new Error(res.message);
      }
      if (res.code !== 0) {
        App.toast(res.message || '请求失败');
        throw new Error(res.message);
      }
      return res.data;
    });
  },

  get(url, data) {
    if (data) {
      const q = Object.entries(data).map(([k, v]) => k + '=' + encodeURIComponent(v)).join('&');
      url += (url.includes('?') ? '&' : '?') + q;
    }
    return this.request('GET', url);
  },
  post(url, data) { return this.request('POST', url, data); },

  setToken(token) {
    this.token = token;
    localStorage.setItem('pz_token', token);
  },
  logout() {
    localStorage.removeItem('pz_token');
    location.href = '/h5/login.html';
  },

  toast(msg) {
    let t = document.querySelector('.toast');
    if (!t) {
      t = document.createElement('div');
      t.className = 'toast';
      document.body.appendChild(t);
    }
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(this._tt);
    this._tt = setTimeout(() => t.classList.remove('show'), 1800);
  },

  fen(yuan) { return (yuan / 100).toFixed(2); },

  statusLabel(s) {
    const map = {10:'待支付',20:'已支付',30:'待派单',40:'待接单',50:'已接单',60:'服务中',70:'待确认',80:'已完成',90:'已取消',100:'退款中',110:'已退款',120:'售后中',130:'已关闭'};
    return map[s] || '未知';
  },

  // 底部导航渲染
  renderTabbar(active) {
    const items = [
      { key: 'home', label: '首页', icon: '🏠', href: 'index.html' },
      { key: 'service', label: '服务', icon: '🧾', href: 'service.html' },
      { key: 'order', label: '订单', icon: '📋', href: 'orders.html' },
      { key: 'mine', label: '我的', icon: '👤', href: 'mine.html' },
    ];
    const bar = document.createElement('nav');
    bar.className = 'tabbar';
    bar.innerHTML = items.map(i =>
      `<a href="${i.href}" class="${i.key === active ? 'active' : ''}"><span class="ti">${i.icon}</span>${i.label}</a>`
    ).join('');
    document.body.appendChild(bar);
  },

  // 简单登录态校验：未登录跳转登录页（登录页本身除外）
  requireLogin() {
    if (!this.token && !location.pathname.includes('login.html')) {
      location.href = '/h5/login.html';
    }
  }
};
