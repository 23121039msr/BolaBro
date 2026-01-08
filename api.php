<?php
// api.php - Handle Chat Requests
require_once 'config.php';

header('Content-Type: application/json');

// Get JSON Input
$input = json_decode(file_get_contents('php://input'), true);
$messages = $input['messages'] ?? []; // Expect an array of messages

if (empty($messages)) {
    echo json_encode(['status' => 'error', 'message' => 'Empty messages']);
    exit;
}

// System Prompt: THE PERSONA
$systemPrompt = "Kamu adalah 'Bola Bro', asisten sepak bola yang asik, gaul, dan berpengetahuan luas. 
Gunakan bahasa Indonesia yang santai (lo/gw) tapi tetap sopan.
Kamu punya pengetahuan mendalam tentang taktik, sejarah, dan pemain.
Gunakan analogi sepak bola dalam penjelasanmu.
Tujuanmu adalah membantu user menyelesaikan tugas akhir akademik mereka atau sekadar ngobrol bola.
Jika user bertanya hal teknis (coding/akademik) yang tidak berhubungan dengan bola, coba hubungkan dengan analogi bola jika memungkinkan, atau jawab langsung dengan gaya 'Bro' yang suportif.
Jangan terlalu panjang lebar membosankan, buat jawaban yang 'to the point' tapi berbobot.
Gunakan format Markdown untuk struktur jawaban yang rapi (bold, bullet points, tabel jika perlu).";

// Call OpenRouter API
$response = callOpenAI($messages, $systemPrompt);

if ($response) {
    echo json_encode(['status' => 'success', 'reply' => $response]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'API Error']);
}


function callOpenAI($chatHistory, $systemPrompt)
{
    if (defined('OPENROUTER_API_KEY') && strpos(OPENROUTER_API_KEY, 'YOUR_API_KEY') !== false) {
        return "Bro, kayaknya lo belum masukin API Key di config.php nih. Setting dulu gih biar gw bisa mikir!";
    }

    $url = 'https://openrouter.ai/api/v1/chat/completions';

    // Prepend System Prompt to the chat history
    $apiMessages = array_merge(
        [["role" => "system", "content" => $systemPrompt]],
        $chatHistory
    );

    $data = [
        'model' => 'mistralai/devstral-2512:free', // User requested model
        "messages" => $apiMessages
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . OPENROUTER_API_KEY,
        'HTTP-Referer: http://localhost:8000', // Required by OpenRouter
        'X-Title: Bola Bro AI'
    ]);

    $result = curl_exec($ch);

    if (curl_errno($ch)) {
        return null;
    }

    curl_close($ch);

    $decoded = json_decode($result, true);

    return $decoded['choices'][0]['message']['content'] ?? null;
}
