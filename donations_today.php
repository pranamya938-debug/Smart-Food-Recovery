<?php
// Connect to the database
$conn = new mysqli("localhost", "root", "", "demo", 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$today = date("Y-m-d");

$sql = "SELECT name, food, quantity, date, address, phoneno FROM food_donations WHERE DATE(date) = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $today);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Today's Donations</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet" />

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f0fff4, #d2f5e3);
    }

    h2 {
      text-align: center;
      color: #06C167;
      margin-top: 40px;
      font-size: 36px;
    }

    .donation-table {
      width: 90%;
      max-width: 1000px;
      margin: 30px auto;
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 15px;
      text-align: left;
    }

    th {
      background-color: #06C167;
      color: white;
      font-weight: 600;
      letter-spacing: 1px;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #e3fff2;
      transition: background 0.3s ease;
    }

    @media (max-width: 768px) {
      table, th, td {
        font-size: 14px;
        padding: 10px;
      }

      h2 {
        font-size: 28px;
      }
    }
  </style>
</head>

<body>
  <h2>Today's Donations</h2>
  <div class="donation-table">
    <table>
      <tr>
        <th>Name</th>
        <th>Food</th>
        <th>Quantity</th>
        <th>Date</th>
        <th>Address</th>
        <th>Phone Number</th>
      </tr>

      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['food']) ?></td>
          <td><?= htmlspecialchars($row['quantity']) ?></td>
          <td><?= htmlspecialchars($row['date']) ?></td>
          <td><?= htmlspecialchars($row['address']) ?></td>
          <td><?= htmlspecialchars($row['phoneno']) ?></td>
        </tr>
      <?php } ?>

    </table>
  </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
