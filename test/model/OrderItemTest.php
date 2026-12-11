<?php

namespace nl\rabobank\gict\payments_savings\omnikassa_sdk\model;

use nl\rabobank\gict\payments_savings\omnikassa_sdk\test\model\OrderItemBuilder;
use PHPUnit\Framework\TestCase;

class OrderItemTest extends TestCase
{
    public function testConstructor()
    {
        $orderItem = OrderItemBuilder::makeCompleteOrderItem();

        $this->assertEquals('15', $orderItem->getId());
        $this->assertEquals('Name', $orderItem->getName());
        $this->assertEquals('Description', $orderItem->getDescription());
        $this->assertEquals(1, $orderItem->getQuantity());
        $this->assertEquals(Money::fromCents('EUR', 100), $orderItem->getAmount());
        $this->assertEquals(Money::fromCents('EUR', 50), $orderItem->getTax());
        $this->assertEquals(ProductType::DIGITAL, $orderItem->getCategory());
        $this->assertEquals(VatCategory::LOW, $orderItem->getVatCategory());
    }

    public function testUnknownPropertyIsIgnored()
    {
        $orderItem = OrderItem::createFrom([
            'name' => 'Name',
            'ID' => 'ignored',
        ]);

        $this->assertSame('Name', $orderItem->getName());
    }

    public function testJsonSerialize()
    {
        $expectedJson = [
            'id' => '15',
            'name' => 'Name',
            'description' => 'Description',
            'quantity' => 1,
            'amount' => Money::fromCents('EUR', 100),
            'tax' => Money::fromCents('EUR', 50),
            'category' => 'DIGITAL',
            'vatCategory' => '2',
        ];
        $orderItem = OrderItemBuilder::makeCompleteOrderItem();
        $actualJson = $orderItem->jsonSerialize();

        $this->assertEquals($expectedJson, $actualJson);
    }

    public function testJsonSerializeWithoutOptionalFields()
    {
        $expectedJson = [
            'name' => 'Name',
            'description' => 'Description',
            'quantity' => 1,
            'amount' => Money::fromCents('EUR', 100),
            'category' => 'DIGITAL',
        ];
        $orderItem = OrderItemBuilder::makeOrderItemWithoutOptionals();
        $actualJson = $orderItem->jsonSerialize();

        $this->assertEquals($expectedJson, $actualJson);
    }
}
