<?php
// admit_card.php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { die('Invalid ID'); }

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();
if (!$student) { die('Student not found'); }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admit Card - <?=htmlspecialchars($student['name'])?></title>
  <style>
    .card { width: 700px; margin: 30px auto; padding: 20px; border: 2px solid #333; font-family: Arial, sans-serif; }
    .header { text-align: center; margin-bottom: 20px; }
    .flex { display:flex; gap:20px; }
    .photo { width:150px; height:180px; border:1px solid #ccc; display:flex; align-items:center; justify-content:center; overflow:hidden; }
    .photo img { max-width:100%; max-height:100%; }
    .details { flex:1; }
    .field { margin-bottom:8px; }
    .print-btn { margin-top: 12px; }
  </style>
</head>
<body>
  <div class="card">
    <div class="header">
      <h1>Allenhouse Institute Of Technology</h1>
      <div>Admit Card</div>
    </div>

    <div class="flex">
      <div class="photo">
        <?php if ($student['photo'] && file_exists(__DIR__ . '/' . $student['photo'])): ?>
          <img src="<?=htmlspecialchars($student['photo'])?>" alt="Photo">
        <?php else: ?>
          <div>No Photo</div>
        <?php endif; ?>
      </div>

      <div class="details">
        <div class="field"><strong>Registration ID:</strong> <?=htmlspecialchars($student['id'])?></div>
        <div class="field"><strong>Name:</strong> <?=htmlspecialchars($student['name'])?></div>
        <div class="field"><strong>Email:</strong> <?=htmlspecialchars($student['email'])?></div>
        <div class="field"><strong>Phone:</strong> <?=htmlspecialchars($student['phone'])?></div>
        <div class="field"><strong>Course:</strong> <?=htmlspecialchars($student['course'])?></div>
        <div class="field"><strong>DOB:</strong> <?=htmlspecialchars($student['dob'])?></div>
        <div class="field"><strong>Issue Date:</strong> <?=date('Y-m-d')?></div>
      </div>
    </div>

    <div style="margin-top:18px;">
      <strong>Instructions:</strong>
      <ul>
        <li>Bring a valid photo ID on exam day.</li>
        <li>Arrive 30 minutes before reporting time.</li>
      </ul>
    </div>

    <div style="text-align:right; margin-top: 20px;">
      <button class="print-btn" onclick="window.print()">Print / Save as PDF</button>
    </div>
  </div>
</body>
</html>
