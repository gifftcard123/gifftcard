<?php require('Common/Header.php'); 
$config = require __DIR__ . '/../config.php';
require_once __DIR__ . '/../TokenHelper.php';
// File paths
$tokenFile = realpath(__DIR__ . "/../token.json");
$dataFile  = __DIR__ . "/data.json";
$logFile   = __DIR__ . "/logs.txt";


if (!$tokenFile || !file_exists($tokenFile)) {
    die("Token file not found at: " . __DIR__ . "/../token.json");
}
$tokenData = json_decode(file_get_contents($tokenFile), true);
if (!$tokenData || !isset($tokenData['access_token'])) {
    die("Invalid token.json format!");
}
$token = $tokenData['access_token'];

// API URL
$url = "https://api.business.rugift.in/api/v1/rg/brand_list";

// Request Body
$requestBody = ["brand_code" => ""];

// Init cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $token,
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestBody));

// Execute request
$response = curl_exec($ch);
curl_close($ch);

// Save raw response to data.json
file_put_contents($dataFile, $response);

// Log API call
$logData  = "===== API CALL =====\n";
$logData .= "Time: " . date("Y-m-d H:i:s") . "\n";
$logData .= "Request URL: $url\n";
$logData .= "Request Body: " . json_encode($requestBody) . "\n";
$logData .= "Response Raw: $response\n";

// Decode response JSON
$responseArr = json_decode($response, true);

// If response contains encrypted data
$decrypted = null;
if (isset($responseArr['data'])) {
    $encrypted_b64 = $responseArr['data'];

    // === Decryption parameters ===
    $key_hex = 'a21b1465b6373f25e61651c95975a339160347d3d6a6831dd631a56d49525cf9'; // 32 bytes
    $iv_hex  = 'b569a5ce600be2434c0c611eb608a70f'; // 12 bytes

    $key = hex2bin($key_hex);
    $iv  = hex2bin($iv_hex);

    // Decode base64 -> ciphertext + tag
    $combined   = base64_decode($encrypted_b64);
    $tag        = substr($combined, -16); // last 16 bytes
    $ciphertext = substr($combined, 0, -16);

    // Decrypt AES-256-GCM
    $plaintext = openssl_decrypt(
        $ciphertext,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );

    if ($plaintext === false) {
        $logData .= "Decryption: FAILED\n";
    } else {
        $decrypted = json_decode($plaintext, true);
        $logData .= "Decryption: SUCCESS\n";
        $logData .= "Decrypted Data:\n" . print_r($decrypted, true) . "\n";

        // Save decrypted data into data.json (overwrite)
        file_put_contents($dataFile, json_encode($decrypted, JSON_PRETTY_PRINT));
    }
} else {
    $logData .= "No 'data' field found in response\n";
}

// Save logs
file_put_contents($logFile, $logData . "\n\n", FILE_APPEND);

// Output to browser for debugging
echo "<pre>";
echo "Raw Response:\n";
print_r($responseArr);
echo "\n\nDecrypted:\n";
print_r($decrypted);
echo "</pre>";

if ($decrypted && is_array($decrypted)) {
    $brands = $decrypted;   // Directly assign decrypted array of brands
} elseif ($decrypted && isset($decrypted['data'])) {
    $brands = $decrypted['data']; // if brands are inside "data" key
} else {
    $brands = [];
}
foreach ($brands as $brand) {
    $BrandCode = $conn->real_escape_string($brand['BrandCode']);
    $BrandName = $conn->real_escape_string($brand['BrandName']);
    $Brandtype = $conn->real_escape_string($brand['Brandtype']);
    $Category = $conn->real_escape_string($brand['Category']);
    $DenominationList = $conn->real_escape_string($brand['DenominationList']);
    $Description = $conn->real_escape_string($brand['Description']);
    $Discount = floatval($brand['Discount']);
    $Images = json_encode($brand['Images'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    $ImportantInstruction = json_encode($brand['ImportantInstruction']);
    $RedeemSteps = json_encode($brand['RedeemSteps']);
    $StockAvailable = intval($brand['StockAvailable']);
    $TnC = $conn->real_escape_string($brand['TnC']);
    $maxPrice = floatval($brand['maxPrice']);
    $minPrice = floatval($brand['minPrice']);

    $sql = "INSERT INTO brands (BrandCode, BrandName, Brandtype, Category, DenominationList, Description, Discount,
            Images, ImportantInstruction, RedeemSteps, StockAvailable, TnC, maxPrice, minPrice)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
                BrandName = VALUES(BrandName),
                Brandtype = VALUES(Brandtype),
                Category = VALUES(Category),
                DenominationList = VALUES(DenominationList),
                Description = VALUES(Description),
                Discount = VALUES(Discount),
                Images = VALUES(Images),
                ImportantInstruction = VALUES(ImportantInstruction),
                RedeemSteps = VALUES(RedeemSteps),
                StockAvailable = VALUES(StockAvailable),
                TnC = VALUES(TnC),
                maxPrice = VALUES(maxPrice),
                minPrice = VALUES(minPrice)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        'ssssssdsssisdd',
        $BrandCode, $BrandName, $Brandtype, $Category, $DenominationList, $Description,
        $Discount, $Images, $ImportantInstruction, $RedeemSteps, $StockAvailable,
        $TnC, $maxPrice, $minPrice
    );
    $stmt->execute();
    $stmt->close();
}

$conn->close();

// Add this after closing the connection
echo "<div style='color:green;font-weight:bold;'>Data inserted or updated successfully.</div>";

function evalImages($images) {
    if (empty($images)) return new stdClass(); // empty JSON
    $images = str_replace("'", '"', $images);
    return json_decode($images, true);
}
?>
