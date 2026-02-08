<?php
namespace Sgnw\Core\Tests;

use PHPUnit\Framework\TestCase;

class GlobalWrappersTest extends TestCase
{
    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testGlobalWrappersNotAutoloaded()
    {
        $this->assertFalse(\function_exists('style_parse'));
        $this->assertFalse(\function_exists('fsw_parse_sign'));
        $this->assertFalse(\function_exists('swu_to_mark'));
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testGlobalWrappersExplicitRequire()
    {
        $this->assertFalse(\function_exists('style_parse'));

        require_once __DIR__ . '/../src/Functions/style.php';

        $this->assertTrue(\function_exists('style_parse'));
        $this->assertSame(['colorize' => true], \style_parse('-C'));
    }
}
