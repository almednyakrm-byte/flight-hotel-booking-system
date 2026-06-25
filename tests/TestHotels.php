<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\HotelsController;
use App\Repository\HotelRepository;
use App\Service\HotelService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestHotels extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(HotelRepository::class);
        $this->service = $this->createMock(HotelService::class);
        $this->controller = new HotelsController($this->repository, $this->service);
    }

    public function testGetHotels(): void
    {
        $hotels = ['hotel1', 'hotel2'];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($hotels);
        $response = $this->controller->getHotels();
        $this->assertEquals($hotels, $response);
    }

    public function testCreateHotel(): void
    {
        $data = ['name' => 'Hotel1', 'address' => 'Address1'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($data);
        $response = $this->controller->createHotel($data);
        $this->assertEquals('Hotel created successfully', $response);
    }

    public function testUpdateHotel(): void
    {
        $id = 1;
        $data = ['name' => 'Hotel1', 'address' => 'Address1'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($data);
        $response = $this->controller->updateHotel($id, $data);
        $this->assertEquals('Hotel updated successfully', $response);
    }

    public function testDeleteHotel(): void
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $id]);
        $response = $this->controller->deleteHotel($id);
        $this->assertEquals('Hotel deleted successfully', $response);
    }
}



// App\Controller\HotelsController.php

namespace App\Controller;

use App\Repository\HotelRepository;
use App\Service\HotelService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class HotelsController
{
    private $repository;
    private $service;

    public function __construct(HotelRepository $repository, HotelService $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getHotels(): array
    {
        return $this->repository->findAll();
    }

    public function createHotel(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $this->service->createHotel($data);
        return new JsonResponse('Hotel created successfully');
    }

    public function updateHotel(int $id, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $this->service->updateHotel($id, $data);
        return new JsonResponse('Hotel updated successfully');
    }

    public function deleteHotel(int $id): JsonResponse
    {
        $this->service->deleteHotel($id);
        return new JsonResponse('Hotel deleted successfully');
    }
}



// App\Service\HotelService.php

namespace App\Service;

use App\Repository\HotelRepository;

class HotelService
{
    private $repository;

    public function __construct(HotelRepository $repository)
    {
        $this->repository = $repository;
    }

    public function createHotel(array $data): void
    {
        $this->repository->createHotel($data);
    }

    public function updateHotel(int $id, array $data): void
    {
        $this->repository->updateHotel($id, $data);
    }

    public function deleteHotel(int $id): void
    {
        $this->repository->deleteHotel($id);
    }
}



// App\Repository\HotelRepository.php

namespace App\Repository;

use PDO;

class HotelRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM hotels');
        return $stmt->fetchAll();
    }

    public function createHotel(array $data): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO hotels (name, address) VALUES (:name, :address)');
        $stmt->execute($data);
    }

    public function updateHotel(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare('UPDATE hotels SET name = :name, address = :address WHERE id = :id');
        $stmt->execute($data);
    }

    public function deleteHotel(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM hotels WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}