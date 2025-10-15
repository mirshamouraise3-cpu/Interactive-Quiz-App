<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: index.html");
  exit;
}

$user_name = $_SESSION['name'];

// Fetch all user scores
$sql = "SELECT name, email, mark FROM details ORDER BY mark DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Scores | Quiz App</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background: #f4f4f9;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100vh;
  }

  h1 {
    margin-bottom: 20px;
    color: #333;
  }

  table {
    border-collapse: collapse;
    width: 80%;
    max-width: 600px;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
  }

  th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
  }

  th {
    background: #3498db;
    color: white;
  }

  tr:hover {
    background: #f1f1f1;
  }

  .highlight {
    background: #a4de02 !important;
    color: white;
  }

  .top-bar {
    position: absolute;
    top: 20px;
    right: 20px;
    display: flex;
    gap: 10px;
  }

  button {
    background: #3498db;
    border: none;
    color: white;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
  }

  button:hover {
    background: #2980b9;
  }

  #logout-btn {
    background: #e74c3c;
  }

  #logout-btn:hover {
    background: #c0392b;
  }
</style>
</head>
<body>

<div class="top-bar">
  <form action="quiz.php" method="POST">
    <button type="submit">Back to Quiz</button>
  </form>
  <form action="logout.php" method="POST">
    <button id="logout-btn" type="submit">Logout</button>
  </form>
</div>

<h1>All Player Scores 🏆</h1>

<table>
  <tr>
    <th>Rank</th>
    <th>Name</th>
    <th>Email</th>
    <th>Score</th>
  </tr>

  <?php
  if ($result->num_rows > 0) {
    $rank = 1;
    while ($row = $result->fetch_assoc()) {
      $highlight = ($row['name'] == $user_name) ? "highlight" : "";
      echo "<tr class='$highlight'>
              <td>$rank</td>
              <td>" . htmlspecialchars($row['name']) . "</td>
              <td>" . htmlspecialchars($row['email']) . "</td>
              <td>" . htmlspecialchars($row['mark']) . "</td>
            </tr>";
      $rank++;
    }
  } else {
    echo "<tr><td colspan='4' style='text-align:center;'>No scores yet</td></tr>";
  }
  ?>
</table>

</body>
</html>
