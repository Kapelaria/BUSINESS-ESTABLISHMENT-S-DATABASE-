<?php
// Include database configuration file
require 'dbconfig.php';

// Check if the PDO connection exists
if (!isset($pdo)) {
    die("Database connection not available. Please check dbconfig.php.");
}

/*
   This code demonstrates how to render an SQL query’s result set
   on an HTML table using PDO.
   It retrieves all Tour Packages and displays them in a formatted table.
*/

// SQL query to get all tour packages
$sql = "SELECT package_id, package_name, description, price, duration_days FROM TourPackages";
$stmt = $pdo->prepare($sql);
$stmt->execute();

// Start HTML table
echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color:#f2f2f2;'>
        <th>Package ID</th>
        <th>Package Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Duration (Days)</th>
      </tr>";

// Loop through each record and display it in a table row
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
            <td>{$row['package_id']}</td>
            <td>{$row['package_name']}</td>
            <td>{$row['description']}</td>
            <td>{$row['price']}</td>
            <td>{$row['duration_days']}</td>
          </tr>";
}

// End HTML table
echo "</table>";

// Confirmation message
echo "<pre>";
echo "✅ Data rendered successfully in HTML table!";
echo "</pre>";
?>
