<?php
require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request');
}

// Read values from form
$date                = $_POST['date'] ?? null;
$departureTime       = $_POST['departureTime'] ?? null;
$arrivalTime         = $_POST['arrivalTime'] ?? null;
$kms                 = $_POST['kms'] ?? null;

$idWeather           = $_POST['idWeather'] ?? null;
$idTimeOfDay         = $_POST['idTimeOfDay'] ?? null;
$idTraffic           = $_POST['idTraffic'] ?? null;
$idSurface           = $_POST['idSurface'] ?? null;
$idRoadType          = $_POST['idRoadType'] ?? null;
$idRoadElement       = $_POST['idRoadElement'] ?? null; // you have this in the form BUT NOT in DB
$idNavUsage          = $_POST['idNavUsage'] ?? null;
$idRoadConditionType = $_POST['idRoadConditionType'] ?? null;

$notes               = $_POST['notes'] ?? '';

/*
    REQUIRED MATCHING:

    Your DB column names:

    idNavigation        ← comes from idNavUsage
    idRoadCondition     ← comes from idRoadConditionType
    distance            ← comes from kms
    dateSession         ← comes from date
 */

// DB INSERT: ONLY columns that exist in driving_session
$sql = "
    INSERT INTO driving_session (
        dateSession,
        departureTime,
        arrivalTime,
        distance,
        idNavigation,
        idSurface,
        idRoadType,
        idTimeOfDay,
        idWeather,
        idTraffic,
        idRoadCondition
    )
    VALUES (
        :dateSession,
        :departureTime,
        :arrivalTime,
        :distance,
        :idNavigation,
        :idSurface,
        :idRoadType,
        :idTimeOfDay,
        :idWeather,
        :idTraffic,
        :idRoadCondition
    )
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':dateSession'     => $date,
    ':departureTime'   => $departureTime,
    ':arrivalTime'     => $arrivalTime,
    ':distance'        => $kms,
    ':idNavigation'    => $idNavUsage,
    ':idSurface'       => $idSurface,
    ':idRoadType'      => $idRoadType,
    ':idTimeOfDay'     => $idTimeOfDay,
    ':idWeather'       => $idWeather,
    ':idTraffic'       => $idTraffic,
    ':idRoadCondition' => $idRoadConditionType,
]);

header('Location: summary.html');
exit;
?>
