# Dzly API Package for Laravel

A clean, well-structured Laravel package for integrating with the Dzly API. Manage contacts, contact groups, and send messages (text, media, templates) with ease.

## Features

- 📇 **Contacts Management** - Full CRUD operations for contacts
- 👥 **Contact Groups** - Organize contacts into groups
- 💬 **Messaging** - Send text, media, and template messages
- 📋 **Templates** - List available message templates
- 🤖 **Canned Replies** - Manage automated/quick replies
- 🔒 **Type Safety** - DTOs for request/response data
- 🧪 **Fully Tested** - Comprehensive unit test coverage
- 🎯 **SOLID Principles** - Clean, maintainable architecture

## Requirements

- PHP 8.1 or higher
- Laravel 10.x or 11.x
- Guzzle HTTP Client 7.x

## Installation

Install the package via Composer:

```bash
composer require dzly/dzly-api
```

## Configuration

### 1. Publish the configuration file (optional):

```bash
php artisan vendor:publish --tag=dzly-config
```

### 2. Add your API credentials to `.env`:

```env
DZLY_BASE_URL=https://your-api-url.com
DZLY_API_TOKEN=your-bearer-token-here
```

## Usage

### Using the Facade

```php
use Dzly\Facades\Dzly;

// Get all contacts
$contacts = Dzly::contacts()->list();

// Send a message
Dzly::messages()->sendText('+1234567890', 'Hello!');
```

### Using Dependency Injection

```php
use Dzly\Dzly;

class MyController
{
    public function __construct(private Dzly $dzly)
    {
    }

    public function index()
    {
        return $this->dzly->contacts()->list();
    }
}
```

### Standalone Usage (Without Laravel)

```php
use Dzly\Dzly;

$dzly = new Dzly('https://api.example.com', 'your-token');
$contacts = $dzly->contacts()->list();
```

---

## Contacts

### List All Contacts

```php
use Dzly\Facades\Dzly;

// Get all contacts
$contacts = Dzly::contacts()->list();

// With pagination/filters
$contacts = Dzly::contacts()->list([
    'page' => 1,
    'per_page' => 25,
]);
```

### Get a Single Contact

```php
$contact = Dzly::contacts()->get('contact-uuid');
```

### Create a Contact

```php
// Using an array
$contact = Dzly::contacts()->create([
    'name' => 'John Doe',
    'phone' => '+1234567890',
    'email' => 'john@example.com',
]);

// Using a DTO
use Dzly\DataTransferObjects\ContactData;

$contactData = new ContactData(
    name: 'John Doe',
    phone: '+1234567890',
    email: 'john@example.com',
    company: 'ACME Inc',
);

$contact = Dzly::contacts()->create($contactData);
```

### Update a Contact

```php
// Using an array
$contact = Dzly::contacts()->update('contact-uuid', [
    'name' => 'John Updated',
]);

// Using a DTO
use Dzly\DataTransferObjects\ContactData;

$contactData = new ContactData(name: 'John Updated');
$contact = Dzly::contacts()->update('contact-uuid', $contactData);
```

### Delete a Contact

```php
$result = Dzly::contacts()->delete('contact-uuid');
```

---

## Contact Groups

### List All Contact Groups

```php
use Dzly\Facades\Dzly;

$groups = Dzly::contactGroups()->list();
```

### Get a Single Contact Group

```php
$group = Dzly::contactGroups()->get('group-uuid');
```

### Create a Contact Group

```php
// Using an array
$group = Dzly::contactGroups()->create([
    'name' => 'VIP Customers',
    'description' => 'Our most valued customers',
]);

// Using a DTO
use Dzly\DataTransferObjects\ContactGroupData;

$groupData = new ContactGroupData(
    name: 'VIP Customers',
    description: 'Our most valued customers',
);

$group = Dzly::contactGroups()->create($groupData);
```

### Update a Contact Group

```php
$group = Dzly::contactGroups()->update('group-uuid', [
    'name' => 'Premium Customers',
]);
```

### Delete a Contact Group

```php
$result = Dzly::contactGroups()->delete('group-uuid');
```

---

## Messages

### Send a Text Message

```php
use Dzly\Facades\Dzly;

// Simple text message
Dzly::messages()->sendText('+1234567890', 'Hello, how are you?');

// With header and footer
Dzly::messages()->sendText(
    phone: '+1234567890',
    message: 'Hello, how are you?',
    header: 'Greeting',
    footer: 'Sent via Dzly',
);

// Using a DTO for full control
use Dzly\DataTransferObjects\MessageData;

$message = new MessageData(
    phone: '+1234567890',
    message: 'How are you feeling today?',
    header: 'Health Check',
    footer: 'Reply with a button below',
    buttons: [
        ['id' => 'btn_fine', 'title' => 'Fine'],
        ['id' => 'btn_not_well', 'title' => 'Not well'],
    ],
);

Dzly::messages()->send($message);
```

### Send Media Messages

```php
// Send an image
Dzly::messages()->sendImage(
    phone: '+1234567890',
    imageUrl: 'https://example.com/photo.jpg',
    caption: 'Check out this photo!',
);

// Send a video
Dzly::messages()->sendVideo(
    phone: '+1234567890',
    videoUrl: 'https://example.com/video.mp4',
    caption: 'Watch this video!',
);

// Send a document
Dzly::messages()->sendDocument(
    phone: '+1234567890',
    documentUrl: 'https://example.com/invoice.pdf',
    caption: 'Your invoice',
    fileName: 'invoice-2024.pdf',
);

// Send audio
Dzly::messages()->sendAudio(
    phone: '+1234567890',
    audioUrl: 'https://example.com/audio.mp3',
    fileName: 'podcast-episode.mp3',
);

// Using a DTO for custom media types
use Dzly\DataTransferObjects\MediaMessageData;

$media = new MediaMessageData(
    phone: '+1234567890',
    mediaType: 'image',
    mediaUrl: 'https://example.com/image.jpg',
    caption: 'Beautiful sunset',
    fileName: 'sunset.jpg',
);

Dzly::messages()->sendMedia($media);
```

### Send Template Messages

```php
// Simple template
Dzly::messages()->sendTemplateByName(
    phone: '+1234567890',
    templateName: 'welcome_message',
    languageCode: 'en',
);

// Template with components
$components = [
    [
        'type' => 'header',
        'parameters' => [
            [
                'type' => 'image',
                'image' => ['link' => 'https://example.com/header.jpg'],
            ],
        ],
    ],
    [
        'type' => 'body',
        'parameters' => [
            ['type' => 'text', 'text' => 'John Doe'],
            [
                'type' => 'date_time',
                'date_time' => ['fallback_value' => 'December 25, 2024'],
            ],
        ],
    ],
    [
        'type' => 'button',
        'sub_type' => 'quick_reply',
        'index' => '0',
        'parameters' => [
            ['type' => 'payload', 'payload' => 'CONFIRM_ORDER'],
        ],
    ],
];

Dzly::messages()->sendTemplateByName(
    phone: '+1234567890',
    templateName: 'order_confirmation',
    languageCode: 'en',
    components: $components,
);

// Using a DTO
use Dzly\DataTransferObjects\TemplateMessageData;

$template = TemplateMessageData::create(
    phone: '+1234567890',
    templateName: 'car_insurance',
    languageCode: 'en',
    components: $components,
);

Dzly::messages()->sendTemplate($template);
```

---

## Templates

### List All Templates

```php
use Dzly\Facades\Dzly;

// Get all templates
$templates = Dzly::templates()->list();

// With pagination/filters
$templates = Dzly::templates()->list([
    'page' => 1,
    'per_page' => 25,
    'status' => 'approved',
]);
```

---

## Canned Replies (Automated Replies)

### List All Canned Replies

```php
use Dzly\Facades\Dzly;

$replies = Dzly::cannedReplies()->list();
```

### Get a Single Canned Reply

```php
$reply = Dzly::cannedReplies()->get('reply-uuid');
```

### Create a Canned Reply

```php
// Using an array
$reply = Dzly::cannedReplies()->create([
    'name' => 'Greeting',
    'shortcut' => '/greet',
    'message' => 'Hello! How can I help you today?',
]);

// Using a DTO
use Dzly\DataTransferObjects\CannedReplyData;

$replyData = new CannedReplyData(
    name: 'Thank You',
    shortcut: '/thanks',
    message: 'Thank you for contacting us!',
);

$reply = Dzly::cannedReplies()->create($replyData);
```

### Update a Canned Reply

```php
// Using an array
$reply = Dzly::cannedReplies()->update('reply-uuid', [
    'message' => 'Updated greeting message',
]);

// Using a DTO
use Dzly\DataTransferObjects\CannedReplyData;

$replyData = new CannedReplyData(message: 'New message content');
$reply = Dzly::cannedReplies()->update('reply-uuid', $replyData);
```

### Delete a Canned Reply

```php
$result = Dzly::cannedReplies()->delete('reply-uuid');
```

---

## Error Handling

The package throws specific exceptions for different error scenarios:

```php
use Dzly\Exceptions\AuthenticationException;
use Dzly\Exceptions\NotFoundException;
use Dzly\Exceptions\ValidationException;
use Dzly\Exceptions\DzlyException;

try {
    Dzly::contacts()->get('non-existent-uuid');
} catch (AuthenticationException $e) {
    // Invalid API token (401)
    Log::error('Authentication failed: ' . $e->getMessage());
} catch (NotFoundException $e) {
    // Resource not found (404)
    Log::warning('Contact not found');
} catch (ValidationException $e) {
    // Validation errors (422)
    $errors = $e->getErrors();
    Log::warning('Validation failed', $errors);
} catch (DzlyException $e) {
    // Other API errors
    $responseData = $e->getResponseData();
    Log::error('API error: ' . $e->getMessage());
}
```

---

## Testing

Run the test suite:

```bash
composer test
```

Or with PHPUnit directly:

```bash
./vendor/bin/phpunit
```

### Using Mock Client in Tests

```php
use Dzly\Contracts\HttpClientInterface;
use Dzly\Dzly;
use Mockery;

$mockClient = Mockery::mock(HttpClientInterface::class);
$mockClient->shouldReceive('get')
    ->with('/api/contacts', [])
    ->andReturn(['data' => [...]]);

$dzly = Dzly::withClient($mockClient);
$contacts = $dzly->contacts()->list();
```

---

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.

