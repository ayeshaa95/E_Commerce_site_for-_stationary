document.addEventListener('DOMContentLoaded', () => {
  const bodyPage = document.body.dataset.page || '';

  initYear();
  initNav();
  initCartCount();
  initFadeIn();

  if (bodyPage === 'home') initHomePage();
  if (bodyPage === 'shop') initShopPage();
  if (bodyPage === 'product') initProductPage();
  if (bodyPage === 'categories') initCategoriesPage();
  if (bodyPage === 'checkout') initCheckoutPage();
  if (bodyPage === 'contact') initContactPage();

  initNavSearch();
  updateNavUser();
});

function initYear() {
  const yearSpan = document.getElementById('yearSpan');
  if (yearSpan) yearSpan.textContent = new Date().getFullYear();
}

function initNav() {
  const toggle = document.querySelector('.nav-toggle');
  const navCenter = document.querySelector('.nav-center');
  if (!toggle || !navCenter) return;
  toggle.addEventListener('click', () => {
    navCenter.classList.toggle('open');
  });
}

function initCartCount() {
  const span = document.getElementById('cartCount');
  if (!span || !window.JM) return;
  const cart = JM.getCart();
  const count = cart.reduce((sum, item) => sum + item.qty, 0);
  span.textContent = count;
}

function initFadeIn() {
  const elements = document.querySelectorAll('.fade-in');
  if (!('IntersectionObserver' in window)) {
    elements.forEach(el => el.classList.add('visible'));
    return;
  }
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.2 });
  elements.forEach(el => observer.observe(el));
}

function initNavSearch() {
  const input = document.getElementById('navSearchInput');
  const btn = document.getElementById('navSearchBtn');
  if (!input || !btn) return;

  const submit = () => {
    const q = input.value.trim();
    const base = 'shop.html';
    if (q) {
      window.location.href = `${base}?q=${encodeURIComponent(q)}`;
    } else {
      window.location.href = base;
    }
  };

  btn.addEventListener('click', submit);
  input.addEventListener('keydown', e => {
    if (e.key === 'Enter') {
      e.preventDefault();
      submit();
    }
  });
}

function updateNavUser() {
  const link = document.getElementById('navUserLink');
  if (!link || !window.JM) return;
  const user = JM.getCurrentUser();
  if (user) {
    link.textContent = user.name || user.email;
    link.href = 'user-dashboard.html';
  } else {
    link.textContent = 'Login / Register';
    link.href = 'login.html';
  }
}

/* ================== HOME ========================= */
function initHomePage() {
  const featuredEl = document.getElementById('homeFeaturedProducts');
  if (!featuredEl || !window.JM) return;
  const products = JM.getProducts().slice(0, 4);
  featuredEl.innerHTML = products.map(p => productCardHtml(p)).join('');

  document.addEventListener('click', e => {
    const catCard = e.target.closest('.category-card');
    if (catCard?.dataset.category) {
      const cat = catCard.dataset.category;
      const base = 'shop.html';
      const url = `${base}?category=${encodeURIComponent(cat)}`;
      window.location.href = url;
    }
  });
}

/* ================== PRODUCT CARD HTML ========================= */
function productCardHtml(p) {
  return `
    <article class="card product-card" data-id="${p.id}">
      <div class="product-img">
        <div class="product-img-inner">
          <!-- Use real <img> if available -->
        </div>
      </div>
      <div class="product-info">
        <h3>${p.name}</h3>
        <p class="product-price">৳${p.price}</p>
        <p class="product-short">${p.short || ''}</p>
        <div class="product-actions">
          <button class="btn btn-outline btn-view" data-id="${p.id}">View</button>
          <button class="btn btn-primary btn-add-cart" data-id="${p.id}">Add to Cart</button>
        </div>
      </div>
    </article>
  `;
}

/* ================== SHOP ========================= */
function initShopPage() {
  if (!window.JM) return;
  const productsEl = document.getElementById('shopProducts');
  const emptyMsg = document.getElementById('shopEmptyMsg');
  const filterCategory = document.getElementById('filterCategory');
  const filterSort = document.getElementById('filterSort');
  const filterSearch = document.getElementById('filterSearch');

  let products = JM.getProducts().slice();

  const params = new URLSearchParams(window.location.search);
  const qParam = params.get('q');
  const catParam = params.get('category');
  if (qParam) filterSearch.value = qParam;
  if (catParam && filterCategory) filterCategory.value = catParam;

  function applyFilters() {
    let filtered = JM.getProducts().slice();

    const cat = filterCategory?.value || 'all';
    if (cat !== 'all') {
      filtered = filtered.filter(p => p.category === cat);
    }

    const q = filterSearch?.value.trim().toLowerCase() || '';
    if (q) {
      filtered = filtered.filter(p => p.name.toLowerCase().includes(q));
    }

    const sort = filterSort?.value || 'default';
    if (sort === 'priceLow') {
      filtered.sort((a, b) => a.price - b.price);
    } else if (sort === 'priceHigh') {
      filtered.sort((a, b) => b.price - a.price);
    } else if (sort === 'newest') {
      filtered.sort((a, b) => (b.createdAt || 0) - (a.createdAt || 0));
    }

    products = filtered;
    renderProducts();
  }

  function renderProducts() {
    if (!products.length) {
      productsEl.innerHTML = '';
      if (emptyMsg) emptyMsg.style.display = 'block';
      return;
    }
    if (emptyMsg) emptyMsg.style.display = 'none';
    productsEl.innerHTML = products.map(p => productCardHtml(p)).join('');
  }

  applyFilters();

  filterCategory?.addEventListener('change', applyFilters);
  filterSort?.addEventListener('change', applyFilters);
  filterSearch?.addEventListener('input', () => {
    // slight delay optional; keep simple
    applyFilters();
  });

  document.addEventListener('click', e => {
    const viewBtn = e.target.closest('.btn-view');
    const addBtn = e.target.closest('.btn-add-cart');
    if (viewBtn) {
      const id = viewBtn.dataset.id;
      window.location.href = 'product.html?id=' + encodeURIComponent(id);
    }
    if (addBtn) {
      const id = addBtn.dataset.id;
      Cart.addToCart(id, 1);
    }
  });
}

/* ================== PRODUCT DETAIL ========================= */
function initProductPage() {
  if (!window.JM) return;
  const container = document.getElementById('productDetailContainer');
  const relatedEl = document.getElementById('relatedProducts');
  const params = new URLSearchParams(window.location.search);
  const id = params.get('id');
  if (!id || !container) {
    container.innerHTML = '<p>Product not found.</p>';
    return;
  }

  const product = JM.getProductById(id);
  if (!product) {
    container.innerHTML = '<p>Product not found.</p>';
    return;
  }

  container.innerHTML = `
    <div>
      <div class="product-main-img"></div>
    </div>
    <div class="product-detail-content">
      <h1>${product.name}</h1>
      <p class="product-price">৳${product.price}</p>
      <p>${product.short || ''}</p>
      <div class="product-options">
        <div>
          <label>Size</label>
          <select id="prodSize">
            <option value="M">M</option>
            <option value="L">L</option>
            <option value="XL">XL</option>
          </select>
        </div>
        <div>
          <label>Color</label>
          <select id="prodColor">
            <option value="Black">Black</option>
            <option value="White">White</option>
            <option value="Beige">Beige</option>
          </select>
        </div>
        <div>
          <label>Quantity</label>
          <input type="number" id="prodQty" min="1" value="1">
        </div>
      </div>
      <div style="margin-top:1rem;">
        <button id="prodAddBtn" class="btn btn-primary">Add to Cart</button>
      </div>
    </div>
  `;

  document.getElementById('prodAddBtn').addEventListener('click', () => {
    const qty = parseInt(document.getElementById('prodQty').value || '1', 10);
    Cart.addToCart(product.id, qty > 0 ? qty : 1);
  });

  if (relatedEl) {
    const all = JM.getProducts().filter(p => p.id !== product.id);
    const rel = all.filter(p => p.category === product.category).slice(0, 4);
    relatedEl.innerHTML = rel.map(p => productCardHtml(p)).join('');
  }

  document.addEventListener('click', e => {
    const viewBtn = e.target.closest('.btn-view');
    const addBtn = e.target.closest('.btn-add-cart');
    if (viewBtn) {
      const pid = viewBtn.dataset.id;
      window.location.href = 'product.html?id=' + encodeURIComponent(pid);
    }
    if (addBtn) {
      const pid = addBtn.dataset.id;
      Cart.addToCart(pid, 1);
    }
  });
}

/* ================== CATEGORIES ========================= */
function initCategoriesPage() {
  document.addEventListener('click', e => {
    const card = e.target.closest('.category-card');
    if (!card?.dataset.category) return;
    const cat = card.dataset.category;
    const base = 'shop.html';
    const paramKey = cat === 'New' ? 'tag' : 'category';
    const value = cat === 'New' ? 'new' : cat;
    window.location.href = `${base}?${paramKey}=${encodeURIComponent(value)}`;
  });
}

/* ================== CHECKOUT (summary only, form logic in cart.js) ========================= */
function initCheckoutPage() {
  // summary is handled in Cart.initCheckout
}

/* ================== CONTACT ========================= */
function initContactPage() {
  if (!window.JM) return;
  const form = document.getElementById('contactForm');
  const msgEl = document.getElementById('contactMsg');
  if (!form) return;

  form.addEventListener('submit', e => {
    e.preventDefault();
    const name = document.getElementById('ctName').value.trim();
    const email = document.getElementById('ctEmail').value.trim();
    const subject = document.getElementById('ctSubject').value.trim();
    const message = document.getElementById('ctMessage').value.trim();
    if (!name || !email || !subject || !message) return;

    const messages = JM.getMessages();
    messages.push({
      id: JM.makeId('msg'),
      name,
      email,
      subject,
      message,
      createdAt: Date.now()
    });
    JM.setMessages(messages);
    form.reset();
    if (msgEl) msgEl.textContent = 'Thank you! Your message has been received.';
  });
}
