<?php

header('Content-Type: application/json; charset=utf-8');

include "../config.php";

$prompt = "
قم بتوليد فكرة مشروع تقنية جديدة وأعد النتيجة بصيغة JSON فقط بالشكل التالي:

{
  \"title\":\"\",
  \"description\":\"\",
  \"category\":\"\",
  \"difficulty\":\"\",
  \"budget\":\"\"
}
";

$data = [
    "model" => "gpt-4o-mini",
    "messages" => [
        [
            "role" => "user",
            "content" => $prompt
        ]
    ],
    "temperature" => 1
];

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.openai.com/v1/chat/completions",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer " . OPENAI_API_KEY,
        "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS => json_encode($data)
]);

$response = curl_exec($ch);

if(curl_errno($ch)){
    die(curl_error($ch));
}

curl_close($ch);

$result = json_decode($response, true);

echo "<pre>";
print_r($result);
echo "</pre>";