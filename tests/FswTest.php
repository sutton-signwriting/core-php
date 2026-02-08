<?php
namespace Sgnw\Core\Tests;

use PHPUnit\Framework\TestCase;
use function Sgnw\Core\Fsw\{
    fsw_colorize,
    fsw_column_defaults_merge,
    fsw_columns,
    fsw_compose_sign,
    fsw_compose_symbol,
    fsw_detokenize,
    fsw_info,
    fsw_is_type,
    fsw_parse_sign,
    fsw_parse_symbol,
    fsw_parse_text,
    fsw_tokenize
};

class FswTest extends TestCase
{
    public function testFswIsType()
    {
        $this->assertTrue(fsw_is_type('S10000', 'hand'));
        $this->assertTrue(fsw_is_type('S20500', 'movement'));
        $this->assertTrue(fsw_is_type('S38700', 'punctuation'));
        $this->assertFalse(fsw_is_type('S00000', 'hand'));
        $this->assertFalse(fsw_is_type('invalid', 'hand'));
    }

    public function testFswColorizeRightColor()
    {
        $this->assertSame('#0000CC', fsw_colorize('S10000'));
        $this->assertSame('#CC0000', fsw_colorize('S20600'));
        $this->assertSame('#FF0099', fsw_colorize('S2f700'));
        $this->assertSame('#006600', fsw_colorize('S35d00'));
        $this->assertSame('#000000', fsw_colorize('S36d00'));
        $this->assertSame('#884411', fsw_colorize('S37f00'));
        $this->assertSame('#FF9900', fsw_colorize('S38b00'));
        $this->assertSame('#000000', fsw_colorize('S00000'));
    }

    public function testFswColorizeBadInput()
    {
        $this->assertSame('#000000', fsw_colorize(5));
        $this->assertSame('#000000', fsw_colorize(['what']));
    }

    /**
     * @dataProvider provideParseSymbolCases
     */
    public function testFswParseSymbol($input, $expected)
    {
        $this->assertSame($expected, fsw_parse_symbol($input));
    }

    public function provideParseSymbolCases()
    {
        return [
            ['S10000', ['symbol' => 'S10000']],
            ['S10000500x500', ['symbol' => 'S10000', 'coord' => [500, 500]]],
            ['S10000-C', ['symbol' => 'S10000', 'style' => '-C']],
            ['S10000-Zx', ['symbol' => 'S10000', 'style' => '-Zx']],
            ['S10000--D01_FF0000_', ['symbol' => 'S10000', 'style' => '--D01_FF0000_']],
            ['S10000-CD_green,red_-D01_red,blue_', ['symbol' => 'S10000', 'style' => '-CD_green,red_-D01_red,blue_']],
        ];
    }

    /**
     * @dataProvider provideParseSymbolMalformedStyle
     */
    public function testFswParseSymbolMalformedStyle($input, $expected)
    {
        $this->assertSame($expected, fsw_parse_symbol($input));
    }

    public function provideParseSymbolMalformedStyle()
    {
        return [
            ['S10000-CD_green,red_G_yellow_', ['symbol' => 'S10000', 'style' => '-CD_green,red_']],
        ];
    }

    public function testFswParseSymbolInvalid()
    {
        $this->assertSame([], fsw_parse_symbol('a'));
    }

    /**
     * @dataProvider provideParseSignCases
     */
    public function testFswParseSign($input, $expected)
    {
        $this->assertSame($expected, fsw_parse_sign($input));
    }

    public function provideParseSignCases()
    {
        return [
            ['M500x500', ['box' => 'M', 'max' => [500, 500]]],
            [
                'M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475',
                [
                    'box' => 'M',
                    'max' => [525, 535],
                    'spatials' => [
                        ['symbol' => 'S2e748', 'coord' => [483, 510]],
                        ['symbol' => 'S10011', 'coord' => [501, 466]],
                        ['symbol' => 'S2e704', 'coord' => [510, 500]],
                        ['symbol' => 'S10019', 'coord' => [476, 475]],
                    ],
                ],
            ],
            [
                'AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475',
                [
                    'sequence' => ['S10011', 'S10019', 'S2e704', 'S2e748'],
                    'box' => 'M',
                    'max' => [525, 535],
                    'spatials' => [
                        ['symbol' => 'S2e748', 'coord' => [483, 510]],
                        ['symbol' => 'S10011', 'coord' => [501, 466]],
                        ['symbol' => 'S2e704', 'coord' => [510, 500]],
                        ['symbol' => 'S10019', 'coord' => [476, 475]],
                    ],
                ],
            ],
            [
                'AS10011S00000S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475',
                [
                    'sequence' => ['S10011', 'S00000', 'S2e704', 'S2e748'],
                    'box' => 'M',
                    'max' => [525, 535],
                    'spatials' => [
                        ['symbol' => 'S2e748', 'coord' => [483, 510]],
                        ['symbol' => 'S10011', 'coord' => [501, 466]],
                        ['symbol' => 'S2e704', 'coord' => [510, 500]],
                        ['symbol' => 'S10019', 'coord' => [476, 475]],
                    ],
                ],
            ],
            [
                'AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475-C',
                [
                    'sequence' => ['S10011', 'S10019', 'S2e704', 'S2e748'],
                    'box' => 'M',
                    'max' => [525, 535],
                    'spatials' => [
                        ['symbol' => 'S2e748', 'coord' => [483, 510]],
                        ['symbol' => 'S10011', 'coord' => [501, 466]],
                        ['symbol' => 'S2e704', 'coord' => [510, 500]],
                        ['symbol' => 'S10019', 'coord' => [476, 475]],
                    ],
                    'style' => '-C',
                ],
            ],
            [
                'AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475-CD_green,red_-D01_red,blue_',
                [
                    'sequence' => ['S10011', 'S10019', 'S2e704', 'S2e748'],
                    'box' => 'M',
                    'max' => [525, 535],
                    'spatials' => [
                        ['symbol' => 'S2e748', 'coord' => [483, 510]],
                        ['symbol' => 'S10011', 'coord' => [501, 466]],
                        ['symbol' => 'S2e704', 'coord' => [510, 500]],
                        ['symbol' => 'S10019', 'coord' => [476, 475]],
                    ],
                    'style' => '-CD_green,red_-D01_red,blue_',
                ],
            ],
        ];
    }

    public function testFswParseSignInvalid()
    {
        $this->assertSame([], fsw_parse_sign('a'));
    }

    public function testFswParseTextBasic()
    {
        $this->assertSame(
            [
                'AS14c20S27106M518x529S14c20481x471S27106503x489',
                'AS18701S1870aS2e734S20500M518x533S1870a489x515S18701482x490S20500508x496S2e734500x468',
                'S38800464x496',
            ],
            fsw_parse_text('AS14c20S27106M518x529S14c20481x471S27106503x489 AS18701S1870aS2e734S20500M518x533S1870a489x515S18701482x490S20500508x496S2e734500x468 S38800464x496')
        );
    }

    public function testFswParseTextWithStyle()
    {
        $this->assertSame(
            [
                'AS14c20S27106M518x529S14c20481x471S27106503x489-C',
                'AS18701S1870aS2e734S20500M518x533S1870a489x515S18701482x490S20500508x496S2e734500x468',
                'S38800464x496-Z2',
            ],
            fsw_parse_text('AS14c20S27106M518x529S14c20481x471S27106503x489-C AS18701S1870aS2e734S20500M518x533S1870a489x515S18701482x490S20500508x496S2e734500x468 S38800464x496-Z2')
        );
    }

    public function testFswParseTextInvalid()
    {
        $this->assertSame([], fsw_parse_text('a'));
    }

    public function testFswComposeSymbolBasic()
    {
        $this->assertSame('S10000', fsw_compose_symbol(['symbol' => 'S10000']));
    }

    public function testFswComposeSymbolWithCoord()
    {
        $this->assertSame('S10000500x500', fsw_compose_symbol(['symbol' => 'S10000', 'coord' => [500, 500]]));
    }

    public function testFswComposeSymbolWithStyle()
    {
        $this->assertSame('S10000-C', fsw_compose_symbol(['symbol' => 'S10000', 'style' => '-C']));
    }

    public function testFswComposeSymbolFull()
    {
        $this->assertSame('S10000480x480-C', fsw_compose_symbol(['symbol' => 'S10000', 'coord' => [480, 480], 'style' => '-C']));
    }

    /**
     * @dataProvider provideComposeSymbolInvalid
     */
    public function testFswComposeSymbolInvalid($input)
    {
        $this->assertNull(fsw_compose_symbol($input));
    }

    public function provideComposeSymbolInvalid()
    {
        return [
            [[]],
            [['coord' => [500, 500]]],
            [['symbol' => 'invalid']],
        ];
    }

    public function testFswComposeSignEmptySignbox()
    {
        $this->assertSame('M500x500', fsw_compose_sign(['box' => 'M', 'max' => [500, 500]]));
    }

    public function testFswComposeSignPlainSignbox()
    {
        $this->assertSame(
            'M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475',
            fsw_compose_sign([
                'box' => 'M',
                'max' => [525, 535],
                'spatials' => [
                    ['symbol' => 'S2e748', 'coord' => [483, 510]],
                    ['symbol' => 'S10011', 'coord' => [501, 466]],
                    ['symbol' => 'S2e704', 'coord' => [510, 500]],
                    ['symbol' => 'S10019', 'coord' => [476, 475]],
                ],
            ])
        );
    }

    public function testFswComposeSignPrefixedSignbox()
    {
        $this->assertSame(
            'AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475',
            fsw_compose_sign([
                'sequence' => ['S10011', 'S10019', 'S2e704', 'S2e748'],
                'box' => 'M',
                'max' => [525, 535],
                'spatials' => [
                    ['symbol' => 'S2e748', 'coord' => [483, 510]],
                    ['symbol' => 'S10011', 'coord' => [501, 466]],
                    ['symbol' => 'S2e704', 'coord' => [510, 500]],
                    ['symbol' => 'S10019', 'coord' => [476, 475]],
                ],
            ])
        );
    }

    public function testFswComposeSignPrefixedWithNull()
    {
        $this->assertSame(
            'AS10011S00000S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475',
            fsw_compose_sign([
                'sequence' => ['S10011', 'S00000', 'S2e704', 'S2e748'],
                'box' => 'M',
                'max' => [525, 535],
                'spatials' => [
                    ['symbol' => 'S2e748', 'coord' => [483, 510]],
                    ['symbol' => 'S10011', 'coord' => [501, 466]],
                    ['symbol' => 'S2e704', 'coord' => [510, 500]],
                    ['symbol' => 'S10019', 'coord' => [476, 475]],
                ],
            ])
        );
    }

    public function testFswComposeSignWithStyle()
    {
        $this->assertSame(
            'AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475-C',
            fsw_compose_sign([
                'sequence' => ['S10011', 'S10019', 'S2e704', 'S2e748'],
                'box' => 'M',
                'max' => [525, 535],
                'spatials' => [
                    ['symbol' => 'S2e748', 'coord' => [483, 510]],
                    ['symbol' => 'S10011', 'coord' => [501, 466]],
                    ['symbol' => 'S2e704', 'coord' => [510, 500]],
                    ['symbol' => 'S10019', 'coord' => [476, 475]],
                ],
                'style' => '-C',
            ])
        );
    }

    public function testFswInfoSign()
    {
        $this->assertEquals([
            'minX' => 481,
            'minY' => 471,
            'width' => 37,
            'height' => 58,
            'zoom' => 1,
            'padding' => 0,
            'segment' => 'sign',
            'lane' => 0,
        ], fsw_info('AS14c20S27106M518x529S14c20481x471S27106503x489'));

        $this->assertEquals([
            'minX' => 481,
            'minY' => 471,
            'width' => 37,
            'height' => 58,
            'zoom' => 2,
            'padding' => 0,
            'segment' => 'sign',
            'lane' => -1,
        ], fsw_info('AS14c20S27106L518x529S14c20481x471S27106503x489-Z2'));

        $this->assertEquals([
            'minX' => 481,
            'minY' => 471,
            'width' => 37,
            'height' => 58,
            'zoom' => 0.2,
            'padding' => 10,
            'segment' => 'sign',
            'lane' => 1,
        ], fsw_info('AS14c20S27106R518x529S14c20481x471S27106503x489-P10Z0.2'));
    }

    public function testFswInfoPunctuationSymbol()
    {
        $this->assertEquals([
            'minX' => 464,
            'minY' => 496,
            'width' => 72,
            'height' => 8,
            'zoom' => 1,
            'padding' => 0,
            'segment' => 'symbol',
            'lane' => 0,
        ], fsw_info('S38800464x496'));
    }

    public function testFswInfoStyledSymbol()
    {
        $this->assertEquals([
            'minX' => 464,
            'minY' => 496,
            'width' => 72,
            'height' => 8,
            'zoom' => 2.2,
            'padding' => 10,
            'segment' => 'symbol',
            'lane' => 0,
        ], fsw_info('S38800464x496-P10Z2.2'));
    }

    public function testFswInfoBadInput()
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
        ], fsw_info(''));
        $this->assertEquals([
            'minX' => 490,
            'minY' => 490,
            'width' => 20,
            'height' => 20,
            'zoom' => 1,
            'padding' => 0,
            'segment' => 'none',
            'lane' => 0,
        ], fsw_info('invalid'));
    }

    public function testFswColumnDefaultsMergeEmpty()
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
        ], fsw_column_defaults_merge());
    }

    public function testFswColumnDefaultsMergeTopLevel()
    {
        $this->assertEquals([
            'height' => 500,
            'width' => 200,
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
        ], fsw_column_defaults_merge(['width' => 200]));
    }

    public function testFswColumnDefaultsMergeDeepLevel()
    {
        $this->assertEquals([
            'height' => 500,
            'width' => 200,
            'offset' => 50,
            'pad' => 20,
            'margin' => 5,
            'dynamic' => false,
            'punctuation' => [
                'pad' => 20,
                'pull' => true,
                'spacing' => true,
            ],
            'style' => [
                'detail' => ['black', 'white'],
                'zoom' => 1,
            ],
        ], fsw_column_defaults_merge(['punctuation' => ['pad' => 20], 'width' => 200]));
        $this->assertEquals([
            'height' => 500,
            'width' => 200,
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
                'background' => '555',
            ],
        ], fsw_column_defaults_merge(['style' => ['background' => '555'], 'width' => 200]));
    }

    public function testFswColumnsSample()
    {
        $hello = 'AS14c20S27106M518x529S14c20481x471S27106503x489 AS18701S1870aS2e734S20500M518x533S1870a489x515S18701482x490S20500508x496S2e734500x468 S38800464x496';
        $this->assertEquals([
            'options' => [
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
            ],
            'widths' => [150],
            'columns' => [
                [
                    [
                        'x' => 56,
                        'y' => 20,
                        'minX' => 481,
                        'minY' => 471,
                        'width' => 37,
                        'height' => 58,
                        'lane' => 0,
                        'padding' => 0,
                        'segment' => 'sign',
                        'text' => 'AS14c20S27106M518x529S14c20481x471S27106503x489',
                        'zoom' => 1,
                    ],
                    [
                        'x' => 57,
                        'y' => 118,
                        'minX' => 482,
                        'minY' => 468,
                        'width' => 36,
                        'height' => 65,
                        'lane' => 0,
                        'padding' => 0,
                        'segment' => 'sign',
                        'text' => 'AS18701S1870aS2e734S20500M518x533S1870a489x515S18701482x490S20500508x496S2e734500x468',
                        'zoom' => 1,
                    ],
                    [
                        'x' => 39,
                        'y' => 203,
                        'minX' => 464,
                        'minY' => 496,
                        'width' => 72,
                        'height' => 8,
                        'lane' => 0,
                        'padding' => 0,
                        'segment' => 'symbol',
                        'text' => 'S38800464x496',
                        'zoom' => 1,
                    ],
                ],
            ],
        ], fsw_columns($hello));
    }

    public function testFswColumnsZoomx()
    {
        $zoomx = 'AS14c20S27106M518x529S14c20481x471S27106503x489-Zx AS18701S1870aS2e734S20500M518x533S1870a489x515S18701482x490S20500508x496S2e734500x468 S38800464x496';
        $this->assertEquals([
            'options' => [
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
            ],
            'widths' => [150],
            'columns' => [
                [
                    [
                        'x' => 56,
                        'y' => 20,
                        'minX' => 481,
                        'minY' => 471,
                        'width' => 37,
                        'height' => 58,
                        'lane' => 0,
                        'padding' => 0,
                        'segment' => 'sign',
                        'text' => 'AS14c20S27106M518x529S14c20481x471S27106503x489-Zx',
                        'zoom' => 1,
                    ],
                    [
                        'x' => 57,
                        'y' => 118,
                        'minX' => 482,
                        'minY' => 468,
                        'width' => 36,
                        'height' => 65,
                        'lane' => 0,
                        'padding' => 0,
                        'segment' => 'sign',
                        'text' => 'AS18701S1870aS2e734S20500M518x533S1870a489x515S18701482x490S20500508x496S2e734500x468',
                        'zoom' => 1,
                    ],
                    [
                        'x' => 39,
                        'y' => 203,
                        'minX' => 464,
                        'minY' => 496,
                        'width' => 72,
                        'height' => 8,
                        'lane' => 0,
                        'padding' => 0,
                        'segment' => 'symbol',
                        'text' => 'S38800464x496',
                        'zoom' => 1,
                    ],
                ],
            ],
        ], fsw_columns($zoomx));
    }

    public function testFswColumnsBadInput()
    {
        $this->assertSame([], fsw_columns(5));
        $this->assertSame([], fsw_columns(['what']));
    }

    public function testFswTokenizeSingleSign()
    {
        $fsw = 'M523x556S1f720487x492S1f72f487x492';
        $tokens = fsw_tokenize($fsw);
        $this->assertSame([
            'M',
            'p523',
            'p556',
            'S1f7',
            'c2',
            'r0',
            'p487',
            'p492',
            'S1f7',
            'c2',
            'rf',
            'p487',
            'p492',
            '[SEP]',
        ], $tokens);
    }

    public function testFswTokenizeNoBox()
    {
        $fsw = 'S38800464x496';
        $tokens = fsw_tokenize($fsw);
        $this->assertSame(['M', 'p536', 'p504', 'S388', 'c0', 'r0', 'p464', 'p496', '[SEP]'], $tokens);
    }

    public function testFswTokenizeMultipleSigns()
    {
        $fsw = 'M523x556S1f720487x492 M524x556S1f210488x493';
        $tokens = fsw_tokenize($fsw);
        $this->assertSame([
            'M',
            'p523',
            'p556',
            'S1f7',
            'c2',
            'r0',
            'p487',
            'p492',
            '[SEP]',
            'M',
            'p524',
            'p556',
            'S1f2',
            'c1',
            'r0',
            'p488',
            'p493',
            '[SEP]',
        ], $tokens);
    }

    public function testFswTokenizeWithA()
    {
        $fsw = 'AS1f720M523x556S1f720487x492';
        $tokens = fsw_tokenize($fsw);
        $this->assertSame([
            'A',
            'S1f7',
            'c2',
            'r0',
            'M',
            'p523',
            'p556',
            'S1f7',
            'c2',
            'r0',
            'p487',
            'p492',
            '[SEP]',
        ], $tokens);
    }

    public function testFswDetokenizeSingleSymbol()
    {
        $tokens = ['S388', 'c0', 'r0', 'p464', 'p496'];
        $this->assertSame('S38800464x496', fsw_detokenize($tokens));
    }

    public function testFswDetokenizeMultipleSymbolsWithMPrefix()
    {
        $tokens = [
            'M',
            'p523',
            'p556',
            'S1f7',
            'c2',
            'r0',
            'p487',
            'p492',
            'S1f7',
            'c2',
            'r0',
            'p487',
            'p492',
        ];
        $this->assertSame('M523x556S1f720487x492S1f720487x492', fsw_detokenize($tokens));
    }

    public function testFswDetokenizeMultipleSymbolsWithAPrefix()
    {
        $tokens = [
            'A',
            'S1f7',
            'c2',
            'r0',
            'M',
            'p523',
            'p556',
            'S1f7',
            'c2',
            'r0',
            'p487',
            'p492',
            'S1f7',
            'c2',
            'r0',
            'p487',
            'p492',
        ];
        $this->assertSame('AS1f720M523x556S1f720487x492S1f720487x492', fsw_detokenize($tokens));
    }

    public function testFswDetokenizeMultipleSigns()
    {
        $tokens = [
            'M',
            'p523',
            'p556',
            'S1f7',
            'c2',
            'r0',
            'p487',
            'p492',
            'M',
            'p524',
            'p556',
            'S1f2',
            'c1',
            'r0',
            'p488',
            'p493',
        ];
        $this->assertSame('M523x556S1f720487x492 M524x556S1f210488x493', fsw_detokenize($tokens));
    }

    public function testFswDetokenizeEmpty()
    {
        $this->assertSame('', fsw_detokenize([]));
    }

    public function testFswDetokenizeAllBoxTypes()
    {
        foreach (['B', 'L', 'M', 'R'] as $box) {
            $tokens = [$box, 'p523', 'p556', 'S1f7', 'c2', 'r0', 'p487', 'p492'];
            $this->assertSame($box . '523x556S1f720487x492', fsw_detokenize($tokens));
        }
    }

    public function testFswTokenizerSingleSign()
    {
        $t = new \Sgnw\Core\Fsw\FSWTokenizer();
        $fsw = 'M523x556S1f720487x492S1f720487x492';
        $tokens = $t->encode($fsw);
        $expected = [
            $t->s2i['M'],
            $t->s2i['p523'],
            $t->s2i['p556'],
            $t->s2i['S1f7'],
            $t->s2i['c2'],
            $t->s2i['r0'],
            $t->s2i['p487'],
            $t->s2i['p492'],
            $t->s2i['S1f7'],
            $t->s2i['c2'],
            $t->s2i['r0'],
            $t->s2i['p487'],
            $t->s2i['p492'],
            $t->s2i['[SEP]'],
        ];
        $this->assertSame($expected, $tokens);
    }

    public function testFswTokenizerNoBox()
    {
        $t = new \Sgnw\Core\Fsw\FSWTokenizer();
        $fsw = 'S38800464x496';
        $tokens = $t->encode($fsw);
        $expected = [];
        foreach (['M', 'p536', 'p504', 'S388', 'c0', 'r0', 'p464', 'p496', '[SEP]'] as $tok) {
            $expected[] = $t->s2i[$tok];
        }
        $this->assertSame($expected, $tokens);
    }

    public function testFswTokenizerMultipleSigns()
    {
        $t = new \Sgnw\Core\Fsw\FSWTokenizer();
        $fsw = 'M523x556S1f720487x492 M524x556S1f210488x493';
        $tokens = $t->encode($fsw);
        $expected = [];
        foreach ([
            'M','p523','p556','S1f7','c2','r0','p487','p492','[SEP]',
            'M','p524','p556','S1f2','c1','r0','p488','p493','[SEP]',
        ] as $tok) {
            $expected[] = $t->s2i[$tok];
        }
        $this->assertSame($expected, $tokens);
    }

    public function testFswTokenizerWithA()
    {
        $t = new \Sgnw\Core\Fsw\FSWTokenizer();
        $fsw = 'AS1f720M523x556S1f720487x492';
        $tokens = $t->encode($fsw);
        $expected = [];
        foreach (['A','S1f7','c2','r0','M','p523','p556','S1f7','c2','r0','p487','p492','[SEP]'] as $tok) {
            $expected[] = $t->s2i[$tok];
        }
        $this->assertSame($expected, $tokens);
    }

    public function testFswTokenizerDecodeSingleSign()
    {
        $t = new \Sgnw\Core\Fsw\FSWTokenizer();
        $tokens = [];
        foreach (['M','p251','p456','S1f7','c2','r0','p487','p492','S1f7','c2','r0','p487','p492','[SEP]'] as $tok) {
            $tokens[] = $t->s2i[$tok];
        }
        $fsw = $t->decode($tokens);
        $this->assertSame('M251x456S1f720487x492S1f720487x492', $fsw);
    }

    public function testFswTokenizerDecodeMultipleSigns()
    {
        $t = new \Sgnw\Core\Fsw\FSWTokenizer();
        $tokens = [];
        foreach (['M','p251','p456','S1f7','c2','r0','p487','p492','[SEP]','M','p524','p556','S1f2','c1','r0','p488','p493','[SEP]'] as $tok) {
            $tokens[] = $t->s2i[$tok];
        }
        $fsw = $t->decode($tokens);
        $this->assertSame('M251x456S1f720487x492 M524x556S1f210488x493', $fsw);
    }

    public function testFswTokenizerEmptySpecialTokens()
    {
        $t = new \Sgnw\Core\Fsw\FSWTokenizer([]);
        $this->assertSame(0, $t->s2i['A']);
    }

    public function testFswTokenizerNonSequentialSpecialTokens()
    {
        $special = [
            ['index' => 0, 'name' => 'UNK', 'value' => '[UNK]'],
            ['index' => 5, 'name' => 'PAD', 'value' => '[PAD]'],
            ['index' => 10, 'name' => 'CLS', 'value' => '[CLS]'],
            ['index' => 15, 'name' => 'SEP', 'value' => '[SEP]'],
        ];
        $t = new \Sgnw\Core\Fsw\FSWTokenizer($special);
        $this->assertSame(16, $t->s2i['A']);
    }

    public function testFswTokenizerCustomStartingIndex()
    {
        $special = [
            ['index' => 0, 'name' => 'UNK', 'value' => '[UNK]'],
            ['index' => 5, 'name' => 'PAD', 'value' => '[PAD]'],
            ['index' => 10, 'name' => 'CLS', 'value' => '[CLS]'],
            ['index' => 15, 'name' => 'SEP', 'value' => '[SEP]'],
        ];
        $t = new \Sgnw\Core\Fsw\FSWTokenizer($special, 100);
        $this->assertSame(100, $t->s2i['A']);
    }

    public function testFswTokenizerEmptySpecialWithCustomStart()
    {
        $t = new \Sgnw\Core\Fsw\FSWTokenizer([], 10);
        $this->assertSame(10, $t->s2i['A']);
    }
}
