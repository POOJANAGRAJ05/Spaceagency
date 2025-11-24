<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🚀 Space Agency Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #0b0c10, #1f2833);
      color: #ffffff;
      font-family: 'Poppins', sans-serif;
      text-align: center;
    }
    header {
      padding: 60px 20px 30px;
    }
    header h1 {
      color: #66fcf1;
      font-weight: 700;
      font-size: 2.8rem;
    }
    header p {
      color: #c5c6c7;
      font-size: 1.1rem;
      margin-top: 10px;
    }
    .btn-custom {
      background-color: #45a29e;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 8px;
      font-weight: 600;
      margin: 10px;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background-color: #66fcf1;
      color: #0b0c10;
      transform: scale(1.05);
    }
    .content {
      margin-top: 60px;
    }
    .card {
      background: #1f2833;
      border: none;
      border-radius: 12px;
      color: white;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    footer {
      margin-top: 70px;
      padding: 20px;
      background-color: #1b1b1b;
      color: #c5c6c7;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>

<header>
  <i class="bi bi-globe2" style="font-size: 3rem; color: #66fcf1;"></i>
  <h1>Space Agency Management System</h1>
  <p>Explore the world beyond — Manage agencies, projects, and missions from one place.</p>
</header>

<div class="container content">
  <div class="row g-4 justify-content-center">
    <div class="col-md-4">
      <div class="card">
        <i class="bi bi-speedometer2 text-info" style="font-size: 2rem;"></i>
        <h4 class="mt-3">Dashboard</h4>
        <p>View key statistics and insights of all space operations in one glance.</p>
        <a href="dashboard.php" class="btn btn-custom"><i class="bi bi-rocket"></i> Go to Dashboard</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <i class="bi bi-plus-circle text-success" style="font-size: 2rem;"></i>
        <h4 class="mt-3">Add Data</h4>
        <p>Quickly add new agencies, employees, assets, and more into the system.</p>
        <a href="Adddashbrd.php" class="btn btn-custom"><i class="bi bi-pencil-square"></i> Add Now</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <i class="bi bi-table text-warning" style="font-size: 2rem;"></i>
        <h4 class="mt-3">View Records</h4>
        <p>Access and manage existing data of agencies, branches, and missions.</p>
        <a href="view_index.php" class="btn btn-custom"><i class="bi bi-eye"></i> View Data</a>
      </div>
    </div>
  </div>
</div>

<footer>
  <p>🌌 Developed as part of the Space Research DBMS Project | © 2025</p>
</footer>

</body>
</html>