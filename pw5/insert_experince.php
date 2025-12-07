<?php
// insert_experience.php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request');
}

/*
 * We read exactly the names from your <form> in step3.html
 */
$drivingExperienceNo = $_POST['drivingExperience'] ?? null;
$date                = $_POST['date'] ?? null;
$departureTime       = $_POST['departureTime'] ?? null;
$arrivalTime         = $_POST['arrivalTime'] ?? null;
$kms                 = $_POST['kms'] ?? null;

$idWeather           = $_POST['idWeather'] ?? null;
$idTimeOfDay         = $_POST['idTimeOfDay'] ?? null;
$idTraffic           = $_POST['idTraffic'] ?? null;
$idSurface           = $_POST['idSurface'] ?? null;
$idRoadType          = $_POST['idRoadType'] ?? null;
$idRoadElement       = $_POST['idRoadElement'] ?? null;
$idNavUsage          = $_POST['idNavUsage'] ?? null;
$idRoadConditionType = $_POST['idRoadConditionType'] ?? null;

$notes               = $_POST['notes'] ?? '';

/*
 * Minimal server-side validation (your JS already does front-end checks)
 */
if (
    !$drivingExperienceNo || !$date || !$departureTime || !$arrivalTime || !$kms ||
    !$idWeather || !$idTimeOfDay || !$idTraffic || !$idSurface ||
    !$idRoadType || !$idRoadElement || !$idNavUsage || !$idRoadConditionType
) {
    die('Missing required fields.');
}

/*
 * IMPORTANT: this assumes your table "driving_session" has columns like:
 *  idSession (AUTO_INCREMENT, PK)
 *  drivingExperienceNo
 *  date
 *  departureTime
 *  arrivalTime
 *  kms
 *  idWeather
 *  idTimeOfDay
 *  idTraffic
 *  idSurface
 *  idRoadType
 *  idRoadElement
 *  idNavUsage
 *  idRoadConditionType
 *  notes
 *
 * If your column names differ, either:
 *   - rename the columns in phpMyAdmin to match this, OR
 *   - change the SQL below to your exact column names.
 */

$sql = "
    INSERT INTO driving_session (
        drivingExperienceNo,
        date,
        departureTime,
        arrivalTime,
        kms,
        idWeather,
        idTimeOfDay,
        idTraffic,
        idSurface,
        idRoadType,
        idRoadElement,
        idNavUsage,
        idRoadConditionType,
        notes
    )
    VALUES (
        :drivingExperienceNo,
        :date,
        :departureTime,
        :arrivalTime,
        :kms,
        :idWeather,
        :idTimeOfDay,
        :idTraffic,
        :idSurface,
        :idRoadType,
        :idRoadElement,
        :idNavUsage,
        :idRoadConditionType,
        :notes
    )
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':drivingExperienceNo' => $drivingExperienceNo,
    ':date'                => $date,
    ':departureTime'       => $departureTime,
    ':arrivalTime'         => $arrivalTime,
    ':kms'                 => $kms,
    ':idWeather'           => $idWeather,
    ':idTimeOfDay'         => $idTimeOfDay,
    ':idTraffic'           => $idTraffic,
    ':idSurface'           => $idSurface,
    ':idRoadType'          => $idRoadType,
    ':idRoadElement'       => $idRoadElement,
    ':idNavUsage'          => $idNavUsage,
    ':idRoadConditionType' => $idRoadConditionType,
    ':notes'               => $notes,
]);

// after saving, go to summary or back to form
header('Location: summary.html');   // or 'step3.html'
exit;
