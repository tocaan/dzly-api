<?php

/**
 * Dzly Package - Usage Examples
 * 
 * Run: php examples/usage.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Dzly\Dzly;
use Dzly\DataTransferObjects\ContactData;
use Dzly\DataTransferObjects\CannedReplyData;

// ============================================
// Configuration
// ============================================

$baseUrl = 'https://app.dzly.ai';
$token = 'y04usVGRnscFyY9QyIRddIO9VRocCpSK1wevD7P8gS';

$dzly = new Dzly($baseUrl, $token);

echo "=== Dzly Package Examples ===\n\n";

// ============================================
// LIST CONTACTS
// ============================================

echo "1. List Contacts:\n";

$response = $dzly->contacts()->list(['page' => 1, 'per_page' => 10]);

if ($response->successful()) {
    echo "   Total: " . $response->total() . "\n";
    echo "   Page: " . $response->currentPage() . "/" . $response->lastPage() . "\n";
    
    foreach ($response->data() as $contact) {
        echo "   - " . ($contact['full_name'] ?? 'N/A') . "\n";
    }
} else {
    echo "   Error: " . $response->message() . "\n";
    
    if ($response->hasErrors()) {
        foreach ($response->errors() as $field => $messages) {
            foreach ((array) $messages as $msg) {
                echo "   - {$field}: {$msg}\n";
            }
        }
    }
}

// ============================================
// CREATE CONTACT
// ============================================

echo "\n2. Create Contact:\n";

$response = $dzly->contacts()->create([
    'first_name' => 'John',
    'last_name' => 'Doe',
    'email' => 'john@example.com',
    'phone' => '+1234567890',
]);

if ($response->successful()) {
    echo "   Created: " . $response->id() . "\n";
    echo "   Message: " . $response->message() . "\n";
} else {
    echo "   Error: " . $response->message() . "\n";
    
    // Show validation errors
    if ($response->hasErrors()) {
        foreach ($response->errors() as $field => $messages) {
            foreach ((array) $messages as $msg) {
                echo "   - {$field}: {$msg}\n";
            }
        }
    }
}

// ============================================
// CREATE WITH DTO
// ============================================

echo "\n3. Create Contact with DTO:\n";

$response = $dzly->contacts()->create(new ContactData(
    firstName: 'Jane',
    lastName: 'Smith',
    email: 'jane@example.com',
    phone: '+0987654321',
));

if ($response->successful()) {
    echo "   Created: " . $response->id() . "\n";
} else {
    echo "   Error: " . $response->message() . "\n";
}

// ============================================
// SEND MESSAGE
// ============================================

echo "\n4. Send Message:\n";

$response = $dzly->messages()->sendText('+1234567890', 'Hello from Dzly!');

if ($response->successful()) {
    echo "   Sent: " . $response->message() . "\n";
} else {
    echo "   Error: " . $response->message() . "\n";
}

// ============================================
// CREATE CANNED REPLY
// ============================================

echo "\n5. Create Canned Reply:\n";

$response = $dzly->cannedReplies()->create([
    'name' => 'About Us',
    'trigger' => 'what do you do?',
    'match_criteria' => 'contains',
    'response_type' => 'text',
    'response' => 'We sell shoes and clothes',
]);

if ($response->successful()) {
    echo "   Created: " . $response->id() . "\n";
} else {
    echo "   Error: " . $response->message() . "\n";
}

echo "\n=== Response Methods ===\n\n";

echo "Status:\n";
echo "  \$response->statusCode()     // HTTP status code\n";
echo "  \$response->message()        // Response message\n";
echo "  \$response->successful()     // true if 2xx\n";
echo "  \$response->failed()         // true if error\n\n";

echo "Data:\n";
echo "  \$response->data()           // Data array\n";
echo "  \$response->id()             // Resource ID/UUID\n";
echo "  \$response->get('key')       // Get specific field\n";
echo "  \$response->toArray()        // Raw response\n\n";

echo "Errors:\n";
echo "  \$response->errors()         // All errors\n";
echo "  \$response->hasErrors()      // Has errors?\n";
echo "  \$response->getFieldErrors('phone')   // Field errors\n";
echo "  \$response->getFirstError('phone')    // First error\n\n";

echo "Pagination:\n";
echo "  \$response->total()          // Total items\n";
echo "  \$response->currentPage()    // Current page\n";
echo "  \$response->lastPage()       // Last page\n";
echo "  \$response->hasMorePages()   // Has more?\n";
echo "  \$response->nextPageUrl()    // Next URL\n";
