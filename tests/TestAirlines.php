<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Airlines;
use App\Repositories\AirlinesRepository;
use Mockery;
use Mockery\MockInterface;

class TestAirlines extends TestCase
{
    private $airlinesRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = Mockery::mock('Psr\\Db\\Driver\\Pdo\\Connection');
        $this->airlinesRepository = new AirlinesRepository($this->pdo);
    }

    public function testGetAirlines()
    {
        $this->pdo->shouldReceive('query')
            ->with('SELECT * FROM airlines')
            ->andReturn(Mockery::mock('Psr\\Db\\Driver\\Pdo\\Statement'));

        $result = $this->airlinesRepository->getAirlines();
        $this->assertIsArray($result);
    }

    public function testCreateAirlines()
    {
        $airlines = new Airlines();
        $airlines->name = 'Test Airline';
        $airlines->code = 'TL';

        $this->pdo->shouldReceive('prepare')
            ->with('INSERT INTO airlines (name, code) VALUES (:name, :code)')
            ->andReturn(Mockery::mock('Psr\\Db\\Driver\\Pdo\\Statement'));

        $this->pdo->shouldReceive('execute')
            ->with(['name' => $airlines->name, 'code' => $airlines->code])
            ->andReturn(true);

        $result = $this->airlinesRepository->createAirlines($airlines);
        $this->assertTrue($result);
    }

    public function testUpdateAirlines()
    {
        $airlines = new Airlines();
        $airlines->id = 1;
        $airlines->name = 'Updated Airline';
        $airlines->code = 'TL';

        $this->pdo->shouldReceive('prepare')
            ->with('UPDATE airlines SET name = :name, code = :code WHERE id = :id')
            ->andReturn(Mockery::mock('Psr\\Db\\Driver\\Pdo\\Statement'));

        $this->pdo->shouldReceive('execute')
            ->with(['name' => $airlines->name, 'code' => $airlines->code, 'id' => $airlines->id])
            ->andReturn(true);

        $result = $this->airlinesRepository->updateAirlines($airlines);
        $this->assertTrue($result);
    }

    public function testDeleteAirlines()
    {
        $airlines = new Airlines();
        $airlines->id = 1;

        $this->pdo->shouldReceive('prepare')
            ->with('DELETE FROM airlines WHERE id = :id')
            ->andReturn(Mockery::mock('Psr\\Db\\Driver\\Pdo\\Statement'));

        $this->pdo->shouldReceive('execute')
            ->with(['id' => $airlines->id])
            ->andReturn(true);

        $result = $this->airlinesRepository->deleteAirlines($airlines);
        $this->assertTrue($result);
    }
}



// airlines.php (Airlines model)
namespace App\Models;

class Airlines
{
    public $id;
    public $name;
    public $code;
}



// airlines_repository.php (AirlinesRepository class)
namespace App\Repositories;

use App\Models\Airlines;
use PDO;

class AirlinesRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAirlines()
    {
        $stmt = $this->pdo->query('SELECT * FROM airlines');
        return $stmt->fetchAll();
    }

    public function createAirlines(Airlines $airlines)
    {
        $stmt = $this->pdo->prepare('INSERT INTO airlines (name, code) VALUES (:name, :code)');
        return $stmt->execute(['name' => $airlines->name, 'code' => $airlines->code]);
    }

    public function updateAirlines(Airlines $airlines)
    {
        $stmt = $this->pdo->prepare('UPDATE airlines SET name = :name, code = :code WHERE id = :id');
        return $stmt->execute(['name' => $airlines->name, 'code' => $airlines->code, 'id' => $airlines->id]);
    }

    public function deleteAirlines(Airlines $airlines)
    {
        $stmt = $this->pdo->prepare('DELETE FROM airlines WHERE id = :id');
        return $stmt->execute(['id' => $airlines->id]);
    }
}