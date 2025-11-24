<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🚀 Space Agency Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
  background-color: #0d1117;
  color: #e0e0e0;
  font-family: 'Poppins', sans-serif;
  display: flex;
  min-height: 100vh;
}
.sidebar {
  width: 260px;
  background-color: #111827;
  position: fixed;
  height: 100vh;
  padding-top: 20px;
  box-shadow: 3px 0 10px rgba(0,0,0,0.4);
}
.sidebar a {
  display: block;
  color: #00eaff;
  padding: 12px 25px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.2s ease;
}
.sidebar a:hover {
  background-color: #00bcd4;
  color: #fff;
  border-radius: 10px;
  transform: translateX(5px);
}
.sidebar h4 {
  color: #00eaff;
  text-align: center;
  margin-bottom: 30px;
}
.main {
  margin-left: 260px;
  padding: 40px;
  width: calc(100% - 260px);
}
.dashboard-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 25px;
}
.card {
  background-color: #1e293b;
  border: 1px solid #00bcd4;
  border-radius: 15px;
  padding: 20px;
  text-align: center;
  color: #fff;
  transition: all 0.3s ease;
}
.card:hover {
  background-color: #00bcd4;
  color: #111827;
  transform: translateY(-5px);
}
.run-query-box {
  margin-top: 40px;
  background-color: #1e293b;
  padding: 30px;
  border-radius: 12px;
  border: 1px solid #00bcd4;
}
.btn-run {
  background-color: #00bcd4;
  color: #fff;
  border: none;
  border-radius: 20px;
  padding: 10px 25px;
}
.btn-run:hover {
  background-color: #009db3;
}
.chart-box {
  margin-top: 50px;
  background-color: #1e293b;
  border-radius: 12px;
  padding: 30px;
  border: 1px solid #00bcd4;
}
</style>
</head>
<body>

<div class="sidebar">
  <h4>🚀 Space DBMS</h4>
  <a href="dashboard.php" style="background-color:#00bcd4;color:#fff;">🏠 Dashboard</a>
  <a href="add_data.php">➕ Add Data</a>
  <a href="view_data.php">📋 View Data</a>
  <a href="view_employees.php">👩‍🚀 Employees</a>
  <a href="view_projects.php">🛰️ Projects</a>
  <a href="view_branches.php">🏢 Branches</a>
  <a href="view_assets.php">💼 Assets</a>
  <a href="dashboard_run_query.php">🧩 Run SQL Query</a>
</div>

<div class="main">
  <h1>Welcome to the Space Agency Dashboard 🌌</h1>
  <p class="text-info mb-4">Analyze, manage, and monitor all operations in one place.</p>

  <div class="dashboard-cards">
    <div class="card">
      <h3>👩‍🚀 Employees</h3>
      <p>View and manage all employee data efficiently.</p>
    </div>
    <div class="card">
      <h3>🛰️ Projects</h3>
      <p>Track projects across branches and teams.</p>
    </div>
    <div class="card">
      <h3>🏢 Branches</h3>
      <p>Explore space agency branches worldwide.</p>
    </div>
    <div class="card">
      <h3>💼 Assets</h3>
      <p>Monitor and maintain agency’s valuable assets.</p>
    </div>
  </div>

  <div class="chart-box">
    <h4>📊 Employee Distribution</h4>
    <canvas id="employeeChart" height="120"></canvas>
  </div>

  <div class="chart-box mt-4">
    <h4>🛰️ Ongoing Projects per Branch</h4>
    <canvas id="projectChart" height="120"></canvas>
  </div>

  <div class="run-query-box mt-5">
    <h4>🧩 Quick SQL Query Access</h4>
    <p class="text-secondary">You can test or execute queries in the <strong>Run SQL Query</strong> section.</p>
    <a href="dashboard_run_query.php" class="btn btn-run mt-2">Go to SQL Query Tool</a>
  </div>
</div>

<script>
// === Employee Chart ===
const ctx1 = document.getElementById('employeeChart');
new Chart(ctx1, {
  type: 'bar',
  data: {
    labels: ['Branch A', 'Branch B', 'Branch C', 'Branch D'],
    datasets: [{
      label: 'Employees per Branch',
      data: [12, 19, 7, 15],
      borderWidth: 1,
      backgroundColor: '#00bcd4'
    }]
  },
  options: {
    scales: { y: { beginAtZero: true } }
  }
});

// === Project Chart ===
const ctx2 = document.getElementById('projectChart');
new Chart(ctx2, {
  type: 'doughnut',
  data: {
    labels: ['Branch A', 'Branch B', 'Branch C', 'Branch D'],
    datasets: [{
      label: 'Projects',
      data: [5, 8, 3, 4],
      backgroundColor: ['#00bcd4','#0099cc','#66d9ff','#33cccc']
    }]
  },
  options: {
    plugins: {
      legend: {
        labels: { color: '#fff' }
      }
    }
  }
});
</script>

</body>
</html>
