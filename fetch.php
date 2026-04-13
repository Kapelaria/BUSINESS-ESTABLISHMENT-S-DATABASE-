<?php
require 'dbconfig.php';

// Query to fetch a single booking record
$sql = "SELECT b.booking_id, c.first_name, c.last_name, t.package_name, b.booking_date, b.status
        FROM Bookings b
        JOIN Customers c ON b.customer_id = c.customer_id
        JOIN TourPackages t ON b.package_id = t.package_id
        WHERE b.booking_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([1]); // Change 1 to an existing booking_id in your DB
$result = $stmt->fetch(PDO::FETCH_ASSOC);

// Start HTML table
echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse;'>";
echo "<tr style='background-color:#f2f2f2;'>
        <th>Booking ID</th>
        <th>Customer</th>
        <th>Package</th>
        <th>Date</th>
        <th>Status</th>
      </tr>";

if ($result) {
    // Show the row if found
    echo "<tr>
            <td>{$result['booking_id']}</td>
            <td>{$result['first_name']} {$result['last_name']}</td>
            <td>{$result['package_name']}</td>
            <td>{$result['booking_date']}</td>
            <td>{$result['status']}</td>
          </tr>";
} else {
    // Show a message if no record found
    echo "<tr><td colspan='5' style='text-align:center;'>No booking found with this ID</td></tr>";
}

echo "</table>";
?>
