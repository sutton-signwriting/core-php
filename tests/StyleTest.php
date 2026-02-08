<?php
namespace Sgnw\Core\Tests;

use PHPUnit\Framework\TestCase;
use function Sgnw\Core\Style\{
    style_compose,
    style_merge,
    style_parse,
    style_rgb_to_hex,
    style_rgba_to_hex
};

class StyleTest extends TestCase
{
    public function testStylePatternFullConstant()
    {
        $expected = '-(?:C)?(?:P[0-9]{2})?(?:G_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)_)?(?:D_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_)?(?:Z(?:[0-9]+(?:\\.[0-9]+)?|x))?(?:-(?:(?:D[0-9]{2}_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_)*))?(?:-(?:-?[_a-zA-Z][_a-zA-Z0-9-]{0,100}(?: -?[_a-zA-Z][_a-zA-Z0-9-]{0,100})*)?!(?:(?:[a-zA-Z][_a-zA-Z0-9-]{0,100})!)?)?';

        $this->assertSame($expected, \Sgnw\Core\Regex\STYLE_PATTERN_FULL);
    }

    /**
     * @dataProvider provideStyleParse
     */
    public function testStyleParse($style_str, $expected)
    {
        $this->assertEquals($expected, style_parse($style_str));
    }

    public function provideStyleParse()
    {
        return [
            ['-C', ['colorize' => true]],
            ['-P10', ['padding' => 10]],
            ['-G_000000_', ['background' => '#000000']],
            ['-D_FF0000_', ['detail' => ['#FF0000']]],
            ['-Z2', ['zoom' => 2]],
            ['-Zx', ['zoom' => 'x']],
            [
                '-CD_green,red_-D01_red,blue_',
                [
                    'colorize' => true,
                    'detail' => ['green', 'red'],
                    'detailsym' => [
                        ['detail' => ['red', 'blue'], 'index' => 1],
                    ],
                ],
            ],
            ['--D01_FF0000_', ['detailsym' => [['index' => 1, 'detail' => ['#FF0000']]]]],
            ['--D01_red,blue_', ['detailsym' => [['index' => 1, 'detail' => ['red', 'blue']]]]],
            [
                '--D01_red,blue_D02_black_',
                [
                    'detailsym' => [
                        ['index' => 1, 'detail' => ['red', 'blue']],
                        ['index' => 2, 'detail' => ['black']],
                    ],
                ],
            ],
            ['----class1 class2!', ['classes' => '-class1 class2']],
            ['---!id1!', ['id' => 'id1']],
            [
                '-CP10G_000000_D_FF0000_Z2-D01_FF0000_--class1 class2!id1!',
                [
                    'colorize' => true,
                    'padding' => 10,
                    'background' => '#000000',
                    'detail' => ['#FF0000'],
                    'zoom' => 2,
                    'detailsym' => [
                        ['index' => 1, 'detail' => ['#FF0000']],
                    ],
                    'classes' => '-class1 class2',
                    'id' => 'id1',
                ],
            ],
        ];
    }

    /**
     * @dataProvider provideStyleParseInvalid
     */
    public function testStyleParseInvalid($invalid)
    {
        $this->assertSame([], style_parse($invalid));
    }

    public function provideStyleParseInvalid()
    {
        return [[''], ['-X'], ['invalid']];
    }

    /**
     * @dataProvider provideStyleCompose
     */
    public function testStyleCompose($style_obj, $expected)
    {
        $this->assertSame($expected, style_compose($style_obj));
    }

    public function provideStyleCompose()
    {
        return [
            [['colorize' => true], '-C'],
            [['padding' => 10], '-P10'],
            [['background' => '#000000'], '-G_000000_'],
            [['detail' => ['#FF0000']], '-D_FF0000_'],
            [['zoom' => 2], '-Z2'],
            [['zoom' => 'x'], '-Zx'],
            [['detailsym' => [['index' => 1, 'detail' => ['#FF0000', 'yellow']]]], '--D01_FF0000,yellow_'],
            [
                ['detailsym' => [['index' => 1, 'detail' => ['#FF0000']], ['index' => 2, 'detail' => ['red']]]],
                '--D01_FF0000_D02_red_',
            ],
            [['classes' => '-class1 class2'], '----class1 class2!'],
            [['id' => 'id1'], '---!id1!'],
            [
                [
                    'colorize' => true,
                    'padding' => 10,
                    'background' => '#000000',
                    'detail' => ['#FF0000'],
                    'zoom' => 2,
                    'detailsym' => [['index' => 1, 'detail' => ['#FF0000']]],
                    'classes' => '-class1 class2',
                    'id' => 'id1',
                ],
                '-CP10G_000000_D_FF0000_Z2-D01_FF0000_--class1 class2!id1!',
            ],
        ];
    }

    public function testStyleRgbToHex()
    {
        $this->assertSame('000000', style_rgb_to_hex('rgb(0,0,0)'));
        $this->assertSame('010101', style_rgb_to_hex('rgb(1,1,1)'));
        $this->assertSame('ffffff', style_rgb_to_hex('rgb(255,255,255)'));
        $this->assertSame('ffffff', style_rgb_to_hex('rgba(255,255,255,1)'));
        $this->assertSame('ffffff', style_rgb_to_hex('rgba(255,255,255,0.5)'));
        $this->assertSame('transparent', style_rgb_to_hex('rgba(255,255,255,0)'));
        $this->assertSame('transparent', style_rgb_to_hex('rgba(255,255,255,0.5)', 0.5));
    }

    public function testStyleRgbaToHex()
    {
        $this->assertSame('transparent', style_rgba_to_hex('rgba(0,0,0,0)', 'rgb(255,255,255)'));
        $this->assertSame('7f7f7f', style_rgba_to_hex('rgba(0,0,0,0.5)', 'rgb(255,255,255)'));
        $this->assertSame('000000', style_rgba_to_hex('rgba(0,0,0,1)', 'rgb(255,255,255)'));
        $this->assertSame('transparent', style_rgba_to_hex('rgba(255,255,255,0)', 'rgb(0,0,0)'));
        $this->assertSame('7f7f7f', style_rgba_to_hex('rgba(255,255,255,0.5)', 'rgb(0,0,0)'));
        $this->assertSame('ffffff', style_rgba_to_hex('rgba(255,255,255,1)', 'rgb(0,0,0)'));
        $this->assertSame('4c0000', style_rgba_to_hex('rgba(255,0,0,0.3)', 'rgb(0,0,0)'));
        $this->assertSame('004c00', style_rgba_to_hex('rgba(0,255,0,0.3)', 'rgb(0,0,0)'));
        $this->assertSame('00004c', style_rgba_to_hex('rgba(0,0,255,0.3)', 'rgb(0,0,0)'));
        $this->assertSame('ffffff', style_rgba_to_hex('rgb(255,255,255)', 'rgb(0,0,0)'));
    }

    public function testMergeStyleObject()
    {
        $this->assertSame(['colorize' => true, 'zoom' => 2], style_merge(['colorize' => true], ['zoom' => 2]));
    }

    public function testMergeStyleObjectZoomx()
    {
        $this->assertSame(['colorize' => true, 'zoom' => 1], style_merge(['colorize' => true], ['zoom' => 'x']));
    }

    public function testMergeBadData()
    {
        $this->assertSame(['zoom' => 1], style_merge('a', 'b'));
    }
}
