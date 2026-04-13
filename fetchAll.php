<?php
require 'dbconfig.php';

$sql = "SELECT * FROM TourPackages";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color:#f2f2f2;'>
        <th>ID</th>
        <th>Package Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Duration (Days)</th>
      </tr>";

foreach ($results as $row) {
    echo "<tr>
            <td>{$row['package_id']}</td>
            <td>{$row['package_name']}</td>
            <td>{$row['description']}</td>
            <td>{$row['price']}</td>
            <td>{$row['duration_days']}</td>
          </tr>";
}
echo "</table>";
?>
