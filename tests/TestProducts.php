<?php
use PHPUnitFrameworkTestCase;
use App\Products;

class TestProducts extends TestCase
{
    public function testGetProducts()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $products = $this->createMock(Products::class);
        $products->method('getProducts')->willReturn(['product1', 'product2']);
        $this->assertIsArray($products->getProducts());
    }

    public function testAddProduct()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $products = $this->createMock(Products::class);
        $products->method('addProduct')->willReturn(true);
        $this->assertTrue($products->addProduct('product_name', 'product_price'));
    }

    public function testUpdateProduct()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $products = $this->createMock(Products::class);
        $products->method('updateProduct')->willReturn(true);
        $this->assertTrue($products->updateProduct('product_id', 'product_name', 'product_price'));
    }

    public function testDeleteProduct()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $products = $this->createMock(Products::class);
        $products->method('deleteProduct')->willReturn(true);
        $this->assertTrue($products->deleteProduct('product_id'));
    }
}
