<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use App\Flights;

class TestFlights extends TestCase
{
    private $flights;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->flights = new Flights();
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetFlights()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM flights')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->flights->setPdo($pdo);
        $result = $this->flights->getFlights($this->request, $this->response);
        $this->assertIsArray($result);
    }

    public function testGetFlightById()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM flights WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->flights->setPdo($pdo);
        $result = $this->flights->getFlightById($this->request, $this->response, 1);
        $this->assertIsArray($result);
    }

    public function testCreateFlight()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO flights (departure, arrival, departure_time, arrival_time) VALUES (:departure, :arrival, :departure_time, :arrival_time)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->flights->setPdo($pdo);
        $result = $this->flights->createFlight($this->request, $this->response, [
            'departure' => 'New York',
            'arrival' => 'Los Angeles',
            'departure_time' => '2024-01-01 10:00:00',
            'arrival_time' => '2024-01-01 13:00:00',
        ]);
        $this->assertIsArray($result);
    }

    public function testUpdateFlight()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE flights SET departure = :departure, arrival = :arrival, departure_time = :departure_time, arrival_time = :arrival_time WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->flights->setPdo($pdo);
        $result = $this->flights->updateFlight($this->request, $this->response, 1, [
            'departure' => 'New York',
            'arrival' => 'Los Angeles',
            'departure_time' => '2024-01-01 10:00:00',
            'arrival_time' => '2024-01-01 13:00:00',
        ]);
        $this->assertIsArray($result);
    }

    public function testDeleteFlight()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM flights WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->flights->setPdo($pdo);
        $result = $this->flights->deleteFlight($this->request, $this->response, 1);
        $this->assertIsArray($result);
    }
}