<?php

declare(strict_types=1);

namespace App\Tests;

use App\AdsModule;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class TestAds extends TestCase
{
    private AdsModule $adsModule;
    private MockObject $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->adsModule = new AdsModule($this->pdo);
    }

    public function testGetAds(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'title' => 'Test Ad'],
                ['id' => 2, 'title' => 'Another Ad'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM ads')
            ->willReturn($stmt);

        $response = $this->adsModule->getAds();
        $this->assertIsArray($response);
        $this->assertCount(2, $response);
    }

    public function testCreateAd(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['title' => 'New Ad']);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO ads (title) VALUES (:title)')
            ->willReturn($stmt);

        $response = $this->adsModule->createAd(['title' => 'New Ad']);
        $this->assertTrue($response);
    }

    public function testUpdateAd(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1, 'title' => 'Updated Ad']);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE ads SET title = :title WHERE id = :id')
            ->willReturn($stmt);

        $response = $this->adsModule->updateAd(1, ['title' => 'Updated Ad']);
        $this->assertTrue($response);
    }

    public function testDeleteAd(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);
        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM ads WHERE id = :id')
            ->willReturn($stmt);

        $response = $this->adsModule->deleteAd(1);
        $this->assertTrue($response);
    }
}