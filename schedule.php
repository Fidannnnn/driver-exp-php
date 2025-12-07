<!DOCTYPE html>
<html>
<head>
    <title>Repayment Schedule</title>
    <style>
        table { border-collapse: collapse; width: 50%; font-size: 16px;}
        th, td { border: 1px solid black; padding: 6px; text-align: center;}
        th { background: #eaeaea; }
    </style>
</head>
<body>

<h2>Repayment Schedule</h2>

<?php
if(!isset($_POST['amount'])) { echo "No form data received."; exit; }

$amount  = $_POST['amount'];
$deposit = $_POST['deposit'];
$months  = $_POST['months'];

$balance        = $amount - $deposit;
$monthlyPayment = $balance / $months;

// Summary before table
echo "<p>Total amount: $amount ₼<br>
Initial deposit: $deposit ₼<br>
Monthly payment: " . number_format($monthlyPayment,2) . " ₼<br>
Months: $months</p>";

echo "<table>
        <tr>
            <th>Date</th>
            <th>Monthly</th>
            <th>Balance</th>
        </tr>";

// schedule generation
$balanceRemaining = $balance;
$currentDate = strtotime("+1 month");

for($i = 1; $i <= $months; $i++){
    $balanceRemaining -= $monthlyPayment;
    if($balanceRemaining < 0) $balanceRemaining = 0;

    echo "<tr>
            <td>". date("d/m/Y", $currentDate) ."</td>
            <td>". number_format($monthlyPayment,2) ."</td>
            <td>". number_format($balanceRemaining,2) ."</td>
        </tr>";

    $currentDate = strtotime("+1 month", $currentDate);
}

echo "</table>";
?>

</body>
</html>