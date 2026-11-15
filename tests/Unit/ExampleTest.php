<?php

namespace Tests\Unit;

use App\Support\SimplePdf;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }

    public function test_pdf_export_has_a_valid_pdf_header_and_trailer(): void
    {
        $pdf = SimplePdf::fromLines(['AWCC Billing Report', '1 | Customer | 100.00']);

        $this->assertStringStartsWith('%PDF-1.4', $pdf);
        $this->assertStringContainsString('startxref', $pdf);
        $this->assertStringEndsWith('%%EOF', $pdf);
    }
}
