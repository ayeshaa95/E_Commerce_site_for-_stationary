document.addEventListener('DOMContentLoaded', () => {
  if (document.body.dataset.page !== 'user-dashboard') return;
  const user = JM.getCurrentUser();
  if (!user) {
    window.location.href = 'login.html';
    return;
  }

  const nameEl = document.getElementById('dashName');
  const emailEl = document.getElementById('dashEmail');
  nameEl.textContent = user.name;
  emailEl.textContent = user.email;

  initDashTabs();
  renderUserOrders(user);
  initDashLogout();
});

function initDashTabs() {
  const tabs = document.querySelectorAll('.dashboard-tabs li');
  const panels = document.querySelectorAll('.dashboard-tab');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      panels.forEach(p => p.classList.remove('active'));
      tab.classList.add('active');
      const id = tab.dataset.tab;
      const panel = document.getElementById('tab' + capitalize(id));
      if (panel) panel.classList.add('active');
    });
  });
}

function renderUserOrders(user) {
  const container = document.getElementById('dashOrdersContainer');
  if (!container) return;
  const orders = JM.getOrders().filter(o => o.userEmail === user.email);
  if (!orders.length) {
    container.innerHTML = '<p>No orders yet.</p>';
    return;
  }
  container.innerHTML = orders.map(o => `
    <article class="card" data-order-id="${o.id}">
      <h3>Order #${o.id}</h3>
      <p><strong>Date:</strong> ${new Date(o.createdAt).toLocaleString()}</p>
      <p><strong>Total:</strong> ৳${o.total}</p>
      <p><strong>Status:</strong> <span class="order-status">${o.status}</span></p>
      ${o.status === 'Pending' ? `<button class="btn btn-outline btn-cancel-order" data-id="${o.id}">Cancel Order</button>` : ''}
    </article>
  `).join('');

  container.addEventListener('click', e => {
    const btn = e.target.closest('.btn-cancel-order');
    if (!btn) return;
    const id = btn.dataset.id;
    const orders = JM.getOrders();
    const order = orders.find(o => o.id === id);
    if (!order) return;
    if (order.status !== 'Pending') return;
    order.status = 'Cancelled';
    JM.setOrders(orders);
    renderUserOrders(JM.getCurrentUser());
  });
}

function initDashLogout() {
  const btn = document.getElementById('dashLogoutBtn');
  if (!btn) return;
  btn.addEventListener('click', () => {
    JM.clearCurrentUser();
    window.location.href = 'index.html';
  });
}

function capitalize(str) {
  return str.charAt(0).toUpperCase() + str.slice(1);
}
