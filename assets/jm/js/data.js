// Product and storage utilities for Joarder Mart
(function () {
  const PRODUCTS_KEY = 'jm_products';
  const CART_KEY = 'jm_cart';
  const USERS_KEY = 'jm_users';
  const CURRENT_USER_KEY = 'jm_currentUser';
  const ORDERS_KEY = 'jm_orders';
  const MESSAGES_KEY = 'jm_messages';
  const ADMIN_KEY = 'jm_adminLoggedIn';

  const defaultProducts = [
    {
      id: 'jm-men-tee-01',
      name: "Men's Essential Tee",
      price: 1299,
      category: 'Men',
      short: 'Soft cotton crew neck.',
      image: 'assets/images/men-tee.jpg',
      createdAt: Date.now() - 1000000
    },
    {
      id: 'jm-women-shirt-01',
      name: "Women’s Linen Shirt",
      price: 1899,
      category: 'Women',
      short: 'Relaxed linen button-down.',
      image: 'assets/images/women-shirt.jpg',
      createdAt: Date.now() - 900000
    },
    {
      id: 'jm-men-pant-01',
      name: "Slim Fit Chino",
      price: 1999,
      category: 'Men',
      short: 'Minimal tapered chino.',
      image: 'assets/images/men-chino.jpg',
      createdAt: Date.now() - 800000
    },
    {
      id: 'jm-kid-set-01',
      name: "Kids Cotton Set",
      price: 1499,
      category: 'Kids',
      short: 'Breathable top & bottom.',
      image: 'assets/images/kids-set.jpg',
      createdAt: Date.now() - 700000
    },
    {
      id: 'jm-acc-cap-01',
      name: "Minimal Cap",
      price: 799,
      category: 'Accessories',
      short: 'Everyday cotton cap.',
      image: 'assets/images/cap.jpg',
      createdAt: Date.now() - 600000
    },
    {
      id: 'jm-acc-tote-01',
      name: "Canvas Tote Bag",
      price: 999,
      category: 'Accessories',
      short: 'Tote with simple logo.',
      image: 'assets/images/tote.jpg',
      createdAt: Date.now() - 500000
    }
  ];

  function getStored(key, fallback) {
    try {
      const raw = localStorage.getItem(key);
      if (!raw) return fallback;
      return JSON.parse(raw);
    } catch (e) {
      return fallback;
    }
  }

  function setStored(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
  }

  // Ensure products seed
  function initProducts() {
    if (!localStorage.getItem(PRODUCTS_KEY)) {
      setStored(PRODUCTS_KEY, defaultProducts);
    }
  }

  initProducts();

  window.JM = {
    getProducts() {
      return getStored(PRODUCTS_KEY, []);
    },
    setProducts(list) {
      setStored(PRODUCTS_KEY, list);
    },
    getProductById(id) {
      return this.getProducts().find(p => p.id === id) || null;
    },

    // Cart
    getCart() {
      return getStored(CART_KEY, []);
    },
    setCart(cart) {
      setStored(CART_KEY, cart);
    },
    clearCart() {
      setStored(CART_KEY, []);
    },

    // Users
    getUsers() {
      return getStored(USERS_KEY, []);
    },
    setUsers(users) {
      setStored(USERS_KEY, users);
    },
    getCurrentUser() {
      return getStored(CURRENT_USER_KEY, null);
    },
    setCurrentUser(user) {
      setStored(CURRENT_USER_KEY, user);
    },
    clearCurrentUser() {
      localStorage.removeItem(CURRENT_USER_KEY);
    },

    // Orders
    getOrders() {
      return getStored(ORDERS_KEY, []);
    },
    setOrders(orders) {
      setStored(ORDERS_KEY, orders);
    },

    // Messages
    getMessages() {
      return getStored(MESSAGES_KEY, []);
    },
    setMessages(messages) {
      setStored(MESSAGES_KEY, messages);
    },

    // Admin
    isAdminLoggedIn() {
      return !!getStored(ADMIN_KEY, false);
    },
    setAdminLoggedIn(flag) {
      setStored(ADMIN_KEY, !!flag);
    },

    // Simple ID
    makeId(prefix = 'id') {
      return prefix + '-' + Math.random().toString(36).slice(2, 9);
    }
  };
})();
