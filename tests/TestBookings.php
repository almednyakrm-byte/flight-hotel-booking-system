<?php

namespace App\Tests\Controller;

use App\Controller\BookingsController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class TestBookings extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->controller = new BookingsController($this->pdoMock);
    }

    public function testGetBookings()
    {
        $expectedResponse = ['bookings' => []];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM bookings')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('fetch')
            ->willReturn(null);
        $response = $this->controller->getBookings();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPostBooking()
    {
        $expectedResponse = ['message' => 'Booking created successfully'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO bookings (name, email, phone) VALUES (?, ?, ?)')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['John Doe', 'john@example.com', '1234567890']);
        $response = $this->controller->postBooking(['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '1234567890']);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPutBooking()
    {
        $expectedResponse = ['message' => 'Booking updated successfully'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE bookings SET name = ?, email = ?, phone = ? WHERE id = ?')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['John Doe', 'john@example.com', '1234567890', 1]);
        $response = $this->controller->putBooking(1, ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '1234567890']);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteBooking()
    {
        $expectedResponse = ['message' => 'Booking deleted successfully'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM bookings WHERE id = ?')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with([1]);
        $response = $this->controller->deleteBooking(1);
        $this->assertEquals($expectedResponse, $response);
    }
}


This test file uses PHPUnit to test the CRUD API operations on the 'bookings' module. It creates a mock PDO object and uses it to test the BookingsController class. The tests cover the GET, POST, PUT, and DELETE requests.