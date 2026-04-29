const Cart = (function () {
  function getCart() {
    return JM.getCart();
  }

  function setCart(cart) {
    JM.setCart(cart);
    updateNavCount();
  }

  function updateNavCount() {
    const span = document.getElementById('cartCount');
    if (!span) return;
    const cart = JM.getCart();
    const count = cart.reduce((s, i) => s + i.qty, 0);
    span.textContent = count;
  }

  function addToCart(productId, qty) {
    const cart = getCart();
    const existing = cart.find(item => item.id === productId);
    if (existing) {
      existing.qty += qty;
    } else {
      cart.push({ id: productId, qty });
    }
    setCart(cart);
    alert('Added to cart');
  }

  function removeFromCart(productId) {
    const cart = getCart().filter(i => i.id !== productId);
    setCart(cart);
    renderCartPage();
  }

  function changeQty(productId, delta) {
    const cart = getCart();
    const item = cart.find(i => i.id === productId);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) {
      const idx = cart.indexOf(item);
      cart.splice(idx, 1);
    }
    setCart(cart);
    renderCartPage();
  }

  function cartTotals() {
    const cart = getCart();
    let subtotal = 0;
    const detailed = cart.map(item => {
      const p = JM.getProductById(item.id);
      if (!p) return null;
      const line = p.price * item.qty;
      subtotal += line;
      return { product: p, qty: item.qty, lineTotal: line };
    }).filter(Boolean);
    const shipping = cart.length ? 80 : 0;
    const total = subtotal + shipping;
    return { detailed, subtotal, shipping, total };
  }

  function renderCartPage() {
    const container = document.getElementById('cartContainer');
    if (!container) return;
    const cart = getCart();
    if (!cart.length) {
      container.innerHTML = '<p>Your cart is empty.</p>';
      return;
    }
    const { detailed, subtotal, shipping, total } = cartTotals();
    const rows = detailed.map(row => `
      <tr>
        <td>${row.product.name}</td>
        <td>৳${row.product.price}</td>
        <td>
          <div class="cart-qty">
            <button data-action="dec" data-id="${row.product.id}">-</button>
            <span>${row.qty}</span>
            <button data-action="inc" data-id="${row.product.id}">+</button>
          </div>
        </td>
        <td>৳${row.lineTotal}</td>
        <td><button data-action="remove" data-id="${row.product.id}">✕</button></td>
      </tr>
    `).join('');

    container.innerHTML = `
      <div class="card">
        <table class="cart-table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Qty</th>
              <th>Subtotal</th>
              <th></th>
            </tr>
          </thead>
          <tbody>${rows}</tbody>
        </table>
      </div>
      <aside class="card cart-summary">
        <h2>Summary</h2>
        <p>Subtotal: ৳${subtotal}</p>
        <p>Shipping: ৳${shipping}</p>
        <p><strong>Total: ৳${total}</strong></p>
      </aside>
    `;
  }

  function initCartPage() {
    if (document.body.dataset.page !== 'cart') return;
    renderCartPage();
    document.addEventListener('click', e => {
      const btn = e.target;
      if (!btn.dataset?.action) return;
      const action = btn.dataset.action;
      const id = btn.dataset.id;
      if (!id) return;
      if (action === 'inc') changeQty(id, 1);
      if (action === 'dec') changeQty(id, -1);
      if (action === 'remove') removeFromCart(id);
    });
  }

  function initCheckout() {
    if (document.body.dataset.page !== 'checkout') return;
    const emptyCard = document.getElementById('checkoutEmpty');
    const form = document.getElementById('checkoutForm');
    const summary = document.getElementById('checkoutSummary');
    const itemsEl = document.getElementById('checkoutItems');
    const subtotalEl = document.getElementById('summarySubtotal');
    const shippingEl = document.getElementById('summaryShipping');
    const totalEl = document.getElementById('summaryTotal');
    const successEl = document.getElementById('checkoutSuccess');
    const errorEl = document.getElementById('checkoutError');

    const cart = getCart();
    if (!cart.length) {
      if (emptyCard) emptyCard.style.display = 'block';
      return;
    }

    const totals = cartTotals();
    if (form) form.style.display = 'block';
    if (summary) summary.style.display = 'block';

    itemsEl.innerHTML = totals.detailed.map(d => `
      <div class="summary-row">
        <span>${d.product.name} × ${d.qty}</span>
        <span>৳${d.lineTotal}</span>
      </div>
    `).join('');
    subtotalEl.textContent = '৳' + totals.subtotal;
    shippingEl.textContent = '৳' + totals.shipping;
    totalEl.textContent = '৳' + totals.total;

    form.addEventListener('submit', e => {
      e.preventDefault();
      errorEl.textContent = '';

      const name = document.getElementById('coName').value.trim();
      const email = document.getElementById('coEmail').value.trim();
      const phone = document.getElementById('coPhone').value.trim();
      const address = document.getElementById('coAddress').value.trim();
      const city = document.getElementById('coCity').value.trim();
      const country = document.getElementById('coCountry').value.trim();
      const payment = document.getElementById('coPayment').value;

      if (!name || !email || !phone || !address || !city || !country || !payment) {
        errorEl.textContent = 'Please fill in all fields.';
        return;
      }
      if (!email.includes('@')) {
        errorEl.textContent = 'Please enter a valid email.';
        return;
      }

      const user = JM.getCurrentUser();
      const orders = JM.getOrders();
      const orderId = JM.makeId('order');
      orders.push({
        id: orderId,
        userEmail: user ? user.email : email,
        userName: user ? user.name : name,
        items: totals.detailed,
        subtotal: totals.subtotal,
        shipping: totals.shipping,
        total: totals.total,
        payment,
        address: { name, email, phone, address, city, country },
        status: 'Pending',
        createdAt: Date.now()
      });
      JM.setOrders(orders);
      JM.clearCart();
      updateNavCount();
      form.style.display = 'none';
      summary.style.display = 'none';
      if (successEl) successEl.style.display = 'block';
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initCartPage();
    initCheckout();
  });

  return {
    addToCart,
    removeFromCart,
    changeQty
  };
})();
