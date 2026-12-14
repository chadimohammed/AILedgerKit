<?php
/**
 * Tests for AILedgerKit
 */

use PHPUnit\Framework\TestCase;
use Ailedgerkit\Ailedgerkit;

class AiledgerkitTest extends TestCase {
    private Ailedgerkit $instance;

    protected function setUp(): void {
        $this->instance = new Ailedgerkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ailedgerkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
