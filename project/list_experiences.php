<?php
require 'connection.php';
$sql = "SELECT * FROM experience ORDER BY date DESC";
$rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<table>
  <tr><th>Date</th><th>Distance</th><th>Weather</th></tr>

  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['date']) ?></td>
      <td><?= htmlspecialchars($r['distance_km']) ?></td>
      <td><?= htmlspecialchars($r['weather_id']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<?php
require 'connection.php';

$sql = "
    SELECT
        de.date,
        de.drivingExperienceNo,
        de.kms,
        w.weatherCondition      AS weather,
        tod.timeOfDay           AS timeOfDay,
        t.trafficCondition      AS traffic
    FROM DrivingExperience de
    JOIN Weather      w   ON de.idWeather   = w.idWeather
    JOIN TimeOfDay    tod ON de.idTimeOfDay = tod.idTimeOfDay
    JOIN Traffic      t   ON de.idTraffic   = t.idTraffic
    ORDER BY de.date DESC, de.drivingExperienceNo DESC
";

$rows = $pdo->query($sql)->fetchAll();

$totalKm = 0;
foreach ($rows as $r) {
    $totalKm += (int)$r['kms'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Driving Experiences (PHP Summary)</title>
    <link rel="stylesheet" href="styles1.css">
</head>
<body>
<h1>Driving Experiences</h1>

<table class="summary-table">
    <thead>
    <tr>
        <th>Date</th>
        <th>Experience No</th>
        <th>Kms</th>
        <th>Weather</th>
        <th>Time of Day</th>
        <th>Traffic</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['date']) ?></td>
            <td><?= htmlspecialchars($row['drivingExperienceNo']) ?></td>
            <td><?= htmlspecialchars($row['kms']) ?></td>
            <td><?= htmlspecialchars($row['weather']) ?></td>
            <td><?= htmlspecialchars($row['timeOfDay']) ?></td>
            <td><?= htmlspecialchars($row['traffic']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
    <tr>
        <td colspan="2"><strong>Total kilometers</strong></td>
        <td><strong><?= htmlspecialchars($totalKm) ?></strong></td>
        <td colspan="3"></td>
    </tr>
    </tfoot>
</table>

<p><a href="step3.html">← Back to form</a></p>
<p><a href="summary.html">Go to charts</a></p>
</body>
</html>
