<?php

namespace App\Tests\Unit;

use App\Auth\Auth;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestAuth extends TestCase
{
    private $auth;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->auth = new Auth($this->pdoMock);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM users WHERE username = :username AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        $result = $this->auth->login($username, $password);
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM users WHERE username = :username AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        $result = $this->auth->login($username, $password);
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (username, password) VALUES (:username, :password)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $result = $this->auth->register($username, $password);
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (username, password) VALUES (:username, :password)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $result = $this->auth->register($username, $password);
        $this->assertFalse($result);
    }
}