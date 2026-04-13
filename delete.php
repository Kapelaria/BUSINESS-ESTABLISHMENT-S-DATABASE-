<?php
require 'dbconfig.php';

// Delete dependent records first
$sqlPayments = "DELETE FROM Payments WHERE booking_id = :booking_id";
$stmtPayments = $pdo->prepare($sqlPayments);
$stmtPayments->execute([':booking_id' => 1]);

$sqlBookings = "DELETE FROM Bookings WHERE customer_id = :customer_id";
$stmtBookings = $pdo->prepare($sqlBookings);
$stmtBookings->execute([':customer_id' => 1]);

// Delete the customer
$sqlCustomer = "DELETE FROM Customers WHERE customer_id = :customer_id";
$stmtCustomer = $pdo->prepare($sqlCustomer);
$stmtCustomer->execute([':customer_id' => 1]);

echo "<h3 style='color:red;'>🗑️ Delete Successful: Customer ID 1 removed</h3>";

// Show remaining customers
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
