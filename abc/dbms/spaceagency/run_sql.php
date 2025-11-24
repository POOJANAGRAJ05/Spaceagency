<?php
// run_sql.php - robust query runner that discovers schema and offers safe templates
include 'db.php';

// Helper: fetch all tables and columns
function get_schema($conn) {
    $schema = [];
    $db = $conn->query("SELECT DATABASE()")->fetch_row()[0];
    $tablesRes = $conn->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = '".$conn->real_escape_string($db)."'");
    while ($t = $tablesRes->fetch_assoc()) {
        $tbl = $t['TABLE_NAME'];
        $colsRes = $conn->query("SELECT COLUMN_NAME, DATA_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = '".$conn->real_escape_string($db)."' AND TABLE_NAME = '".$conn->real_escape_string($tbl)."'");
        $cols = [];
        while ($c = $colsRes->fetch_assoc()) $cols[] = $c;
        $schema[$tbl] = $cols;
    }
    return $schema;
}

$schema = get_schema($conn);
$tables = array_keys($schema);

// Pre-build a small set of safe templates derived from actual schema (if possible)
$templates = [];

// Helper to find first table that seems like a certain type
function find_table_like($schema, $keywords) {
    foreach ($schema as $tbl => $cols) {
        foreach ($keywords as $k) {
            if (stripos($tbl, $k) !== false) return $tbl;
        }
    }
    return null;
}

// identify likely table names in your DB
$t_employee = find_table_like($schema, ['employee','emp','staff']);
$t_project  = find_table_like($schema, ['project','proj']);
$t_branch   = find_table_like($schema, ['branch','office','location']);
$t_asset    = find_table_like($schema, ['asset','equipment','device']);
$t_agency   = find_table_like($schema, ['agency','space_agency','spaceagency']);

// Build templates dynamically if those tables exist
if ($t_employee) {
    $templates['All employees'] = "SELECT * FROM `{$t_employee}` LIMIT 100;";
    $templates['Employee count'] = "SELECT COUNT(*) AS total_employees FROM `{$t_employee}`;";
}
if ($t_branch) {
    $templates['All branches'] = "SELECT * FROM `{$t_branch}` LIMIT 100;";
    if ($t_employee) {
        $templates['Employees per branch'] =
"SELECT b.`".(isset($schema[$t_branch][0]) ? $schema[$t_branch][0]['COLUMN_NAME'] : 'Branch_ID')."` AS branch_id,
       b.`".(isset($schema[$t_branch][0]) ? $schema[$t_branch][0]['COLUMN_NAME'] : 'Location')."` AS branch,
       COUNT(e.*) AS employee_count
FROM `{$t_branch}` b
LEFT JOIN `{$t_employee}` e ON b.`".(isset($schema[$t_branch][0]) ? $schema[$t_branch][0]['COLUMN_NAME'] : 'Branch_ID')."` = e.`".(isset($schema[$t_employee][0]) ? $schema[$t_employee][0]['COLUMN_NAME'] : 'Branch_ID')."`
GROUP BY b.`".(isset($schema[$t_branch][0]) ? $schema[$t_branch][0]['COLUMN_NAME'] : 'Branch_ID')."`;";
        // Note: fallback columns above are generic; template shows structure but user should adjust columns if needed
    }
}
if ($t_project) {
    $templates['All projects'] = "SELECT * FROM `{$t_project}` LIMIT 100;";
    $templates['Project count by status'] = "SELECT Status, COUNT(*) AS cnt FROM `{$t_project}` GROUP BY Status;";
}
if ($t_asset) {
    $templates['All assets'] = "SELECT * FROM `{$t_asset}` LIMIT 100;";
}
if ($t_agency) {
    $templates['All agencies'] = "SELECT * FROM `{$t_agency}` LIMIT 100;";
}

// Always have a few universal templates
$templates['Show tables'] = "SHOW TABLES;";
$templates['Describe a table (replace table_name)'] = "DESCRIBE `{$tables[0]}`;";

// sanitize template values for HTML later
function h($s){ return htmlspecialchars($s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Run SQL — Space Agency DBMS</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#071126;color:#eaf6ff;font-family:Inter,system-ui,Arial, sans-serif;}
    .sidebar{position:fixed;left:0;top:0;bottom:0;width:240px;background:#0b2236;padding:20px;border-right:1px solid rgba(255,255,255,0.03)}
    .main{margin-left:260px;padding:28px;}
    textarea{background:#041426;color:#c9fff2;border:1px solid #064b66}
    pre.schema{background:#021522;color:#bff3ea;padding:10px;border-radius:6px;max-height:220px;overflow:auto}
    .table-out{background:#021522;color:#dffaf0}
  </style>
</head>
<body>
  <div class="sidebar">
    <h4 class="text-white">🌌 Space DBMS</h4>
    <p class="small text-muted">DB: <strong><?php echo h($conn->query("SELECT DATABASE()")->fetch_row()[0]); ?></strong></p>

    <div class="mb-3">
      <h6 class="text-muted">Tables</h6>
      <ul class="list-unstyled small">
        <?php foreach ($tables as $t): ?>
          <li><a class="text-decoration-none text-info" href="#" onclick="loadDescribe('<?php echo h($t) ?>');return false;"><?php echo h($t) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div>
      <h6 class="text-muted">Quick actions</h6>
      <a class="btn btn-sm btn-outline-light w-100 mb-2" href="dashboard.php">← Back to Dashboard</a>
      <a class="btn btn-sm btn-outline-light w-100 mb-2" href="run_sql.php">Run SQL (this)</a>
    </div>
  </div>

  <div class="main container-fluid">
    <h2>🧩 Robust SQL Console</h2>
    <p class="text-muted">This tool auto-inspects your schema and creates compatible templates. Use the templates or write your own SQL. Multiple statements separated by semicolons are supported.</p>

    <div class="row gy-3">
      <div class="col-lg-7">
        <div class="card p-3 mb-3" style="background:#072033">
          <form method="post" id="sqlForm">
            <div class="mb-2">
              <label class="form-label">Choose a template (click to load)</label>
              <select class="form-select" id="templateSelect" onchange="document.getElementById('query').value=this.value">
                <option value="">-- pick a template --</option>
                <?php foreach ($templates as $label => $tpl): ?>
                  <option value="<?php echo h($tpl) ?>"><?php echo h($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-2">
              <label class="form-label">Write SQL (you may enter multiple statements; use ; )</label>
              <textarea id="query" name="query" class="form-control" rows="8" placeholder="SELECT * FROM employee;"><?php if(isset($_POST['query'])) echo h($_POST['query']); ?></textarea>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" name="run" class="btn btn-primary">▶ Run</button>
              <button type="button" class="btn btn-outline-light" onclick="document.getElementById('query').value='';">Clear</button>
              <button type="button" class="btn btn-outline-light" onclick="document.getElementById('templateSelect').selectedIndex=0; document.getElementById('query').value='';">Reset</button>
            </div>
          </form>

          <div class="mt-3">
            <small class="text-muted">Tip: run <code>SHOW TABLES;</code> to confirm available tables. Use <code>DESCRIBE table_name;</code> to see columns.</small>
          </div>
        </div>

        <?php
        // Execute submitted queries (multi_query) and show results or errors
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run'])) {
            $user_sql = trim($_POST['query']);
            if ($user_sql === '') {
                echo "<div class='alert alert-warning'>Please enter a SQL query.</div>";
            } else {
                // Run multi query
                if ($conn->multi_query($user_sql)) {
                    $result_set_index = 0;
                    do {
                        if ($result = $conn->store_result()) {
                            // Display table
                            echo "<div class='table-responsive mt-3'><table class='table table-sm table-striped table-out'><thead><tr>";
                            $fields = $result->fetch_fields();
                            foreach ($fields as $f) {
                                echo "<th>" . h($f->name) . "</th>";
                            }
                            echo "</tr></thead><tbody>";
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                foreach ($row as $v) echo "<td>" . h($v) . "</td>";
                                echo "</tr>";
                            }
                            echo "</tbody></table></div>";
                            $result->free();
                        } else {
                            // If it wasn't a result set (e.g., INSERT/UPDATE), show affected rows or error
                            if ($conn->errno) {
                                echo "<div class='alert alert-danger mt-3'>SQL Error: " . h($conn->error) . "</div>";
                            } else {
                                $affected = $conn->affected_rows;
                                echo "<div class='alert alert-success mt-3'>Statement executed. Rows affected: " . intval($affected) . ".</div>";
                            }
                        }
                        $result_set_index++;
                    } while ($conn->more_results() && $conn->next_result());
                } else {
                    echo "<div class='alert alert-danger'>SQL Error: " . h($conn->error) . "</div>";
                }
            }
        }
        ?>

      </div>

      <div class="col-lg-5">
        <div class="card p-3" style="background:#072033">
          <h6>Database Schema (click table to describe)</h6>
          <?php if (empty($schema)): ?>
            <p class="text-warning">No tables found in the connected database.</p>
          <?php else: ?>
            <?php foreach ($schema as $tbl => $cols): ?>
              <div class="mb-2">
                <strong class="text-info"><?php echo h($tbl); ?></strong>
                <div class="small text-muted">
                  <?php
                    $colNames = array_map(function($c){ return $c['COLUMN_NAME']; }, $cols);
                    echo h(implode(', ', $colNames));
                  ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <div class="card p-3 mt-3" style="background:#072033">
          <h6>Quick checks</h6>
          <ul class="small">
            <li>Run <code>SHOW TABLES;</code> to list tables.</li>
            <li>Run <code>DESCRIBE table_name;</code> to show columns.</li>
            <li>Templates are generated from actual table names — edit them if a column name differs.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

<script>
function loadDescribe(tbl){
  // load a DESCRIBE template into textarea for quick editing
  document.getElementById('query').value = 'DESCRIBE `'+tbl+'`;';
  window.scrollTo({top:0,behavior:'smooth'});
}
</script>
</body>
</html>
