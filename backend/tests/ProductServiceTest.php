<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../rest/services/ProductService.php';

class ProductServiceTest extends TestCase
{
    private $dao;
    private $service;

    protected function setUp(): void
    {
        $this->dao = $this->createMock(ProductsDao::class);
        $this->service = new ProductService($this->dao);
    }

    public function test_product_without_name(): void
    {
        $result = $this->service->createProduct(['name' => '', 'category' => 'laptops', 'price' => 10]);

        $this->assertFalse($result['success']);
        $this->assertSame('Product name is required', $result['error']);
    }

    public static function prices(): array
    {
        return [
            'just below 0' => [-0.01, false],
            'exactly 0' => [0, false],
            'just above 0' => [0.01, true],
        ];
    }

    #[DataProvider('prices')]
    public function test_price_above_0(float $price, bool $expected): void
    {
        $result = $this->service->createProduct(['name' => 'Mouse', 'category' => 'accessories', 'price' => $price]);

        $this->assertSame($expected, $result['success']);
    }

    public function test_product_without_price(): void
    {
        $result = $this->service->createProduct(['name' => 'Mouse', 'category' => 'accessories']);

        $this->assertFalse($result['success']);
    }

    public function test_price_not_a_number(): void
    {
        $result = $this->service->createProduct(['name' => 'Mouse', 'category' => 'accessories', 'price' => 'abc']);

        $this->assertFalse($result['success']);
    }
}
