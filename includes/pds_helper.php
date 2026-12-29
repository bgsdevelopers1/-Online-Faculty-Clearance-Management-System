<?php
/**
 * Fetches all PDS sections (and optionally clearance) for a faculty member
 * using a single atomic D1 batch() call so each query stays well below D1's
 * 100-column per-result-set limit.
 */

function fetch_faculty_pds_bundle(D1PDO $conn, int $id, bool $includeClearance = false): ?array
{
    if ($id <= 0) {
        return null;
    }

    $queries = [
        ['sql' => 'SELECT * FROM pds_personal_information WHERE id = ? LIMIT 1', 'params' => [$id]],
        ['sql' => 'SELECT * FROM pds_family_background WHERE id = ? LIMIT 1', 'params' => [$id]],
        ['sql' => 'SELECT * FROM pds_educational_background WHERE id = ? LIMIT 1', 'params' => [$id]],
        ['sql' => 'SELECT * FROM pds_civil_service WHERE id = ? LIMIT 1', 'params' => [$id]],
        ['sql' => 'SELECT * FROM pds_work_experience WHERE id = ? LIMIT 1', 'params' => [$id]],
        ['sql' => 'SELECT * FROM pds_voluntary_work WHERE id = ? LIMIT 1', 'params' => [$id]],
        ['sql' => 'SELECT * FROM pds_training_program WHERE id = ? LIMIT 1', 'params' => [$id]],
        ['sql' => 'SELECT * FROM pds_other_info WHERE id = ? LIMIT 1', 'params' => [$id]],
    ];

    if ($includeClearance) {
        $queries[] = ['sql' => 'SELECT * FROM clearance WHERE id = ? LIMIT 1', 'params' => [$id]];
    }

    $results = $conn->batch($queries);
    $personal = $results[0]['results'][0] ?? null;
    if (!$personal) {
        return null;
    }

    $merged = [];
    foreach ($results as $res) {
        $row = $res['results'][0] ?? [];
        if (is_array($row) && !empty($row)) {
            $merged = array_merge($merged, $row);
        }
    }

    return $merged;
}
