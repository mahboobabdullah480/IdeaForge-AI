<?php

header('Content-Type: application/json; charset=utf-8');

include "../includes/db.php";

function getRandom($conn, $table){

    $sql = "SELECT name FROM $table ORDER BY RAND() LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if(!$result){
        die(json_encode([
            "error" => "Table not found: ".$table
        ]));
    }

    $row = mysqli_fetch_assoc($result);

    return $row['name'];
}

$field = getRandom($conn, "idea_fields");
$target = getRandom($conn, "idea_targets");
$model = getRandom($conn, "idea_models");
$feature = getRandom($conn, "idea_features");
$keyword = getRandom($conn, "idea_keywords");
$level = getRandom($conn, "idea_levels");
$problem = getRandom($conn, "idea_problems");

$technologies = [
    "PHP + MySQL",
    "Laravel",
    "Flutter",
    "React",
    "Vue.js",
    "Node.js",
    "ASP.NET"
];

$tech = $technologies[array_rand($technologies)];

$budget = rand(300,5000);

$months = rand(1,8);

$successRate = rand(60,95);

$profitability = rand(5,10);
$marketSize = rand(5,10);
$executionEase = rand(5,10);

$score = round(
(
$profitability +
$marketSize +
$executionEase
) / 30 * 100
);

$title = "منصة {$field} ذكية موجهة إلى {$target}";

$description =
"فكرة مشروع {$level} تستهدف {$target} في مجال {$field}. تعتمد على {$keyword} وتقدم {$feature}. يهدف المشروع إلى حل مشكلة {$problem} ويعتمد على نموذج ربح {$model}.";

echo json_encode([

    "title" => $title,

    "description" => $description,

    "category" => $field,

    "difficulty" => "متوسط",

    "budget" => $budget . "$",

    "technology" => $tech,

    "duration" => $months . " أشهر",

    "success_rate" => $successRate . "%",

    "revenue_model" => $model,

    "feature" => $feature,

    "score" => $score,

    "profitability" => $profitability,

    "market_size" => $marketSize,

    "execution_ease" => $executionEase,
    "level" => $level,
    "problem" => $problem

], JSON_UNESCAPED_UNICODE);
?>
