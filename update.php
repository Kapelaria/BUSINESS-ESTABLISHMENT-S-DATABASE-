<?php
require 'dbconfig.php';

// Update a customer's phone and address
$sql = "UPDATE Customers 
        SET phone = :phone, address = :address 
        WHERE customer_id = :customer_id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':phone' => '09112223344',
    ':address' => 'Updated Address - Cavite, Philippines',
    ':customer_id' => 2
]);

echo "<h3 style='color:blue;'>🔄 Update Successful: Customer ID 2 modified</h3>";

// Show only the updated customer
$sqlShow = "SELECT * FROM Customers WHERE customer_id = :customer_id";
$stmtShow = $pdo->prepare($sqlShow);
$stmtShow->execute([':customer_id' => 2]);
$result = $stmtShow->fetch(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color:#f2f2f2;'>
        <th>ID</th><th>First Name</th><th>Last Name</th>
        <th>Email</th><th>Phone</th><th>Address</th>
      </tr>";
echo "<tr>
        <td>{$result['customer_id']}</td>
        <td>{$result['first_name']}</td>
        <td>{$result['last_name']}</td>
        <td>{$result['email']}</td>
        <td>{$result['phone']}</td>
        <td>{$result['address']}</td>
      </tr>";
echo "</table>";
?>
