<?php
require 'dbconfig.php';

// Insert a new customer
$sql = "INSERT INTO Customers (first_name, last_name, email, phone, address)
        VALUES (:first_name, :last_name, :email, :phone, :address)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':first_name' => 'John',
    ':last_name' => 'Doe',
    ':email' => 'john.doe@example.com',
    ':phone' => '09998887777',
    ':address' => 'Manila, Philippines'
]);

echo "✅ New customer added.<br>";

// Show updated Customers table
$stmt = $pdo->query("SELECT * FROM Customers");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color:#f2f2f2;'>
        <th>ID</th><th>First Name</th><th>Last Name</th>
        <th>Email</th><th>Phone</th><th>Address</th>
      </tr>";
foreach ($results as $row) {
    echo "<tr>
            <td>{$row['customer_id']}</td>
            <td>{$row['first_name']}</td>
            <td>{$row['last_name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['address']}</td>
          </tr>";
}
echo "</table>";
?>
