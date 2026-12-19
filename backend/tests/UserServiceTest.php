<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../rest/services/UserService.php';

class UserServiceTest extends TestCase
{
    private $dao;
    private $service;

    protected function setUp(): void
    {
        $this->dao = $this->createMock(UsersDao::class);
        $this->service = new UserService($this->dao);
    }

    public function test_email_already_taken(): void
    {
        $this->dao->method('emailExists')->willReturn(true);
        $this->dao->expects($this->never())->method('insert');

        $result = $this->service->register(['email' => 'amra@test.com', 'password' => 'password123']);

        $this->assertFalse($result['success']);
        $this->assertSame('Email already registred', $result['error']);
    }

    public function test_register_without_email(): void
    {
        $this->dao->method('emailExists')->willReturn(false);

        $result = $this->service->register(['email' => '', 'password' => 'password123']);

        $this->assertFalse($result['success']);
    }

    public static function passwords(): array
    {
        return [
            '7 characters' => ['abcdefg', false],
            '8 characters' => ['abcdefgh', true],
            '9 characters' => ['abcdefghi', true],
        ];
    }

    #[DataProvider('passwords')]
    public function test_password_length(string $password, bool $expected): void
    {
        $this->dao->method('emailExists')->willReturn(false);

        $result = $this->service->register(['email' => 'amra@test.com', 'password' => $password]);

        $this->assertSame($expected, $result['success']);
    }
}
