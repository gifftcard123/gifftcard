<?php

$config = require __DIR__ . '/config.php';
require_once __DIR__ . '/TokenManager.php';

$tokenManager = new TokenManager($config);
$token = $tokenManager->getAccessToken();

$headers = [
    'Authorization: Bearer ' . $token,
    'Content-Type: application/json'
];

$body = [
    'brand_code' => ''
];

$ch = curl_init($config['list_url']);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
// Ensure 'data' exists and is an array
if (isset($data['data']) && is_array($data['data'])) {
    $vouchers = $data['data'];
} else {
    $vouchers = []; // fallback to empty list
}

if (!isset($data['data'])) {
    echo "<pre>API response:\n";
    print_r($data);
    echo "</pre>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gift Card Vouchers</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .voucher-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .voucher-card {
            border: 1px solid #ccc;
            padding: 15px;
            width: 250px;
            border-radius: 10px;
            box-shadow: 0 0 6px rgba(0,0,0,0.1);
        }
        .voucher-card img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .voucher-name {
            font-size: 18px;
            font-weight: bold;
        }
        .voucher-discount {
            color: green;
            font-weight: bold;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<h2>Available Gift Card Vouchers</h2>

<?php if (empty($vouchers)): ?>
    <p>No vouchers found.</p>
<?php else: ?>
    <div class="voucher-grid">
        <?php foreach ($vouchers as $v): ?>
            <?php
            $brand = htmlspecialchars($v['BrandName'] ?? 'N/A');
            $discount = htmlspecialchars($v['Discount'] ?? '0');
            $image = '';

            if (!empty($v['Images']) && is_string($v['Images'])) {
                $imgData = json_decode(str_replace("'", '"', $v['Images']), true);
                $image = $imgData['thumbnail'] ?? '';
            }
            ?>
            <div class="voucher-card">
                <?php if ($image): ?>
                    <img src="<?= $image ?>" alt="<?= $brand ?>">
                <?php endif; ?>
                <div class="voucher-name"><?= $brand ?></div>
                <div class="voucher-discount">Discount: <?= $discount ?>%</div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

</body>
</html>
