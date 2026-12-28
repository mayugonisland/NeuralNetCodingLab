<?php
/**
 * Tests for NeuralNetCodingLab
 */

use PHPUnit\Framework\TestCase;
use Neuralnetcodinglab\Neuralnetcodinglab;

class NeuralnetcodinglabTest extends TestCase {
    private Neuralnetcodinglab $instance;

    protected function setUp(): void {
        $this->instance = new Neuralnetcodinglab(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Neuralnetcodinglab::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
