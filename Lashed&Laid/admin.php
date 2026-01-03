<?php
include "db.php";

// ----------------- Handle actions ------------------

// Mark appointment as Done
if(isset($_GET['done'])){
    $id = intval($_GET['done']);
    $conn->query("UPDATE appointments SET status='Done' WHERE id=$id");
    header("Location: dashboard.php");
    exit;
}

// Mark message as Responded
if(isset($_GET['respond'])){
    $id = intval($_GET['respond']);
    $conn->query("UPDATE messages SET status='Responded' WHERE id=$id");
    header("Location: dashboard.php");
    exit;
}

// ----------------- Fetch data ----------------------
$appointments = $conn->query("SELECT * FROM appointments ORDER BY date ASC, time ASC");
$messages = $conn->query("SELECT * FROM messages ORDER BY id DESC");

// Dashboard counts
$service_count = $conn->query("SELECT COUNT(*) AS cnt FROM services")->fetch_assoc()['cnt'];
$testimonial_count = $conn->query("SELECT COUNT(*) AS cnt FROM testimonials")->fetch_assoc()['cnt'];
$appointments_count = $conn->query("SELECT COUNT(*) AS cnt FROM appointments")->fetch_assoc()['cnt'];
$messages_count = $conn->query("SELECT COUNT(*) AS cnt FROM messages")->fetch_assoc()['cnt'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Lashed & Laid</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Allura&display=swap">
<style>
body { font-family: Arial, sans-serif; background: #f8e6ec; margin:0; padding:0; }
.topbar { background: #f3c6d3; padding: 20px; display: flex; justify-content: space-between; align-items:center; flex-wrap: wrap; }
.topbar h1 { font-family: 'Allura', cursive; text-shadow: 3px 3px #c9a24d; margin:0; }
.topbar img { width: 60px; border-radius: 50%; }

.cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; padding: 20px; }
.card { padding: 20px; border-radius: 10px; color: #333; text-align:center; }
.card h3 { margin:0 0 10px 0; }
.card p { font-size: 28px; margin: 0 0 10px 0; }
.card a { text-decoration:none; color:white; padding:5px 10px; border-radius:5px; background:#e60073; display:inline-block; }

.card.pink { background: #f7b3c2; }
.card.light { background: #fff; }
.card.dark { background: #ddd; }
.card.heart { background: #f9a8b9; }

section.table-block { padding: 20px; background:#fff; margin:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); overflow-x:auto; }

h2 { font-family: 'Allura', cursive; color:#c70082; }

table { width: 100%; border-collapse: collapse; margin-top:15px; min-width: 600px; }
th, td { border:1px solid #ccc; padding:10px; text-align:left; }
th { background:#f3c6d3; }
td { vertical-align: middle; }

.action-btn {
    padding: 6px 12px;
    margin: 2px 0;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    color: white;
    text-decoration: none;
    display:inline-block;
}

.done-btn { background-color: #28a745; }
.done-btn:hover { background-color: #218838; }

.respond-btn { background-color: #007bff; }
.respond-btn:hover { background-color: #0056b3; }

.done-complete, .responded-complete {
    background-color: #6c757d;
    padding: 6px 12px;
    border-radius:5px;
    color:white;
    display:inline-block;
}

@media(max-width:768px){
    .topbar { flex-direction: column; align-items:flex-start; }
    .cards { grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); }
    table { font-size: 14px; }
}
</style>
</head>
<body>

<header class="topbar">
  <h1>Lashed & Laid by Yolanda</h1>
  <div style="display:flex;align-items:center;gap:10px;">
      <span>Welcome, Admin</span>
      <img src="images/yolanda.jpeg" alt="Yolanda">
  </div>
</header>

<!-- Dashboard Cards -->
<section class="cards">
  <div class="card pink">
    <h3>Appointments</h3>
    <p><?= $appointments_count ?></p>
  </div>
  <div class="card light">
    <h3>Messages</h3>
    <p><?= $messages_count ?></p>
  </div>
  <div class="card dark">
    <h3>Services</h3>
    <p><?= $service_count ?></p>
    <a href="services.php">Manage</a>
  </div>
  <div class="card heart">
    <h3>Client's Love</h3>
    <p><?= $testimonial_count ?></p>
    <a href="testimonials.php">Manage</a>
  </div>
</section>

<!-- Appointments Table Block -->
<section class="table-block">
<h2>Appointments</h2>
<table>
<tr>
    <th>ID</th>
    <th>Client Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Service</th>
    <th>Lashes</th>
    <th>Date</th>
    <th>Time</th>
    <th>Total</th>
    <th>Status</th>
    <th>Action</th>
</tr>
<?php while($row = $appointments->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['client_name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td><?= htmlspecialchars($row['service']) ?></td>
    <td><?= htmlspecialchars($row['lashes']) ?></td>
    <td><?= $row['date'] ?></td>
    <td><?= $row['time'] ?></td>
    <td>R<?= number_format($row['total'],2) ?></td>
    <td><?= htmlspecialchars($row['status']) ?></td>
    <td>
        <?php if(strtolower(trim($row['status'])) == 'pending'): ?>
            <a href="dashboard.php?done=<?= $row['id'] ?>" class="action-btn done-btn" 
               onclick="return confirm('Mark this appointment as done?')">Mark Done</a>
        <?php else: ?>
            <span class="done-complete">Done</span>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</table>
</section>

<!-- Messages Table Block -->
<section class="table-block">
<h2>Messages</h2>
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Message</th>
    <th>Status</th>
    <th>Action</th>
</tr>
<?php while($row = $messages->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td><?= htmlspecialchars($row['message']) ?></td>
    <td><?= htmlspecialchars($row['status']) ?></td>
    <td>
        <?php if(strtolower(trim($row['status'])) == 'new'): ?>
            <a href="dashboard.php?respond=<?= $row['id'] ?>" class="action-btn respond-btn"
               onclick="return confirm('Mark this message as responded?')">Mark Responded</a>
        <?php else: ?>
            <span class="responded-complete">Responded</span>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</table>
</section>

</body>
</html>
