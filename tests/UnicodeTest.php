<?php
namespace Sgnw\Core\Tests;

use PHPUnit\Framework\TestCase;
use Sgnw\Core\Unicode;

class UnicodeTest extends TestCase
{
    public function testCodePointAtAscii()
    {
        $this->assertSame(65, Unicode::codePointAt('A', 0));
        $this->assertSame(66, Unicode::codePointAt('AB', 1));
        $this->assertNull(Unicode::codePointAt('A', 1));
    }

    public function testFromCodePointAndRoundTrip()
    {
        $this->assertSame('A', Unicode::fromCodePoint(65));

        $swu = Unicode::fromCodePoint(0x40001);
        $this->assertSame(0x40001, Unicode::codePointAt($swu, 0));
    }
}

