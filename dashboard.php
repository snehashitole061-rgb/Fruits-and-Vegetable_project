<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FreshMart Admin Dashboard</title>
  <style>
    :root {
      --bg: #f5f7fa;
      --sidebar-bg: #1e293b;
      --text: #111827;
      --text-light: #cbd5e1;
      --accent: #34d399;
      --navbar-bg: #ffffff;
      --card-bg: #ffffff;
      --shadow: rgba(0, 0, 0, 0.1);
    }

    body.dark {
      --bg: #111827;
      --sidebar-bg: #0f172a;
      --text: #f8fafc;
      --text-light: #94a3b8;
      --accent: #22c55e;
      --navbar-bg: #1e293b;
      --card-bg: #1e293b;
      --shadow: rgba(255, 255, 255, 0.08);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
      transition: background 0.3s, color 0.3s;
    }

    body {
      display: flex;
      height: 100vh;
      background: var(--bg);
      overflow: hidden;
      color: var(--text);
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
      width: 230px;
      background: var(--sidebar-bg);
      color: var(--text-light);
      display: flex;
      flex-direction: column;
      box-shadow: 3px 0 8px var(--shadow);
    }

    .sidebar h2 {
      text-align: center;
      font-size: 22px;
      margin: 25px 0;
      color: var(--accent);
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .nav {
      flex: 1;
    }

    .nav a {
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--text-light);
      text-decoration: none;
      padding: 13px 22px;
      margin: 5px 12px;
      border-radius: 8px;
      font-size: 15px;
      transition: 0.3s;
    }

    .nav a:hover,
    .nav a.active {
      background: var(--accent);
      color: #fff;
      transform: translateX(5px);
    }

    .logout {
      background: #ef4444;
      color: white;
      text-align: center;
      padding: 10px;
      margin: 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .logout:hover {
      background: #dc2626;
    }

    /* ===== MAIN CONTENT ===== */
    .main {
      flex: 1;
      display: flex;
      flex-direction: column;
      background: var(--bg);
    }

    /* ===== TOP NAVBAR ===== */
    .navbar {
      height: 60px;
      background: var(--navbar-bg);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 30px;
      box-shadow: 0 2px 6px var(--shadow);
    }

    .navbar .title {
      font-weight: 600;
      font-size: 18px;
      color: var(--text);
    }
    .navbar .right {
  display: flex;
  align-items: center;
  gap: 20px;
}

/* 🔹 Updated Date-Time Style */
.datetime {
  color: var(--text);
  font-size: 14px;
  font-weight: 500;
  background: rgba(52, 211, 153, 0.15);
  padding: 6px 12px;
  border-radius: 6px;
  box-shadow: 0 0 8px rgba(52, 211, 153, 0.25);
  transition: 0.3s;
}

body.dark .datetime {
  color: #ffffff;
  background: rgba(52, 211, 153, 0.25);
  box-shadow: 0 0 10px rgba(52, 211, 153, 0.4);
}

/* subtle hover animation */
.datetime:hover {
  transform: scale(1.05);
}






    .admin {
      font-weight: 500;
      font-size: 14px;
      color: var(--text);
    }

    .logout-btn {
      background: #e84118;
      color: white;
      border: none;
      padding: 7px 12px;
      border-radius: 6px;
      font-size: 13px;
      cursor: pointer;
      transition: 0.2s;
    }

    .logout-btn:hover {
      background: #c23616;
    }

    /* Dark Mode Toggle Button */
    .toggle-container {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      font-size: 14px;
      background: var(--card-bg);
      padding: 6px 10px;
      border-radius: 20px;
      box-shadow: 0 2px 5px var(--shadow);
    }

    .toggle-container input {
      appearance: none;
      width: 38px;
      height: 18px;
      background: #d1d5db;
      border-radius: 20px;
      position: relative;
      outline: none;
      cursor: pointer;
    }

    .toggle-container input:checked {
      background: var(--accent);
    }

    .toggle-container input::before {
      content: "";
      position: absolute;
      top: 2px;
      left: 2px;
      width: 14px;
      height: 14px;
      background: #fff;
      border-radius: 50%;
      transition: 0.3s;
    }

    .toggle-container input:checked::before {
      transform: translateX(20px);
    }

    /* ===== IFRAME ===== */
    iframe {
      border: none;
      width: 100%;
      height: calc(100vh - 60px);
      background: var(--bg);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .sidebar {
        width: 70px;
      }

      .sidebar h2 {
        display: none;
      }

      .nav a {
        justify-content: center;
        padding: 10px;
        font-size: 12px;
      }

      .navbar {
        flex-direction: column;
        height: auto;
        gap: 6px;
        padding: 10px;
      }
    }
  </style>
</head>

<body>

  <!-- SIDEBAR -->
  <div class="sidebar">
    <h2>FreshMart</h2>
    <div class="nav">
      <a href="welcome.php" target="contentFrame" class="active">🏠 Dashboard</a>
      <a href="products.php" target="contentFrame">🍎 Order Fruits</a>
      <a href="veg.php" target="contentFrame">🥕 Order Vegetables</a>
      <a href="orders.php" target="contentFrame">📦 View Orders</a>
      <a href="sale.php" target="contentFrame">📊 Status</a>
      <a href="terms.php" target="contentFrame">📜 Terms & Conditions</a>


    </div>
    <a href="logout.php" class="logout">Logout</a>
  </div>

  <!-- MAIN SECTION -->
  <div class="main">
    <div class="navbar">
      <div class="title">FreshMart Admin Dashboard</div>

      <div class="right">
        <div class="toggle-container">
          <input type="checkbox" id="modeToggle">
          <label for="modeToggle">🌙</label>
        </div>
        <span class="datetime" id="datetime">🕒 </span>
        <span class="admin">👤 Admin</span>
        <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
      </div>
    </div>

    <iframe name="contentFrame" src="welcome.php"></iframe>
  </div>

  <script>
    // Sidebar active link highlight
    const links = document.querySelectorAll('.nav a');
    links.forEach(link => {
      link.addEventListener('click', () => {
        links.forEach(l => l.classList.remove('active'));
        link.classList.add('active');
      });
    });

    // Real-time date/time
    function updateDateTime() {
      const dt = new Date();
      const options = {
        weekday: 'short',
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      };
      document.getElementById('datetime').innerText = dt.toLocaleDateString('en-US', options);
    }
    setInterval(updateDateTime, 1000);
    updateDateTime();

    // Dark mode toggle
    const toggle = document.getElementById('modeToggle');
    toggle.addEventListener('change', () => {
      document.body.classList.toggle('dark', toggle.checked);
      localStorage.setItem('darkMode', toggle.checked);
    });

    // Remember user preference
    if (localStorage.getItem('darkMode') === 'true') {
      document.body.classList.add('dark');
      toggle.checked = true;
    }
  </script>

</body>
</html>