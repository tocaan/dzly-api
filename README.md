# Dzly API SDK for PHP

<p align="center">
  <a href="https://packagist.org/packages/dzly/dzly-api"><img src="https://img.shields.io/packagist/v/dzly/dzly-api.svg?style=flat-square" alt="Latest Version"></a>
  <a href="https://packagist.org/packages/dzly/dzly-api"><img src="https://img.shields.io/packagist/dt/dzly/dzly-api.svg?style=flat-square" alt="Total Downloads"></a>
  <a href="https://github.com/dzly/dzly-package/actions"><img src="https://img.shields.io/github/actions/workflow/status/dzly/dzly-package/tests.yml?branch=main&style=flat-square" alt="Build Status"></a>
  <a href="LICENSE"><img src="https://img.shields.io/packagist/l/dzly/dzly-api.svg?style=flat-square" alt="License"></a>
</p>

A modern, type-safe PHP SDK for the Dzly WhatsApp Business API. Build powerful messaging integrations with clean, expressive syntax.

## ✨ Features

| Feature | Description |
|---------|-------------|
| **Contacts** | Create and manage your contact database |
| **Contact Groups** | Organize contacts into groups |
| **Messaging** | Send text and media messages |
| **Templates** | Use pre-approved WhatsApp templates |
| **Canned Replies** | Automate responses with triggers |
| **Type Safety** | Full DTO support for all operations |
| **Error Handling** | Structured `ApiResponse` for all requests |
| **Laravel Ready** | Service provider, facade, and config included |

## 📋 Requirements

- PHP 8.1+
- Laravel 10.x / 11.x (optional)
- Guzzle HTTP 7.x

## 📦 Installation

```bash
composer require dzly/dzly-api
```

### Laravel Setup

Publish the configuration:

```bash
php artisan vendor:publish --tag=dzly-config
```

Add credentials to `.env`:

```env
DZLY_BASE_URL=https://app.dzly.ai
DZLY_API_TOKEN=your-bearer-token
```

## 🚀 Quick Start

### Standalone PHP

```php
use Dzly\Dzly;

$dzly = new Dzly('https://app.dzly.ai', 'your-token');

// List contacts
$response = $dzly->contacts()->list();

if ($response->successful()) {
    foreach ($response->data() as $contact) {
        echo $contact['full_name'] . "\n";
    }
}

// Send a message
$response = $dzly->messages()->send([
    'phone' => '+1234567890',
    'message' => 'Hello from Dzly!',
]);
```

### Laravel Facade

```php
use Dzly\Facades\Dzly;

$response = Dzly::contacts()->list();
```

### Dependency Injection

```php
use Dzly\Dzly;

class ContactController
{
    public function __construct(private Dzly $dzly) {}

    public function index()
    {
        return $this->dzly->contacts()->list()->data();
    }
}
```

---

## 📖 API Reference

### ApiResponse

All API calls return an `ApiResponse` object with consistent methods:

```php
$response = $dzly->contacts()->list();

// Status
$response->successful();     // true if 2xx
$response->failed();         // true if error
$response->statusCode();     // HTTP status code
$response->message();        // Response message

// Data Access
$response->data();           // Array of items
$response->id();             // Resource ID (for create/update)
$response->get('key');       // Get specific field
$response->toArray();        // Raw response array

// Pagination
$response->total();          // Total items
$response->currentPage();    // Current page number
$response->lastPage();       // Last page number
$response->perPage();        // Items per page
$response->hasMorePages();   // Has more pages?
$response->nextPageUrl();    // Next page URL
$response->previousPageUrl(); // Previous page URL

// Collection
$response->isEmpty();        // No data?
$response->isNotEmpty();     // Has data?
$response->count();          // Number of items

// Errors
$response->hasErrors();              // Has validation errors?
$response->errors();                 // All errors array
$response->getFieldErrors('phone');  // Errors for specific field
$response->getFirstError('phone');   // First error for field
```

---

## 👥 Contacts

### List Contacts

```php
$response = $dzly->contacts()->list();

// With pagination
$response = $dzly->contacts()->list([
    'page' => 1,
    'per_page' => 25,
]);

foreach ($response->data() as $contact) {
    echo $contact['first_name'] . ' ' . $contact['last_name'];
}
```

### Create Contact

```php
// Using array
$response = $dzly->contacts()->create([
    'first_name' => 'John',
    'last_name' => 'Doe',
    'email' => 'john@example.com',
    'phone' => '+1234567890',
]);

if ($response->successful()) {
    echo "Created contact: " . $response->id();
}

// Using DTO
use Dzly\DataTransferObjects\ContactData;

$response = $dzly->contacts()->create(new ContactData(
    firstName: 'John',
    lastName: 'Doe',
    email: 'john@example.com',
    phone: '+1234567890',
));
```

### Delete Contact

```php
$response = $dzly->contacts()->delete('contact-uuid');

if ($response->successful()) {
    echo $response->message(); // "Contact deleted successfully"
}
```

---

## 📁 Contact Groups

### List Groups

```php
$response = $dzly->contactGroups()->list();
```

### Create Group

```php
// Using array
$response = $dzly->contactGroups()->create([
    'name' => 'VIP Customers',
]);

// Using DTO
use Dzly\DataTransferObjects\ContactGroupData;

$response = $dzly->contactGroups()->create(new ContactGroupData(
    name: 'VIP Customers',
));
```

### Update Group

```php
$response = $dzly->contactGroups()->update('group-uuid', [
    'name' => 'Premium Customers',
]);
```

### Delete Group

```php
$response = $dzly->contactGroups()->delete('group-uuid');
```

---

## 💬 Messages

### Send Text Message

```php
// Using array
$response = $dzly->messages()->send([
    'phone' => '+1234567890',
    'message' => 'Hello, how are you?',
]);

// Using DTO
use Dzly\DataTransferObjects\MessageData;

$response = $dzly->messages()->send(new MessageData(
    phone: '+1234567890',
    message: 'Hello, how are you?',
));
```

### Send Media Message

```php
// Using array
$response = $dzly->messages()->sendMedia([
    'phone' => '+1234567890',
    'media_type' => 'image',
    'media_url' => 'https://example.com/photo.jpg',
    'caption' => 'Check this out!',
    'file_name' => 'photo.jpg',
]);

// Using DTO
use Dzly\DataTransferObjects\MediaMessageData;

$response = $dzly->messages()->sendMedia(new MediaMessageData(
    phone: '+1234567890',
    mediaType: 'image',
    mediaUrl: 'https://example.com/photo.jpg',
    caption: 'Check this out!',
    fileName: 'photo.jpg',
));
```

### Media Helper Methods

```php
// Image
$dzly->messages()->sendImage('+1234567890', 'https://example.com/photo.jpg', 'Caption');

// Video
$dzly->messages()->sendVideo('+1234567890', 'https://example.com/video.mp4', 'Caption');

// Document
$dzly->messages()->sendDocument('+1234567890', 'https://example.com/doc.pdf', 'Invoice', 'invoice.pdf');

// Audio
$dzly->messages()->sendAudio('+1234567890', 'https://example.com/audio.mp3', 'audio.mp3');
```

### Send Template Message

```php
// Simple template
$dzly->messages()->sendTemplateByName(
    phone: '+1234567890',
    templateName: 'welcome_message',
    languageCode: 'en',
);

// With components
$components = [
    [
        'type' => 'body',
        'parameters' => [
            ['type' => 'text', 'text' => 'John Doe'],
        ],
    ],
];

$dzly->messages()->sendTemplateByName(
    phone: '+1234567890',
    templateName: 'order_confirmation',
    languageCode: 'en',
    components: $components,
);
```

---

## 📋 Templates

### List Templates

```php
$response = $dzly->templates()->list();

foreach ($response->data() as $template) {
    echo $template['name'] . ' - ' . $template['status'];
}
```

---

## 🤖 Canned Replies

### List Canned Replies

```php
$response = $dzly->cannedReplies()->list();
```

### Create Canned Reply

```php
// Using array
$response = $dzly->cannedReplies()->create([
    'name' => 'About Us',
    'trigger' => 'what do you do?',
    'match_criteria' => 'contains',
    'response_type' => 'text',
    'response' => 'We sell shoes and clothes',
]);

// Using DTO
use Dzly\DataTransferObjects\CannedReplyData;

$response = $dzly->cannedReplies()->create(new CannedReplyData(
    name: 'About Us',
    trigger: 'what do you do?',
    matchCriteria: 'contains',
    responseType: 'text',
    response: 'We sell shoes and clothes',
));
```

### Update Canned Reply

```php
$response = $dzly->cannedReplies()->update('reply-uuid', [
    'response' => 'Updated response text',
]);
```

### Delete Canned Reply

```php
$response = $dzly->cannedReplies()->delete('reply-uuid');
```

---

## ⚠️ Error Handling

The SDK returns `ApiResponse` for all requests, including errors:

```php
$response = $dzly->contacts()->create([
    'phone' => 'invalid-phone',
]);

if ($response->failed()) {
    echo "Error: " . $response->message();
    echo "Status: " . $response->statusCode();

    // Validation errors
    if ($response->hasErrors()) {
        foreach ($response->errors() as $field => $messages) {
            echo "$field: " . implode(', ', $messages);
        }
    }

    // Get specific field error
    $phoneError = $response->getFirstError('phone');
}
```

### Status Codes

| Code | Description |
|------|-------------|
| 200 | Success |
| 400 | Validation Error |
| 401 | Authentication Error |
| 404 | Not Found |
| 500 | Server Error |

---

## 🧪 Testing

Run the test suite:

```bash
composer test
```

Or directly with PHPUnit:

```bash
./vendor/bin/phpunit
```

### Mocking in Tests

```php
use Dzly\Contracts\HttpClientInterface;
use Dzly\Http\ApiResponse;
use Dzly\Dzly;
use Mockery;

$mockClient = Mockery::mock(HttpClientInterface::class);
$mockClient->shouldReceive('get')
    ->with('/api/contacts', [])
    ->andReturn(ApiResponse::success([
        'data' => [['id' => 1, 'first_name' => 'John']],
        'meta' => ['total' => 1],
    ]));

$dzly = Dzly::withClient($mockClient);
$response = $dzly->contacts()->list();
```

---

## 📄 License

The MIT License (MIT). See [LICENSE](LICENSE) for details.

---

<p align="center">
  Made with ❤️ by <a href="https://dzly.ai">Dzly</a>
</p>
