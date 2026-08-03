<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Auth;
use App\Database;

class TestAuth extends TestCase
{
    private $auth;
    private $database;

    protected function setUp(): void
    {
        $this->database = $this->createMock(Database::class);
        $this->auth = new Auth($this->database);
    }

    public function testLoginSuccess()
    {
        // Mock database connection
        $this->database->method('getUser')
            ->with('test@example.com', 'password123')
            ->willReturn(['id' => 1, 'email' => 'test@example.com']);

        // Set up session
        $_SESSION['user_id'] = null;

        // Call login method
        $result = $this->auth->login('test@example.com', 'password123');

        // Assert login success
        $this->assertTrue($result);
        $this->assertEquals(1, $_SESSION['user_id']);
    }

    public function testLoginFailure()
    {
        // Mock database connection
        $this->database->method('getUser')
            ->with('test@example.com', 'wrongpassword')
            ->willReturn(null);

        // Set up session
        $_SESSION['user_id'] = null;

        // Call login method
        $result = $this->auth->login('test@example.com', 'wrongpassword');

        // Assert login failure
        $this->assertFalse($result);
        $this->assertNull($_SESSION['user_id']);
    }

    public function testRegisterSuccess()
    {
        // Mock database connection
        $this->database->method('getUserByEmail')
            ->with('test@example.com')
            ->willReturn(null);
        $this->database->method('insertUser')
            ->with('test@example.com', 'password123')
            ->willReturn(1);

        // Set up session
        $_SESSION['user_id'] = null;

        // Call register method
        $result = $this->auth->register('test@example.com', 'password123');

        // Assert register success
        $this->assertTrue($result);
        $this->assertEquals(1, $_SESSION['user_id']);
    }

    public function testRegisterFailure()
    {
        // Mock database connection
        $this->database->method('getUserByEmail')
            ->with('test@example.com')
            ->willReturn(['id' => 1, 'email' => 'test@example.com']);

        // Set up session
        $_SESSION['user_id'] = null;

        // Call register method
        $result = $this->auth->register('test@example.com', 'password123');

        // Assert register failure
        $this->assertFalse($result);
        $this->assertNull($_SESSION['user_id']);
    }
}