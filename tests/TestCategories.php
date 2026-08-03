<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use App\Controllers\CategoriesController;
use App\Models\Category;

class TestCategories extends TestCase
{
    private $categoriesController;
    private $mockPdo;

    protected function setUp(): void
    {
        $this->mockPdo = $this->createMock(\PDO::class);
        $this->categoriesController = new CategoriesController($this->mockPdo);
    }

    public function testGetAllCategories()
    {
        $this->mockPdo
            ->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM categories')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $this->categoriesController->getAllCategories($request, $response);
    }

    public function testGetCategoryById()
    {
        $this->mockPdo
            ->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM categories WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $this->categoriesController->getCategoryById($request, $response);
    }

    public function testCreateCategory()
    {
        $categoryData = [
            'name' => 'Test Category',
            'description' => 'Test category description',
        ];

        $this->mockPdo
            ->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO categories (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($categoryData);

        $response = $this->createMock(ResponseInterface::class);

        $this->categoriesController->createCategory($request, $response);
    }

    public function testUpdateCategory()
    {
        $categoryData = [
            'name' => 'Updated Test Category',
            'description' => 'Updated test category description',
        ];

        $this->mockPdo
            ->expects($this->once())
            ->method('prepare')
            ->with('UPDATE categories SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($categoryData);

        $response = $this->createMock(ResponseInterface::class);

        $this->categoriesController->updateCategory($request, $response);
    }

    public function testDeleteCategory()
    {
        $this->mockPdo
            ->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM categories WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $this->categoriesController->deleteCategory($request, $response);
    }
}