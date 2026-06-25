<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

class TestPayments extends TestCase
{
    private $paymentController;
    private $mockPDO;

    protected function setUp(): void
    {
        $this->mockPDO = $this->createMock(\PDO::class);
        $this->paymentController = new PaymentController($this->mockPDO);
    }

    public function testGetPayments()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $this->mockPDO->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM payments')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response->expects($this->once())
            ->method('getBody')
            ->willReturn($stream);

        $stream->expects($this->once())
            ->method('write')
            ->with(json_encode(['message' => 'Payments retrieved successfully']));

        $this->paymentController->getPayments($request, $response);
    }

    public function testGetPaymentById()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM payments WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response->expects($this->once())
            ->method('getBody')
            ->willReturn($stream);

        $stream->expects($this->once())
            ->method('write')
            ->with(json_encode(['message' => 'Payment retrieved successfully']));

        $this->paymentController->getPaymentById($request, $response);
    }

    public function testCreatePayment()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['amount' => 10.99, 'description' => 'Test payment']);

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO payments (amount, description) VALUES (:amount, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response->expects($this->once())
            ->method('getBody')
            ->willReturn($stream);

        $stream->expects($this->once())
            ->method('write')
            ->with(json_encode(['message' => 'Payment created successfully']));

        $this->paymentController->createPayment($request, $response);
    }

    public function testUpdatePayment()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['amount' => 10.99, 'description' => 'Test payment']);

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('UPDATE payments SET amount = :amount, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response->expects($this->once())
            ->method('getBody')
            ->willReturn($stream);

        $stream->expects($this->once())
            ->method('write')
            ->with(json_encode(['message' => 'Payment updated successfully']));

        $this->paymentController->updatePayment($request, $response);
    }

    public function testDeletePayment()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM payments WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response->expects($this->once())
            ->method('getBody')
            ->willReturn($stream);

        $stream->expects($this->once())
            ->method('write')
            ->with(json_encode(['message' => 'Payment deleted successfully']));

        $this->paymentController->deletePayment($request, $response);
    }
}