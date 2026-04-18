
<?php include "header.php"; ?>
<?php
function log_api_txt($api_name, $request, $response, $decrypted = '', $http_code = 0, $error = '') {
    $log = date('Y-m-d H:i:s') . " | $api_name\n";
    $log .= "Request: " . (is_array($request) ? json_encode($request) : $request) . "\n";
    $log .= "Response: " . (is_array($response) ? json_encode($response) : $response) . "\n";
    if ($decrypted) {
        $log .= "Decrypted: " . (is_array($decrypted) ? json_encode($decrypted) : $decrypted) . "\n";
    }
    if ($http_code) $log .= "HTTP Code: $http_code\n";
    if ($error) $log .= "Error: $error\n";
    $log .= "-----------------------------\n";
    file_put_contents(__DIR__ . '/brands_logs.txt', $log, FILE_APPEND);
} 
$config = require __DIR__ . '/config.php';
require_once __DIR__ . '/TokenManager.php';

$tokenManager = new TokenManager($config);
$token = $tokenManager->getAccessToken(); // Always gets valid token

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

// Decode the API response
$data = json_decode($response, true);

$vouchers = [];
if (isset($data['data']) && is_string($data['data'])) {
    // Decrypt the data
    $encrypted_payload = $data['data'];
    $payload_json = base64_decode($encrypted_payload);

    $iv_length = 12; // or 16, depending on your encryption
    $tag_length = 16;

    $iv = substr($payload_json, 0, $iv_length);
    $tag = substr($payload_json, -$tag_length);
    $ciphertext = substr($payload_json, $iv_length, -$tag_length);

    $key = hex2bin($config['encryption_key']);

    $decrypted = openssl_decrypt($ciphertext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);

    if ($decrypted === false) {
    echo "<pre>❌ Decryption failed.</pre>";
} else {
    echo "<pre>Decrypted string:\n";
    var_dump($decrypted);
    echo "\nDecoded JSON:\n";
    var_dump(json_decode($decrypted, true));
    echo "</pre>";
    $vouchers = json_decode($decrypted, true);
}
} else if (is_array($data['data'])) {
    $vouchers = $data['data'];
}


echo "<pre>";
echo "Key length: " . strlen($key) . "\n";
echo "IV length: " . strlen($iv) . "\n";
echo "Tag length: " . strlen($tag) . "\n";
echo "Ciphertext length: " . strlen($ciphertext) . "\n";
echo "Payload length: " . strlen($payload_json) . "\n";
echo "</pre>";

// ✅ Save to data.json only if vouchers found
if (!empty($vouchers)) {
    $output = [
        'data' => $vouchers,
        'message' => $data['message'] ?? 'Brand List',
        'success' => $data['success'] ?? true
    ];

    $jsonOutput = json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    file_put_contents(__DIR__ . '/data.json', $jsonOutput);

    echo "✅ data.json saved successfully.<br>";
} else {
    echo "No vouchers found.<br>";
}
?>

<main class="main">
    <div class="category-banner-container bg-gray">
        <div class="banner text-uppercase">
            <div class="position-relative">
                <img src="https://gifftcard.com/files/banner/7c012598373519.png" width='100%'>
            </div>
        </div>
    </div>

    <div class="container">
        <nav aria-label="breadcrumb" class="breadcrumb-nav">
            <ol class="breadcrumb">
                <!-- Breadcrumbs here if needed -->
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-12 main-content">
                <nav class="toolbox sticky-header" data-sticky-options="{'mobile': true}">
                    <div class="toolbox-left">
                        <a href="#" class="sidebar-toggle">
                            <!-- SVG icon here -->
                            <span>Filter</span>
                        </a>
                        <div class="toolbox-item toolbox-sort">
                            <label>Sort By:</label>
                            <div class="select-custom">
                                <select name="orderby" class="form-control">
                                    <option value="menu_order" selected="selected">Default sorting</option>
                                    <option value="popularity">Sort by popularity</option>
                                    <option value="rating">Sort by average rating</option>
                                    <option value="date">Sort by newness</option>
                                    <option value="price">Sort by price: low to high</option>
                                    <option value="price-desc">Sort by price: high to low</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </nav>

                <div class="row">
                    <?php if (empty($vouchers)): ?>
                        <p>No vouchers found.</p>
                    <?php else: ?>
                        <?php foreach ($vouchers as $v): ?>
                            <?php
                            $brand = htmlspecialchars($v['BrandName'] ?? 'N/A');
                            $discount = htmlspecialchars($v['Discount'] ?? '0');
                            $description = htmlspecialchars($v['Description'] ?? '0');
                            $BrandCode = htmlspecialchars($v['BrandCode'] ?? '0');
                            $image = '';

                            if (!empty($v['Images']) && is_string($v['Images'])) {
                                $imgData = json_decode(str_replace("'", '"', $v['Images']), true);
                                $image = $imgData['thumbnail'] ?? '';
                            }
                            ?>
                            <div class='col-6 col-sm-3'>
                                <div class='product-default appear-animate' data-animation-name='fadeInRightShorter'>
                                    <figure>
                                        <a href='card.php?brand=<?php echo $BrandCode;?>'>
                                            <img src='<?= $image ?>' width='280' height='280' alt='product'>
                                            <img src='<?= $image ?>' width='280' height='280' alt='product'>
                                        </a>
                                        <div class='label-group'>
                                            <div class='product-label label-hot'>HOT</div>
                                            <div class='product-label label-sale'>-<?php echo $discount;?>%</div>
                                        </div>
                                    </figure>
                                    <div class='product-details'>
                                        <div class='category-list'>
                                            <a href='#' class='product-category'><?php echo $brand; ?></a>
                                        </div>
                                        <h3 class='product-title'>
                                            <a href='#'><?php echo $description; ?></a>
                                        </h3>
                                        <div class='product-action'>
                                            <a href='product.html' class='btn-icon btn-add-cart'><i class='fa fa-arrow-right'></i><span>Buy Now</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="mb-4"></div>
</main>

<?php include "footer.php"; ?>