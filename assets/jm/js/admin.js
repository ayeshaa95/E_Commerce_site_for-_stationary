document.addEventListener('DOMContentLoaded', () => {
  const page = document.body.dataset.page;
  if (page === 'admin-login') initAdminLogin();
  if (page === 'admin-dashboard') initAdminDashboard();
});

const ADMIN_EMAIL = 'admin@joarder.com';
const ADMIN_PASS = 'admin123';

function initAdminLogin() {
  const form = document.getElementById('adminLoginForm');
  const errorEl = document.getElementById('adminLoginError');
  if (!form) return;

  if (JM.isAdminLoggedIn()) {
    window.location.href = 'dashboard.html';
    return;
  }

  form.addEventListener('submit', e => {
    e.preventDefault();
    errorEl.textContent = '';
    const email = document.getElementById('adminEmail').value.trim();
    const pass = document.getElementById('adminPassword').value;

    if (email === ADMIN_EMAIL && pass === ADMIN_PASS) {
      JM.setAdminLoggedIn(true);
      window.location.href = 'dashboard.html';
    } else {
      errorEl.textContent = 'Invalid admin credentials.';
    }
  });
}

function initAdminDashboard() {
  if (!JM.isAdminLoggedIn()) {
    window.location.href = 'index.html';
    return;
  }

  initAdminLogout();
  renderAdminOverview();
  initAdminProductForm();
  renderAdminProducts();
  renderAdminOrders();
  renderAdminUsers();
  renderAdminMessages();
}

function initAdminLogout() {
  const btn = document.getElementById('adminLogoutBtn');
  if (!btn) return;
  btn.addEventListener('click', () => {
    JM.setAdminLoggedIn(false);
    window.location.href = 'index.html';
  });
}

function renderAdminOverview() {
  const products = JM.getProducts();
  const users = JM.getUsers();
  const orders = JM.getOrders();
  const totalSales = orders.reduce((sum, o) => sum + (o.total || 0), 0);

  document.getElementById('adminTotalProducts').textContent = products.length;
  document.getElementById('adminTotalUsers').textContent = users.length;
  document.getElementById('adminTotalOrders').textContent = orders.length;
  document.getElementById('adminTotalSales').textContent = '৳' + totalSales;
}

/* Products */
function initAdminProductForm() {
  const form = document.getElementById('adminProductForm');
  const msgEl = document.getElementById('adminProdMsg');
  if (!form) return;

  form.addEventListener('submit', e => {
    e.preventDefault();
    msgEl.textContent = '';

    const idEdit = document.getElementById('adminProdIdEdit').value;
    const id = document.getElementById('adminProdId').value.trim();
    const name = document.getElementById('adminProdName').value.trim();
    const price = Number(document.getElementById('adminProdPrice').value);
    const category = document.getElementById('adminProdCategory').value.trim();
    const image = document.getElementById('adminProdImage').value.trim();
    const short = document.getElementById('adminProdDesc').value.trim();

    if (!id || !name || !price || !category) return;

    let products = JM.getProducts();

    if (idEdit) {
      const product = products.find(p => p.id === idEdit);
      if (product) {
        product.id = id;
        product.name = name;
        product.price = price;
        product.category = category;
        product.image = image;
        product.short = short;
      }
    } else {
      products.push({
        id,
        name,
        price,
        category,
        image,
        short,
        createdAt: Date.now()
      });
    }
    JM.setProducts(products);
    form.reset();
    document.getElementById('adminProdIdEdit').value = '';
    msgEl.textContent = 'Product saved.';
    renderAdminProducts();
  });
}

function renderAdminProducts() {
  const tableBody = document.querySelector('#adminProductsTable tbody');
  if (!tableBody) return;
  const products = JM.getProducts();
  tableBody.innerHTML = products.map(p => `
    <tr data-id="${p.id}">
      <td>${p.id}</td>
      <td>${p.name}</td>
      <td>${p.category}</td>
      <td>৳${p.price}</td>
      <td>
        <button class="btn btn-outline btn-sm" data-action="edit">Edit</button>
        <button class="btn btn-outline btn-sm" data-action="del">Delete</button>
      </td>
    </tr>
  `).join('');

  tableBody.addEventListener('click', e => {
    const btn = e.target.closest('button');
    if (!btn) return;
    const tr = btn.closest('tr');
    const id = tr.dataset.id;
    if (!id) return;
    if (btn.dataset.action === 'edit') adminEditProduct(id);
    if (btn.dataset.action === 'del') adminDeleteProduct(id);
  }, { once: true }); // reattach after re-render
}

function adminEditProduct(id) {
  const product = JM.getProducts().find(p => p.id === id);
  if (!product) return;
  document.getElementById('adminProdIdEdit').value = product.id;
  document.getElementById('adminProdId').value = product.id;
  document.getElementById('adminProdName').value = product.name;
  document.getElementById('adminProdPrice').value = product.price;
  document.getElementById('adminProdCategory').value = product.category;
  document.getElementById('adminProdImage').value = product.image || '';
  document.getElementById('adminProdDesc').value = product.short || '';
}

function adminDeleteProduct(id) {
  if (!confirm('Delete this product?')) return;
  const products = JM.getProducts().filter(p => p.id !== id);
  JM.setProducts(products);
  renderAdminProducts();
}

/* Orders */
function renderAdminOrders() {
  const body = document.querySelector('#adminOrdersTable tbody');
  if (!body) return;
  const orders = JM.getOrders();
  body.innerHTML = orders.map(o => `
    <tr data-id="${o.id}">
      <td>${o.id}</td>
      <td>${o.userName || o.userEmail}</td>
      <td>${new Date(o.createdAt).toLocaleString()}</td>
      <td>৳${o.total}</td>
      <td>
        <select data-action="status">
          ${['Pending','Processing','Shipped','Completed','Cancelled'].map(s => `
            <option value="${s}" ${o.status === s ? 'selected' : ''}>${s}</option>
          `).join('')}
        </select>
      </td>
    </tr>
  `).join('');

  body.addEventListener('change', e => {
    const select = e.target.closest('select[data-action="status"]');
    if (!select) return;
    const tr = select.closest('tr');
    const id = tr.dataset.id;
    const orders = JM.getOrders();
    const order = orders.find(o => o.id === id);
    if (!order) return;
    order.status = select.value;
    JM.setOrders(orders);
  }, { once: true });
}

/* Users */
function renderAdminUsers() {
  const body = document.querySelector('#adminUsersTable tbody');
  if (!body) return;
  const users = JM.getUsers();
  body.innerHTML = users.map(u => `
    <tr>
      <td>${u.name}</td>
      <td>${u.email}</td>
      <td>${u.role}</td>
    </tr>
  `).join('');
}

/* Messages */
function renderAdminMessages() {
  const container = document.getElementById('adminMessagesContainer');
  if (!container) return;
  const messages = JM.getMessages();
  if (!messages.length) {
    container.innerHTML = '<p>No messages yet.</p>';
    return;
  }
  container.innerHTML = messages.map(m => `
    <article class="card">
      <h3>${m.subject}</h3>
      <p><strong>From:</strong> ${m.name} (${m.email})</p>
      <p>${m.message}</p>
      <p><small>${new Date(m.createdAt).toLocaleString()}</small></p>
    </article>
  `).join('');
}
