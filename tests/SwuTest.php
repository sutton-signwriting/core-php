<?php
namespace Sgnw\Core\Tests;

use PHPUnit\Framework\TestCase;
use function Sgnw\Core\Convert\code_to_swu;
use function Sgnw\Core\Swu\{
    swu_colorize,
    swu_column_defaults_merge,
    swu_columns,
    swu_compose_sign,
    swu_compose_symbol,
    swu_info,
    swu_is_type,
    swu_parse_sign,
    swu_parse_symbol,
    swu_parse_text
};

class SwuTest extends TestCase
{
    public function testSwuIsType()
    {
        $this->assertTrue(swu_is_type(code_to_swu(0x40001), 'hand'));
        $this->assertTrue(swu_is_type(code_to_swu(0x461E1), 'movement'));
        $this->assertTrue(swu_is_type(code_to_swu(0x4F2A1), 'punctuation'));
        $this->assertFalse(swu_is_type('A', 'hand'));
        $this->assertFalse(swu_is_type('invalid', 'hand'));
    }

    public function testSwuColorizeRightColor()
    {
        $this->assertSame('#0000CC', swu_colorize(code_to_swu(0x40001)));
        $this->assertSame('#CC0000', swu_colorize(code_to_swu(0x461E1)));
        $this->assertSame('#FF0099', swu_colorize(code_to_swu(0x4BCA1)));
        $this->assertSame('#006600', swu_colorize(code_to_swu(0x4BFA1)));
        $this->assertSame('#000000', swu_colorize(code_to_swu(0x4E8E1)));
        $this->assertSame('#884411', swu_colorize(code_to_swu(0x4EFA1)));
        $this->assertSame('#FF9900', swu_colorize(code_to_swu(0x4F2A1)));
    }

    public function testSwuColorizeBadInput()
    {
        $this->assertSame('#000000', swu_colorize(5));
        $this->assertSame('#000000', swu_colorize(['what']));
    }

    /**
     * @dataProvider provideParseSymbolCases
     */
    public function testSwuParseSymbol($input, $expected)
    {
        $this->assertSame($expected, swu_parse_symbol($input));
    }

    public function provideParseSymbolCases()
    {
        return [
            ['񀀁', ['symbol' => '񀀁']],
            ['񀀁𝤆𝤆', ['symbol' => '񀀁', 'coord' => [500, 500]]],
            ['񀀁-C', ['symbol' => '񀀁', 'style' => '-C']],
            ['񀀁-Zx', ['symbol' => '񀀁', 'style' => '-Zx']],
            ['񀀁--D01_FF0000_', ['symbol' => '񀀁', 'style' => '--D01_FF0000_']],
            ['񀀁-CD_green,red_-D01_red,blue_', ['symbol' => '񀀁', 'style' => '-CD_green,red_-D01_red,blue_']],
        ];
    }

    /**
     * @dataProvider provideParseSymbolMalformedStyle
     */
    public function testSwuParseSymbolMalformedStyle($input, $expected)
    {
        $this->assertSame($expected, swu_parse_symbol($input));
    }

    public function provideParseSymbolMalformedStyle()
    {
        return [
            ['񀀁-CD_green,red_G_yellow_', ['symbol' => '񀀁', 'style' => '-CD_green,red_']],
        ];
    }

    public function testSwuParseSymbolInvalid()
    {
        $this->assertSame([], swu_parse_symbol('a'));
    }

    /**
     * @dataProvider provideParseSignCases
     */
    public function testSwuParseSign($input, $expected)
    {
        $this->assertSame($expected, swu_parse_sign($input));
    }

    public function provideParseSignCases()
    {
        return [
            ['𝠃𝤆𝤆', ['box' => '𝠃', 'max' => [500, 500]]],
            [
                '𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭',
                [
                    'box' => '𝠃',
                    'max' => [525, 535],
                    'spatials' => [
                        ['symbol' => '񋛩', 'coord' => [483, 510]],
                        ['symbol' => '񀀒', 'coord' => [501, 466]],
                        ['symbol' => '񋚥', 'coord' => [510, 500]],
                        ['symbol' => '񀀚', 'coord' => [476, 475]],
                    ],
                ],
            ],
            [
                '𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭',
                [
                    'sequence' => ['񀀒', '񀀚', '񋚥', '񋛩'],
                    'box' => '𝠃',
                    'max' => [525, 535],
                    'spatials' => [
                        ['symbol' => '񋛩', 'coord' => [483, 510]],
                        ['symbol' => '񀀒', 'coord' => [501, 466]],
                        ['symbol' => '񋚥', 'coord' => [510, 500]],
                        ['symbol' => '񀀚', 'coord' => [476, 475]],
                    ],
                ],
            ],
            [
                '𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭-C',
                [
                    'sequence' => ['񀀒', '񀀚', '񋚥', '񋛩'],
                    'box' => '𝠃',
                    'max' => [525, 535],
                    'spatials' => [
                        ['symbol' => '񋛩', 'coord' => [483, 510]],
                        ['symbol' => '񀀒', 'coord' => [501, 466]],
                        ['symbol' => '񋚥', 'coord' => [510, 500]],
                        ['symbol' => '񀀚', 'coord' => [476, 475]],
                    ],
                    'style' => '-C',
                ],
            ],
        ];
    }

    public function testSwuParseSignInvalid()
    {
        $this->assertSame([], swu_parse_sign('a'));
    }

    public function testSwuParseTextBasic()
    {
        $this->assertSame(
            [
                '𝠀񁲡񈩧𝠃𝤘𝤣񁲡𝣳𝣩񈩧𝤉𝣻',
                '𝠀񃊢񃊫񋛕񆇡𝠃𝤘𝤧񃊫𝣻𝤕񃊢𝣴𝣼񆇡𝤎𝤂񋛕𝤆𝣦',
                '񏌁𝣢𝤂',
            ],
            swu_parse_text('𝠀񁲡񈩧𝠃𝤘𝤣񁲡𝣳𝣩񈩧𝤉𝣻 𝠀񃊢񃊫񋛕񆇡𝠃𝤘𝤧񃊫𝣻𝤕񃊢𝣴𝣼񆇡𝤎𝤂񋛕𝤆𝣦 񏌁𝣢𝤂')
        );
    }

    public function testSwuParseTextWithStyle()
    {
        $this->assertSame(
            [
                '𝠀񁲡񈩧𝠃𝤘𝤣񁲡𝣳𝣩񈩧𝤉𝣻-C',
                '𝠀񃊢񃊫񋛕񆇡𝠃𝤘𝤧񃊫𝣻𝤕񃊢𝣴𝣼񆇡𝤎𝤂񋛕𝤆𝣦',
                '񏌁𝣢𝤂-Z2',
            ],
            swu_parse_text('𝠀񁲡񈩧𝠃𝤘𝤣񁲡𝣳𝣩񈩧𝤉𝣻-C 𝠀񃊢񃊫񋛕񆇡𝠃𝤘𝤧񃊫𝣻𝤕񃊢𝣴𝣼񆇡𝤎𝤂񋛕𝤆𝣦 񏌁𝣢𝤂-Z2')
        );
    }

    public function testSwuParseTextInvalid()
    {
        $this->assertSame([], swu_parse_text('a'));
    }

    public function testSwuComposeSymbolBasic()
    {
        $this->assertSame('񀀁', swu_compose_symbol(['symbol' => '񀀁']));
    }

    public function testSwuComposeSymbolWithCoord()
    {
        $this->assertSame('񀀁𝤆𝤆', swu_compose_symbol(['symbol' => '񀀁', 'coord' => [500, 500]]));
    }

    public function testSwuComposeSymbolWithStyle()
    {
        $this->assertSame('񀀁-C', swu_compose_symbol(['symbol' => '񀀁', 'style' => '-C']));
    }

    public function testSwuComposeSymbolFull()
    {
        $this->assertSame('񀀁𝤆𝤆-C', swu_compose_symbol(['symbol' => '񀀁', 'coord' => [500, 500], 'style' => '-C']));
    }

    /**
     * @dataProvider provideComposeSymbolInvalid
     */
    public function testSwuComposeSymbolInvalid($input)
    {
        $this->assertNull(swu_compose_symbol($input));
    }

    public function provideComposeSymbolInvalid()
    {
        return [
            [[]],
            [['coord' => [500, 500]]],
            [['symbol' => 'invalid']],
        ];
    }

    public function testSwuComposeSignEmptySignbox()
    {
        $this->assertSame('𝠃𝤆𝤆', swu_compose_sign(['box' => '𝠃', 'max' => [500, 500]]));
    }

    public function testSwuComposeSignPlainSignbox()
    {
        $this->assertSame(
            '𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭',
            swu_compose_sign([
                'box' => '𝠃',
                'max' => [525, 535],
                'spatials' => [
                    ['symbol' => '񋛩', 'coord' => [483, 510]],
                    ['symbol' => '񀀒', 'coord' => [501, 466]],
                    ['symbol' => '񋚥', 'coord' => [510, 500]],
                    ['symbol' => '񀀚', 'coord' => [476, 475]],
                ],
            ])
        );
    }

    public function testSwuComposeSignPrefixedSignbox()
    {
        $this->assertSame(
            '𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭',
            swu_compose_sign([
                'sequence' => ['񀀒', '񀀚', '񋚥', '񋛩'],
                'box' => '𝠃',
                'max' => [525, 535],
                'spatials' => [
                    ['symbol' => '񋛩', 'coord' => [483, 510]],
                    ['symbol' => '񀀒', 'coord' => [501, 466]],
                    ['symbol' => '񋚥', 'coord' => [510, 500]],
                    ['symbol' => '񀀚', 'coord' => [476, 475]],
                ],
            ])
        );
    }

    public function testSwuComposeSignWithStyle()
    {
        $this->assertSame(
            '𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭-C',
            swu_compose_sign([
                'sequence' => ['񀀒', '񀀚', '񋚥', '񋛩'],
                'box' => '𝠃',
                'max' => [525, 535],
                'spatials' => [
                    ['symbol' => '񋛩', 'coord' => [483, 510]],
                    ['symbol' => '񀀒', 'coord' => [501, 466]],
                    ['symbol' => '񋚥', 'coord' => [510, 500]],
                    ['symbol' => '񀀚', 'coord' => [476, 475]],
                ],
                'style' => '-C',
            ])
        );
    }

    public function testSwuInfoSign()
    {
        $this->assertEquals([
            'minX' => 481,
            'minY' => 471,
            'width' => 37,
            'height' => 58,
            'zoom' => 2,
            'padding' => 10,
            'segment' => 'sign',
            'lane' => -1,
        ], swu_info('𝠀񁲡񈩧𝠂𝤘𝤣񁲡𝣳𝣩񈩧𝤉𝣻-P10Z2'));
    }

    public function testSwuInfoBadInput()
    {
        $this->assertEquals([
            'minX' => 490,
            'minY' => 490,
            'width' => 20,
            'height' => 20,
            'zoom' => 1,
            'padding' => 0,
            'segment' => 'none',
            'lane' => 0,
        ], swu_info(''));
    }

    public function testSwuColumnDefaultsMergeEmpty()
    {
        $this->assertEquals([
            'height' => 500,
            'width' => 150,
            'offset' => 50,
            'pad' => 20,
            'margin' => 5,
            'dynamic' => false,
            'punctuation' => [
                'pad' => 30,
                'pull' => true,
                'spacing' => true,
            ],
            'style' => [
                'detail' => ['black', 'white'],
                'zoom' => 1,
            ],
        ], swu_column_defaults_merge());
    }

    public function testSwuColumnsSingleSign()
    {
        $sign = '𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭';
        $result = swu_columns($sign);
        $this->assertSame(1, count($result['columns']));
        $this->assertSame(1, count($result['columns'][0]));
        $this->assertSame($sign, $result['columns'][0][0]['text']);
        $this->assertSame('sign', $result['columns'][0][0]['segment']);
        $this->assertSame([150], $result['widths']);
    }

    public function testSwuColumnsInvalid()
    {
        $this->assertSame([], swu_columns('a'));
    }
}
