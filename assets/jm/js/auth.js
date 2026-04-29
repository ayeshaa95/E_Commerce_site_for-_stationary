document.addEventListener('DOMContentLoaded', () => {
  const page = document.body.dataset.page;
  if (page === 'register') initRegisterPage();
  if (page === 'login') initLoginPage();
  if (page === 'user-dashboard') initUserGate();
});

function initRegisterPage() {
  const form = document.getElementById('registerForm');
  const errorEl = document.getElementById('registerError');
  if (!form) return;

  form.addEventListener('submit', e => {
    e.preventDefault();
    errorEl.textContent = '';

    const name = document.getElementById('regName').value.trim();
    const email = document.getElementById('regEmail').value.trim();
    const pass = document.getElementById('regPassword').value;
    const pass2 = document.getElementById('regPassword2').value;

    if (!name || !email || !pass || !pass2) {
      errorEl.textContent = 'All fields are required.';
      return;
    }
    if (!email.includes('@')) {
      errorEl.textContent = 'Please enter a valid email.';
      return;
    }
    if (pass.length < 6) {
      errorEl.textContent = 'Password must be at least 6 characters.';
      return;
    }
    if (pass !== pass2) {
      errorEl.textContent = 'Passwords do not match.';
      return;
    }

    const users = JM.getUsers();
    if (users.some(u => u.email === email)) {
      errorEl.textContent = 'An account with this email already exists.';
      return;
    }

    const newUser = {
      id: JM.makeId('user'),
      name,
      email,
      password: pass,
      role: 'user',
      createdAt: Date.now()
    };
    users.push(newUser);
    JM.setUsers(users);
    JM.setCurrentUser({ id: newUser.id, name: newUser.name, email: newUser.email, role: newUser.role });
    window.location.href = 'user-dashboard.html';
  });
}

function initLoginPage() {
  const form = document.getElementById('loginForm');
  const errorEl = document.getElementById('loginError');
  if (!form) return;

  form.addEventListener('submit', e => {
    e.preventDefault();
    errorEl.textContent = '';
    const email = document.getElementById('loginEmail').value.trim();
    const pass = document.getElementById('loginPassword').value;

    const users = JM.getUsers();
    const user = users.find(u => u.email === email && u.password === pass);
    if (!user) {
      errorEl.textContent = 'Invalid email or password.';
      return;
    }

    JM.setCurrentUser({ id: user.id, name: user.name, email: user.email, role: user.role });
    window.location.href = 'index.html';
  });
}

function initUserGate() {
  const user = JM.getCurrentUser();
  if (!user) {
    window.location.href = 'login.html';
    return;
  }
}
