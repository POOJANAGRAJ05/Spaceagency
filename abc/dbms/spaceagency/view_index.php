<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>📊 View Data | Space DBMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: radial-gradient(circle at top left, #0b0c10, #1f2833);
      color: #ffffff;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      text-align: center;
    }
    header {
      padding: 50px 20px 30px;
    }
    header h1 {
      color: #66fcf1;
      font-weight: 700;
      font-size: 2.6rem;
    }
    header p {
      color: #c5c6c7;
      font-size: 1.1rem;
      margin-top: 10px;
    }
    .card {
      background: #1f2833;
      border: none;
      border-radius: 14px;
      padding: 30px;
      color: #fff;
      transition: transform 0.35s ease, box-shadow 0.35s ease;
      box-shadow: 0 4px 18px rgba(0,0,0,0.35);
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 6px 25px rgba(102, 252, 241, 0.3);
    }
    .btn-custom {
      background-color: #45a29e;
      border: none;
      color: #fff;
      padding: 10px 22px;
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background-color: #66fcf1;
      color: #0b0c10;
      transform: scale(1.05);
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
  <i class="bi bi-eye-fill" style="font-size: 3rem; color: #66fcf1;"></i>
  <h1>View Data</h1>
  <p>Explore, edit, and manage all your space data modules here.</p>
</header>

<div class="container">
  <div class="row g-4 justify-content-center">
    <div class="col-md-4">
      <div class="card">
        <i class="bi bi-building text-info" style="font-size: 2rem;"></i>
        <h4 class="mt-3">Space Agencies</h4>
        <p>View and manage all registered agencies.</p>
        <a href="view_agencies.php" class="btn btn-custom">View</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <i class="bi bi-geo-alt text-success" style="font-size: 2rem;"></i>
        <h4 class="mt-3">Branches</h4>
        <p>Explore all branch offices globally.</p>
        <a href="view_branches.php" class="btn btn-custom">View</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <i class="bi bi-people-fill text-warning" style="font-size: 2rem;"></i>
        <h4 class="mt-3">Employees</h4>
        <p>View details of all employees.</p>
        <a href="view_employees.php" class="btn btn-custom">View</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <i class="bi bi-rocket-takeoff text-danger" style="font-size: 2rem;"></i>
        <h4 class="mt-3">Projects</h4>
        <p>Check ongoing and completed projects.</p>
        <a href="view_projects.php" class="btn btn-custom">View</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <i class="bi bi-cpu text-primary" style="font-size: 2rem;"></i>
        <h4 class="mt-3">Assets</h4>
        <p>View technology and resources data.</p>
        <a href="view_assets.php" class="btn btn-custom">View</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card">
        <i class="bi bi-cpu text-primary" style="font-size: 2rem;"></i>
        <h4 class="mt-3">Employee_Project</h4>
        <p>View Assigned project to employees</p>
        <a href="view_employee_project.php" class="btn btn-custom">View</a>
      </div>
    </div>
  </div>

  <div class="mt-5">
    <a href="dashboard.php" class="btn btn-outline-light px-4 py-2">
      <i class="bi bi-arrow-left-circle"></i> Back to Dashboard
    </a>
  </div>
</div>

<footer>
  <p>🌌 Space Research Management System | All Rights Reserved © 2025</p>
</footer>

</body>
</html>
