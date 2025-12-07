<?php
// get_experiences.php
require 'connection.php';

/*
 * This query joins driving_session with the “code” tables
 * so that we get the LABELS (Sunny, Morning, Free, etc.)
 * instead of only the numeric IDs.
 *
 * If your table / column names differ, adapt them here.
 */
$sql = "
    SELECT
        ds.idSession                  AS id,
        ds.drivingExperienceNo        AS drivingExperienceNo,
        ds.date                       AS date,
        ds.departureTime              AS departureTime,
        ds.arrivalTime                AS arrivalTime,
        ds.kms                        AS kms,

        wc.weatherCondition           AS weather,
        tod.timeOfDay                 AS timeOfDay,
        tc.trafficCondition           AS traffic,
        sc.surfaceCondition           AS surface,
        rt.roadType                   AS roadType,
        rc.roadConditionType          AS roadConditionType,
        nsu.navUsage                  AS navUsage,

        ds.notes                      AS notes

    FROM driving_session ds
    JOIN weather_conditions      wc  ON ds.idWeather           = wc.idWeather
    JOIN times_of_day            tod ON ds.idTimeOfDay         = tod.idTimeOfDay
    JOIN traffic_conditions      tc  ON ds.idTraffic           = tc.idTraffic
    JOIN surface_conditions      sc  ON ds.idSurface           = sc.idSurface
    JOIN road_types              rt  ON ds.idRoadType          = rt.idRoadType
    JOIN road_conditions         rc  ON ds.idRoadConditionType = rc.idRoadConditionType
    JOIN navigation_system_use   nsu ON ds.idNavUsage          = nsu.idNavUsage

    ORDER BY ds.date DESC, ds.idSession DESC
";

$stmt = $pdo->query($sql);
$experiences = $stmt->fetchAll();

// Return JSON for JavaScript
header('Content-Type: application/json; charset=utf-8');
echo json_encode($experiences);
