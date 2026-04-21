<?php

$students = [
    ["name" => "ندى",         "grade" => 92, "age" => 20],
    ["name" => "نيفين",       "grade" => 75, "age" => 21],
    ["name" => "عبد الرحمن",  "grade" => 85, "age" => 19],
    ["name" => "نانا",        "grade" => 55, "age" => 22],
    ["name" => "سند",         "grade" => 63, "age" => 20],
];

function calculateStatus($grade) {
    if ($grade >= 90)      return "ممتاز";
    elseif ($grade >= 80)  return "جيد جدا";
    elseif ($grade >= 70)  return "جيد";
    elseif ($grade >= 60)  return "مقبول";
    else                   return "راسب";
}

$grades = array_column($students, "grade");
$maxGrade = max($grades);
$minGrade = min($grades);
$avg = array_sum($grades) / count($grades);
$passCount = 0;
foreach ($students as $s) {
    if ($s["grade"] >= 60) $passCount++;
}
?>
