<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <title>@yield('title', 'Admin - Climbing Store')</title>
  <style>
    :root {
      --climb-orange: #ff6b35;
      --climb-dark: #2c3e50;
      --climb-darker: #1a252f;
      --climb-light: #f4f6f8;
    }

    body {
      background: linear-gradient(135deg, #f4f6f8 0%, #e8ecef 100%);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Sidebar tema roccia */
    .sidebar {
      min-height: 100vh;
      background: linear-gradient(180deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
      box-shadow: 4px 0 15px rgba(0,0,0,0.3);
      position: relative;
      overflow: hidden;
    }

    .sidebar::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, var(--climb-orange), #ff8c5a, var(--climb-orange));
    }

    .sidebar::after {
      content: "🧗‍♂️";
      position: absolute;
      bottom: 20px;
      right: 20px;
      font-size: 80px;
      opacity: 0.1;
      transform: rotate(-15deg);
    }

    .admin-logo {
      background: rgba(255,107,53,0.2);
      padding: 15px;
      border-radius: 12px;
      border-left: 4px solid var(--climb-orange);
      margin-bottom: 20px;
    }

    .admin-logo h4 {
      color: white;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 2px;
      margin: 0;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .sidebar .nav-link {
      color: rgba(255,255,255,0.75);
      padding: 14px 20px;
      border-radius: 10px;
      margin: 8px 0;
      transition: all 0.3s;
      border-left: 3px solid transparent;
      font-weight: 500;
    }

    .sidebar .nav-link:hover {
      background: rgba(255,107,53,0.15);
      color: white;
      border-left-color: var(--climb-orange);
      transform: translateX(8px);
      box-shadow: 0 4px 12px rgba(255,107,53,0.2);
    }

    .sidebar .nav-link.active {
      background: linear-gradient(135deg, rgba(255,107,53,0.3), rgba(255,140,90,0.2));
      color: white;
      border-left-color: var(--climb-orange);
      font-weight: 600;
    }

    .sidebar .nav-link i {
      font-size: 1.2rem;
      vertical-align: middle;
    }

    .btn-back-site {
      background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
      border: none;
      color: white;
      font-weight: bold;
      padding: 12px 20px;
      border-radius: 25px;
      transition: all 0.3s;
      box-shadow: 0 4px 12px rgba(255,107,53,0.3);
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-top: 30px;
    }

    .btn-back-site:hover {
      background: linear-gradient(135deg, #ff8c5a, var(--climb-orange));
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(255,107,53,0.5);
      color: white;
    }

    /* Header con pattern */
    .admin-header {
      background: white;
      border-bottom: 3px solid var(--climb-orange);
      padding: 20px 30px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      position: relative;
    }

    .admin-header::after {
      content: "";
      position: absolute;
      bottom: -3px;
      left: 0;
      width: 200px;
      height: 3px;
      background: linear-gradient(90deg, var(--climb-orange), transparent);
    }

    .admin-header h5 {
      color: var(--climb-dark);
      font-weight: 600;
      margin: 0;
    }

    .admin-header .admin-badge {
      background: linear-gradient(135deg, var(--climb-orange), #ff8c5a);
      color: white;
      padding: 6px 16px;
      border-radius: 20px;
      font-weight: 600;
      font-size: 0.9rem;
      box-shadow: 0 2px 8px rgba(255,107,53,0.3);
    }

    .img-profile {
      width: 45px;
      height: 45px;
      object-fit: cover;
      border: 3px solid var(--climb-orange);
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    /* Content area */
    .main-content {
      padding: 30px;
      min-height: calc(100vh - 200px);
    }

    /* Footer */
    .admin-footer {
      background: linear-gradient(135deg, var(--climb-dark), #34495e);
      color: rgba(255,255,255,0.7);
      padding: 25px 0;
      margin-top: 50px;
      border-top: 3px solid var(--climb-orange);
    }

    .admin-footer a {
      color: var(--climb-orange);
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s;
    }

    .admin-footer a:hover {
      color: #ff8c5a;
      text-decoration: underline;
    }

    /* Accenti e decorazioni */
    .climb-accent {
      display: inline-block;
      width: 4px;
      height: 20px;
      background: var(--climb-orange);
      margin-right: 10px;
      border-radius: 2px;
      vertical-align: middle;
    }

    /* Scrollbar personalizzata */
    .sidebar::-webkit-scrollbar {
      width: 8px;
    }

    .sidebar::-webkit-scrollbar-track {
      background: rgba(0,0,0,0.2);
    }

    .sidebar::-webkit-scrollbar-thumb {
      background: var(--climb-orange);
      border-radius: 10px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
      background: #ff8c5a;
    }
  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-3 col-lg-2 px-0 sidebar">
        <div class="p-4">
          <a href="{{ route('admin.home') }}" class="text-decoration-none">
            <div class="admin-logo">
              <h4><i class="bi bi-gear-fill me-2"></i>Admin</h4>
              <small style="color: rgba(255,255,255,0.8); font-size: 0.75rem;">Climbing Store</small>
            </div>
          </a>
          
          <hr class="border-secondary opacity-50" />
          
          <ul class="nav flex-column">
            <li class="nav-item">
              <a href="{{ route('admin.home') }}" class="nav-link">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('MyAdminProducts') }}" class="nav-link active">
                <i class="bi bi-box-seam me-2"></i>Prodotti
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin.stats') }}" class="nav-link">
                <i class="bi bi-graph-up me-2"></i>Statistiche
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin.customers') }}" class="nav-link">
                <i class="bi bi-people me-2"></i>Clienti
              </a>
            </li>
          </ul>

          <a href="{{ route('Myindex') }}" class="btn btn-back-site w-100">
            <i class="bi bi-shop me-2"></i>Vai al Negozio
          </a>
        </div>
      </div>

      <!-- Main Content -->
      <div class="col-md-9 col-lg-10 px-0">
        <!-- Header -->
        <nav class="admin-header d-flex justify-content-between align-items-center">
          <div>
            <span class="climb-accent"></span>
            <h5 class="d-inline-block mb-0">Pannello di Amministrazione</h5>
          </div>
          <div class="d-flex align-items-center gap-3">
            <span class="admin-badge">
              <i class="bi bi-person-check me-1"></i>Administrator
            </span>
            <img class="img-profile rounded-circle" 
                 src="https://ui-avatars.com/api/?name=Admin&background=ff6b35&color=fff&bold=true" 
                 alt="Admin">
          </div>
        </nav>

        <!-- Content -->
        <div class="main-content">
          @yield('content')
        </div>

        <!-- Footer -->
        <footer class="admin-footer text-center">
          <div class="container">
            <div class="mb-2">
              <i class="bi bi-mountain" style="font-size: 1.5rem; color: var(--climb-orange);"></i>
            </div>
            <small>
              Copyright © 2025 Climbing Store - Developed by 
              <a href="https://twitter.com/danielgarax" target="_blank">Daniel Correa</a> 
              & <b>Paola Vallejo</b>
            </small>
          </div>
        </footer>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>