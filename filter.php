<?php
require 'dbconfig.php';

$sql = "SELECT c.first_name, c.last_name, t.package_name, p.amount, p.payment_method
        FROM Customers c
        JOIN Bookings b ON c.customer_id = b.customer_id
        JOIN Payments p ON b.booking_id = p.booking_id
        JOIN TourPackages t ON b.package_id = t.package_id
        WHERE b.status = 'Confirmed'";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color:#f2f2f2;'>
        <th>Customer</th>
        <th>Package</th>
        <th>Amount</th>
        <th>Payment Method</th>
      </tr>";

foreach ($results as $row) {
    echo "<tr>
            <td>{$row['first_name']} {$row['last_name']}</td>
            <td>{$row['package_name']}</td>
            <td>{$row['amount']}</td>
            <td>{$row['payment_method']}</td>
          </tr>";
}
echo "</table>";
?>
