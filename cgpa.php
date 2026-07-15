<?php
echo "<pre>";

$courses = [
    ["name" => "CSC101", "units" => 3, "score" => 78],
    ["name" => "MTH102", "units" => 2, "score" => 65],
    ["name" => "GST103", "units" => 2, "score" => 54],
    ["name" => "PHY104", "units" => 3, "score" => 82],
];

$totalUnits = 0;
$totalQualityPoints = 0;

foreach ($courses as $index => $course) {
    $score = $course['score'];

    if ($score >= 70) {
        $letter = 'A';
        $gp = 5.0;
    } elseif ($score >= 60) {
        $letter = 'B';
        $gp = 4.0;
    } elseif ($score >= 50) {
        $letter = 'C';
        $gp = 3.0;
    } elseif ($score >= 45) {
        $letter = 'D';
        $gp = 2.0;
    } else {
        $letter = 'F';
        $gp = 0.0;
    }

    $courses[$index]['letter'] = $letter;
    $courses[$index]['gp'] = $gp;

    $totalUnits += $course['units'];
    $totalQualityPoints += $course['units'] * $gp;
}

$cgpa = $totalQualityPoints / $totalUnits;

if ($cgpa >= 4.5) {
    $class = "First Class";
} elseif ($cgpa >= 3.5) {
    $class = "Second Class Upper";
} elseif ($cgpa >= 2.4) {
    $class = "Second Class Lower";
} else {
    $class = "Pass";
}

echo "========== CGPA RESULT ==========\n\n";
printf("%-10s %-8s %-8s %-8s %-8s\n", "Course", "Units", "Score", "Grade", "GP");
echo str_repeat("-", 50) . "\n";

foreach ($courses as $course) {
    printf(
        "%-10s %-8d %-8.2f %-8s %-8.2f\n",
        $course['name'],
        $course['units'],
        $course['score'],
        $course['letter'],
        $course['gp']
    );
}

echo str_repeat("-", 50) . "\n";
echo "Total Units: $totalUnits\n";
echo "Total Quality Points: $totalQualityPoints\n";
echo "CGPA: " . number_format($cgpa, 2) . " / 5.00\n";
echo "Class: $class\n";

echo "</pre>";
?>