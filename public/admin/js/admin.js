// 管理后台公共脚本
const Admin = {
  baseURL: '',
  token: localStorage.getItem('pz_admin_token') || '',

  request(method, url, data = {}) {
    const headers = { 'Content-Type': 'application/json' };
    if (this.token) headers['Authorization'] = 'Bearer ' + this.token;
    return fetch(this.baseURL + url, {
      method, headers,
      body: ['GET'].includes(method) ? undefined : JSON.stringify(data),
    }).then(r => r.json()).then(res => {
      if (res.code === 40100) {
        localStorage.removeItem('pz_admin_token');
        location.href = 'login.html';
        throw new Error(res.message);
      }
      if (res.code !== 0) { Admin.toast(res.message || '请求失败'); throw new Error(res.message); }
      return res.data;
    });
  },
  get(u, d) {
    if (d) { const q = Object.entries(d).map(([k,v])=>k+'='+encodeURIComponent(v)).join('&'); u += (u.includes('?')?'&':'?')+q; }
    return this.request('GET', u);
  },
  post(u, d) { return this.request('POST', u, d); },

  setToken(t) { this.token = t; localStorage.setItem('pz_admin_token', t); },
  toast(msg) {
    let t = document.querySelector('.toast');
    if (!t) { t = document.createElement('div'); t.className='toast'; document.body.appendChild(t); }
    t.textContent = msg; t.classList.add('show');
    setTimeout(()=>t.classList.remove('show'), 1800);
  },
  fen(v){ return (v/100).toFixed(2); },
  statusLabel(s){
    const m={10:'待支付',20:'已支付',30:'待派单',40:'待接单',50:'已接单',60:'服务中',70:'待确认',80:'已完成',90:'已取消',100:'退款中',110:'已退款',120:'售后中',130:'已关闭'};
    return m[s]||'未知';
  },
  statusTag(s){
    const map={10:'orange',20:'green',30:'orange',40:'orange',50:'green',60:'green',70:'orange',80:'green',90:'gray',100:'orange',110:'red',120:'red',130:'gray'};
    return `<span class="tag ${map[s]||'gray'}">${this.statusLabel(s)}</span>`;
  },
  logout(){ localStorage.removeItem('pz_admin_token'); location.href='login.html'; }
};
