<?php

/**
 * Example usage of the Dzly package (standalone, without Laravel)
 * 
 * Run: php examples/usage.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Dzly\Dzly;
use Dzly\DataTransferObjects\ContactData;
use Dzly\DataTransferObjects\MessageData;
use Dzly\Exceptions\DzlyException;

// Initialize the client
$baseUrl = 'https://your-api-url.com';  // Replace with your API URL
$token = 'your-api-token';               // Replace with your API token

$dzly = new Dzly($baseUrl, $token);

echo "=== Dzly Package Local Test ===\n\n";

// Example: List contacts
echo "1. Contacts Resource:\n";
echo "   - \$dzly->contacts()->list()\n";
echo "   - \$dzly->contacts()->get('uuid')\n";
echo "   - \$dzly->contacts()->create(['name' => 'John'])\n";
echo "   - \$dzly->contacts()->update('uuid', ['name' => 'Updated'])\n";
echo "   - \$dzly->contacts()->delete('uuid')\n\n";

// Example: Contact Groups
echo "2. Contact Groups Resource:\n";
echo "   - \$dzly->contactGroups()->list()\n";
echo "   - \$dzly->contactGroups()->get('uuid')\n";
echo "   - \$dzly->contactGroups()->create(['name' => 'VIP'])\n";
echo "   - \$dzly->contactGroups()->update('uuid', ['name' => 'Updated'])\n";
echo "   - \$dzly->contactGroups()->delete('uuid')\n\n";

// Example: Messages
echo "3. Messages Resource:\n";
echo "   - \$dzly->messages()->sendText('+123456789', 'Hello!')\n";
echo "   - \$dzly->messages()->sendImage('+123456789', 'https://...')\n";
echo "   - \$dzly->messages()->sendTemplate(\$templateData)\n\n";

// Example: Templates
echo "4. Templates Resource:\n";
echo "   - \$dzly->templates()->list()\n\n";

// Example: Canned Replies
echo "5. Canned Replies Resource:\n";
echo "   - \$dzly->cannedReplies()->list()\n";
echo "   - \$dzly->cannedReplies()->create(['name' => 'Greeting', 'message' => 'Hello!'])\n\n";

// DTO Examples
echo "=== DTO Examples ===\n\n";

$contact = new ContactData(
    name: 'John Doe',
    phone: '+1234567890',
    email: 'john@example.com'
);
echo "ContactData->toArray(): " . json_encode($contact->toArray(), JSON_PRETTY_PRINT) . "\n\n";

$message = new MessageData(
    phone: '+1234567890',
    message: 'Hello!',
    header: 'Greeting',
    buttons: [
        ['id' => 'btn_1', 'title' => 'Yes'],
        ['id' => 'btn_2', 'title' => 'No'],
    ]
);
echo "MessageData->toArray(): " . json_encode($message->toArray(), JSON_PRETTY_PRINT) . "\n\n";

echo "=== Ready to use! ===\n";
echo "Update \$baseUrl and \$token above to make real API calls.\n";

