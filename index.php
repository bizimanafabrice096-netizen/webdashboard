<?php
// Example static data (replace with live IoT API or DB values)
$data = [
    "active_assets" => ["current" => 247, "total" => 285, "change" => "+12"],
    "utilization"   => ["value" => "73.4%", "change" => "+2.3%"],
    "downtime"      => ["hours" => "142.5", "change" => "-18 hrs"],
    "work_orders"   => ["open" => 38],
    "alerts"        => ["total" => 23, "critical" => 3, "warning" => 12, "info" => 8],
    "active_vs_offline" => ["active" => 247, "idle" => 23, "offline" => 15, "total" => 285],
    "mtbf"          => ["value" => "247 hrs", "change" => "+12 hrs"],
    "mttr"          => ["value" => "4.2 hrs", "change" => "-0.8 hrs"],
    "fuel_cost"     => ["value" => "$12.7K", "change" => "-$430"],
    "compliance"    => ["score" => "95%", "target" => "98%", "certs" => "24/25", "safety" => "142/145"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Industrial IoT Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Top Navigation -->
  <nav class="topnav">
    <ul class="tabs">
      <li class="active">Overview</li>
      <li>Operations</li>
      <li>Maintenance</li>
      <li>Utilization</li>
      <li>Energy</li>
      <li>Quality & Safety</li>
    </ul>

    <div class="topnav-right">
      <span class="live">● Live • Updated Just now</span>
      <input type="text" placeholder="Search..." class="search">
      <button class="icon">🔔<span class="badge">3</span></button>
      <button class="icon">⬇️</button>
    </div>
  </nav>

  <!-- Filter Bar -->
  <div class="filters">
    <select><option>Last 7 days</option></select>
    <select><option>Site C - South</option></select>
    <select><option>All Vendors</option></select>
    <select><option>All Classes</option></select>
    <select><option>All Status</option></select>
    <select><option>All Shifts</option></select>
  </div>

  <!-- KPI Cards -->
  <main class="grid">
    <div class="card green">
      <h2>Active Assets</h2>
      <p><?php echo $data["active_assets"]["current"]." / ".$data["active_assets"]["total"]; ?></p>
      <span><?php echo $data["active_assets"]["change"]; ?></span>
    </div>

    <div class="card blue">
      <h2>Utilization</h2>
      <p><?php echo $data["utilization"]["value"]; ?></p>
      <span><?php echo $data["utilization"]["change"]; ?></span>
    </div>

    <div class="card orange">
      <h2>Downtime</h2>
      <p><?php echo $data["downtime"]["hours"]; ?> hrs</p>
      <span><?php echo $data["downtime"]["change"]; ?></span>
    </div>

    <div class="card purple">
      <h2>Open Work Orders</h2>
      <p><?php echo $data["work_orders"]["open"]; ?></p>
    </div>

    <div class="card red">
      <h2>Alerts Today</h2>
      <p><?php echo $data["alerts"]["total"]; ?></p>
      <span>
        Critical: <?php echo $data["alerts"]["critical"]; ?> |
        Warning: <?php echo $data["alerts"]["warning"]; ?> |
        Info: <?php echo $data["alerts"]["info"]; ?>
      </span>
    </div>

    <div class="card green">
      <h2>Active vs Offline</h2>
      <p>Total: <?php echo $data["active_vs_offline"]["total"]; ?></p>
      <span>
        Active: <?php echo $data["active_vs_offline"]["active"]; ?> |
        Idle: <?php echo $data["active_vs_offline"]["idle"]; ?> |
        Offline: <?php echo $data["active_vs_offline"]["offline"]; ?>
      </span>
    </div>

    <div class="card blue">
      <h2>MTBF / MTTR</h2>
      <p>MTBF: <?php echo $data["mtbf"]["value"]; ?> (<?php echo $data["mtbf"]["change"]; ?>)</p>
      <p>MTTR: <?php echo $data["mttr"]["value"]; ?> (<?php echo $data["mttr"]["change"]; ?>)</p>
    </div>

    <div class="card orange">
      <h2>Fuel Cost/Day</h2>
      <p><?php echo $data["fuel_cost"]["value"]; ?></p>
      <span><?php echo $data["fuel_cost"]["change"]; ?></span>
    </div>

    <div class="card purple">
      <h2>Compliance Score</h2>
      <p><?php echo $data["compliance"]["score"]; ?> (Target: <?php echo $data["compliance"]["target"]; ?>)</p>
      <span>
        Certifications: <?php echo $data["compliance"]["certs"]; ?> |
        Safety Checks: <?php echo $data["compliance"]["safety"]; ?>
      </span>
    </div>
  </main>

  <script src="script.js"></script>
</body>
</html>
