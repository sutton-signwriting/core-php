<?php
namespace Sgnw\Core\Tests;

use PHPUnit\Framework\TestCase;

class RegexTest extends TestCase
{
    public function testNonCapturing()
    {
        $pattern = '^(a)(b)(?:c)(?=d)(?!e)$';
        $expected = '^(?:a)(?:b)(?:c)(?=d)(?!e)$';

        $this->assertSame($expected, \Sgnw\Core\Regex\non_capturing($pattern));
    }
}
