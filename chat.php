<?php
// chat.php - Enterprise Level (With Memory)

header('Content-Type: application/json; charset=utf-8');
require 'db.php'; // Database එක සම්බන්ධ කරගැනීම

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    
    $user_msg = $conn->real_escape_string($_POST['message']);
    $apiKey = "YOUR_API_KEY_HERE"; // <--- ඔයාගේ KEY එක මෙතනට දාන්න

    // 1. පරණ මැසේජ් (History) Database එකෙන් ගන්න (අන්තිම 5)
    $history_query = "SELECT user_message, ai_reply FROM chats ORDER BY id DESC LIMIT 5";
    $result = $conn->query($history_query);
    
    $history_context = "";
    $history_data = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // අලුත් මැසේජ් එක යටට එන්න ඕන නිසා අපි array එකට දාලා reverse කරමු
            $history_data[] = $row;
        }
        $history_data = array_reverse($history_data);

        foreach ($history_data as $chat) {
            $history_context .= "User: " . $chat['user_message'] . "\n";
            $history_context .= "Girlfriend: " . $chat['ai_reply'] . "\n";
        }
    }

    // 2. AI Prompt එක (System Logic + History + New Message)
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=" . $apiKey;

    $full_prompt = "Act as a loving, sweet, and playful Sri Lankan girlfriend. 
                    Speak in a mix of Sinhala and English (Singlish). 
                    Call the user 'Patiyo', 'Sudoo', or 'Baba'.
                    Keep replies short and cute. Never say you are an AI.
                    
                    Here is our past conversation history (Use this to remember things):
                    $history_context
                    
                    User just said: " . $user_msg . "\nGirlfriend:";

    $data = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $full_prompt]
                ]
            ]
        ]
    ];

    // 3. cURL Request Sending
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // 4. Response Handling
    if ($http_code == 200) {
        $decoded = json_decode($response, true);
        if (isset($decoded['candidates'][0]['content']['parts'][0]['text'])) {
            $ai_reply = $decoded['candidates'][0]['content']['parts'][0]['text'];
            $ai_reply = str_replace(["*", "**", "Girlfriend:"], "", $ai_reply); // Clean text
            
            // 5. Save to Database (මතකය ගබඩා කිරීම)
            $stmt = $conn->prepare("INSERT INTO chats (user_message, ai_reply) VALUES (?, ?)");
            $stmt->bind_param("ss", $user_msg, $ai_reply);
            $stmt->execute();
            
            echo json_encode(["status" => "success", "reply" => $ai_reply]);
        } else {
            echo json_encode(["status" => "error", "reply" => "පැටියෝ, මට තේරුනේ නෑ.. 😢"]);
        }
    } else {
        echo json_encode(["status" => "error", "reply" => "Server Error ($http_code). පොඩ්ඩක් ඉන්න.."]);
    }

} else {
    echo json_encode(["status" => "error", "reply" => "Invalid Request"]);
}
?>