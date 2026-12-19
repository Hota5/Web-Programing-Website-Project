<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../rest/services/Contact_messagesService.php';

class ContactServiceTest extends TestCase
{
    private $dao;
    private $service;

    protected function setUp(): void
    {
        $this->dao = $this->createMock(Contact_messagesDao::class);
        $this->service = new Contact_messagesService($this->dao);
    }

    public static function messages(): array
    {
        return [
            'empty name' => [['name' => '', 'email' => 'amra@test.com', 'message' => 'Hello'], 'Name is requried '],
            'name with only spaces' => [['name' => '   ', 'email' => 'amra@test.com', 'message' => 'Hello'], 'Name is requried '],
            'email without @' => [['name' => 'Amra', 'email' => 'amra.test.com', 'message' => 'Hello'], 'Invalid email format'],
            'empty message' => [['name' => 'Amra', 'email' => 'amra@test.com', 'message' => ''], 'Message is required'],
        ];
    }

    #[DataProvider('messages')]
    public function test_invalid_message(array $message, string $expected): void
    {
        $result = $this->service->submitMessage($message);

        $this->assertFalse($result['success']);
        $this->assertSame($expected, $result['error']);
    }
}
