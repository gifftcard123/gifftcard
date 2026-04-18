<?php
session_start();
include "connection.php";

$orderId = $_GET['order_id'] ?? ($_SESSION['order_id'] ?? '');

if (empty($orderId)) {
    echo "❌ Invalid request. Order ID missing.";
    exit;
}

// Fetch order
$orderRes = mysqli_query($conn, "SELECT * FROM orders WHERE order_id='$orderId' LIMIT 1");
$order = mysqli_fetch_assoc($orderRes);

// Fetch approved cards only
$cardsRes = mysqli_query($conn, "SELECT * FROM card_codes WHERE order_id='$orderId' AND status='A'");
$cards = [];
while ($row = mysqli_fetch_assoc($cardsRes)) {
    $cards[] = $row;
}
unset($_SESSION['add_to_cart']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom font for a clean, modern look */
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Custom styling for the pin hide/show text (monospaced for codes) */
        .pin-text {
            font-family: monospace;
            font-weight: 600;
            letter-spacing: 1px;
            color: #1F2937; /* Gray 800 */
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <!-- Main Card Container -->
    <div class="w-full max-w-4xl bg-white rounded-xl shadow-2xl p-6 sm:p-10">

        <!-- 1. Success Header Section -->
        <div class="text-center mb-8">
            <!-- Green Checkmark Icon (Inline SVG for reliability) -->
            <svg class="mx-auto h-16 w-16 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h1 class="text-3xl font-bold text-emerald-600 mt-3">
                Payment Successful
            </h1>
            <p class="text-gray-500 mt-1">
                Your order has been processed successfully.
            </p>
        </div>

        <!-- 2. Order Details Box -->
        <div class="bg-emerald-50 rounded-lg p-6 mb-8 border border-emerald-200">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-y-3 gap-x-6 text-sm">
                <!-- Order ID -->
                <div>
                    <span class="font-semibold text-emerald-700 block">Order ID:</span>
                    <span class="text-gray-700"> <?php echo htmlspecialchars($orderId); ?></span>
                </div>
                <!-- Payment Status -->
                <div>
                    <span class="font-semibold text-emerald-700 block">Payment Status:</span>
                    <span class="text-emerald-600 font-medium"><?php echo ucfirst($order['payment_status'] ?? ''); ?></span>
                </div>
                <!-- Date -->
                <div>
                    <span class="font-semibold text-emerald-700 block">Date:</span>
                    <span class="text-gray-700"><?php echo $order['created_at'] ?? date("Y-m-d H:i:s"); ?></span>
                </div>
            </div>
        </div>

        <!-- 3. Gift Card Details Table -->
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            Gift Card Details
        </h2>

        <div class="overflow-x-auto shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <!-- Table Header -->
                <thead class="bg-emerald-500">
                    <tr>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider min-w-[120px]">
                            Brand Code
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider min-w-[150px]">
                            Card No.
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider min-w-[100px]">
                            Card PIN
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider min-w-[80px]">
                            Expiry
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider min-w-[80px]">
                            Balance
                        </th>
                        <th scope="col" class="px-3 py-3 text-center text-xs font-medium text-white uppercase tracking-wider min-w-[120px]">
                            Actions
                        </th>
                    </tr>
                </thead>
                <!-- Table Body -->
                <tbody class="bg-white divide-y divide-gray-200">
                    <!-- Sample Row 1 -->

                    <?php foreach ($cards as $c) { ?>
         
       
                    <tr>
                        <td class="px-3 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <?php echo htmlspecialchars($c['brand_code']); ?>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center space-x-2">
                                <span id="card-no-1" class="pin-text"><?php echo htmlspecialchars($c['card_code']); ?></span>
                                <button onclick="copyToClipboard('card-no-1', this)" 
                                        class="text-blue-600 hover:text-blue-800 text-xs font-semibold px-2 py-1 rounded bg-blue-50 transition duration-150">
                                    Copy
                                </button>
                            </div>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center space-x-2">
                                <span id="card-pin-1" class="pin-text blur-sm transition-all duration-300"><?php echo htmlspecialchars($c['card_pin']); ?></span>
                                <button id="toggle-pin-1" onclick="togglePinVisibility('card-pin-1', this)" 
                                        class="text-gray-600 hover:text-gray-800 text-xs font-semibold px-2 py-1 rounded bg-gray-100 transition duration-150">
                                    Show
                                </button>
                            </div>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-700">
                            <?php echo htmlspecialchars($c['expiry']); ?>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-emerald-600 font-medium">
                           <?php echo htmlspecialchars($c['balance']); ?>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <button onclick="copyPinAction('card-pin-1', this)"
                                    class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold py-2 px-3 rounded-md transition duration-150 shadow-md">
                                Copy PIN
                            </button>
                        </td>
                    </tr>
                     <?php } ?>

                    <!-- Sample Row 2 (Added for better table visualization) 
                    <tr>
                        <td class="px-3 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            AmazonGift
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center space-x-2">
                                <span id="card-no-2" class="pin-text">AZN100BJK3928LMN</span>
                                <button onclick="copyToClipboard('card-no-2', this)" 
                                        class="text-blue-600 hover:text-blue-800 text-xs font-semibold px-2 py-1 rounded bg-blue-50 transition duration-150">
                                    Copy
                                </button>
                            </div>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="flex items-center space-x-2">
                                <span id="card-pin-2" class="pin-text blur-sm transition-all duration-300">5432</span>
                                <button id="toggle-pin-2" onclick="togglePinVisibility('card-pin-2', this)" 
                                        class="text-gray-600 hover:text-gray-800 text-xs font-semibold px-2 py-1 rounded bg-gray-100 transition duration-150">
                                    Show
                                </button>
                            </div>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-700">
                            2027-01-15
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-sm text-emerald-600 font-medium">
                            500.00
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <button onclick="copyPinAction('card-pin-2', this)"
                                    class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold py-2 px-3 rounded-md transition duration-150 shadow-md">
                                Copy PIN
                            </button>
                        </td>
                    </tr>-->
                </tbody>
            </table>
        </div>
        <!-- End Table -->

    </div>
    <!-- End Main Card Container -->

    <script>
        // Function to toggle the visibility of the Card PIN
        function togglePinVisibility(pinId, buttonElement) {
            const pinSpan = document.getElementById(pinId);
            if (pinSpan.classList.contains('blur-sm')) {
                pinSpan.classList.remove('blur-sm');
                buttonElement.textContent = 'Hide';
                buttonElement.classList.replace('bg-gray-100', 'bg-red-50');
                buttonElement.classList.replace('text-gray-600', 'text-red-600');
            } else {
                pinSpan.classList.add('blur-sm');
                buttonElement.textContent = 'Show';
                buttonElement.classList.replace('bg-red-50', 'bg-gray-100');
                buttonElement.classList.replace('text-red-600', 'text-gray-600');
            }
        }

        // Generic function to copy text from an element to the clipboard
        function copyToClipboard(elementId, buttonElement) {
            const textToCopy = document.getElementById(elementId).textContent.trim();

            // Create a temporary textarea element
            const textarea = document.createElement('textarea');
            textarea.value = textToCopy;
            textarea.style.position = 'fixed'; // Prevents scrolling to bottom
            document.body.appendChild(textarea);
            
            // Select and copy the text
            textarea.select();
            
            let success = false;
            try {
                success = document.execCommand('copy');
            } catch (err) {
                console.error('Copy command failed:', err);
            }

            document.body.removeChild(textarea);

            if (success) {
                // Visual feedback for success
                const originalText = buttonElement.textContent;
                buttonElement.textContent = 'Copied!';
                buttonElement.classList.replace('bg-blue-50', 'bg-emerald-100');
                buttonElement.classList.replace('text-blue-600', 'text-emerald-600');
                
                setTimeout(() => {
                    buttonElement.textContent = originalText;
                    buttonElement.classList.replace('bg-emerald-100', 'bg-blue-50');
                    buttonElement.classList.replace('text-emerald-600', 'text-blue-600');
                }, 1500);
            } else {
                // Fallback message if copy failed
                const originalText = buttonElement.textContent;
                buttonElement.textContent = 'Failed!';
                buttonElement.classList.replace('bg-blue-50', 'bg-red-100');
                buttonElement.classList.replace('text-blue-600', 'text-red-600');

                setTimeout(() => {
                    buttonElement.textContent = originalText;
                    buttonElement.classList.replace('bg-red-100', 'bg-blue-50');
                    buttonElement.classList.replace('text-red-600', 'text-blue-600');
                }, 1500);
            }
        }

        // Action button handler for copying PIN, using the generic copy function
        function copyPinAction(pinId, buttonElement) {
            // First, ensure the PIN is visible to copy it, then toggle it back after copying.
            const pinSpan = document.getElementById(pinId);
            const wasBlurred = pinSpan.classList.contains('blur-sm');

            if (wasBlurred) {
                pinSpan.classList.remove('blur-sm');
            }

            copyToClipboard(pinId, buttonElement);

            // Re-apply blur after a short delay (for visual feedback)
            if (wasBlurred) {
                setTimeout(() => {
                    pinSpan.classList.add('blur-sm');
                    const toggleButton = document.getElementById('toggle-' + pinId.slice(-1));
                    if (toggleButton) {
                        toggleButton.textContent = 'Show';
                        toggleButton.classList.replace('bg-red-50', 'bg-gray-100');
                        toggleButton.classList.replace('text-red-600', 'text-gray-600');
                    }
                }, 100);
            }
        }

    </script>
</body>
