<?php
namespace Sgnw\Core\Tests;

use PHPUnit\Framework\TestCase;
use function Sgnw\Core\FswQuery\{
    fsw_to_query,
    fswquery_compose,
    fswquery_lines,
    fswquery_parse,
    fswquery_range,
    fswquery_regex,
    fswquery_results
};

class FswQueryTest extends TestCase
{
    public function testFswQueryParseGeneric()
    {
        $this->assertSame(['query' => true], fswquery_parse('Q'));
        $this->assertSame(['query' => true, 'style' => true], fswquery_parse('Q-'));
    }

    public function testFswQueryParsePrefixBasic()
    {
        $this->assertSame(['query' => true, 'prefix' => ['required' => true]], fswquery_parse('QT'));
        $this->assertSame(
            ['query' => true, 'prefix' => ['required' => true], 'style' => true],
            fswquery_parse('QT-')
        );
    }

    public function testFswQueryParsePrefixParts()
    {
        $this->assertSame(
            ['query' => true, 'prefix' => ['required' => true, 'parts' => ['S10000', ['100', '204'], 'S20500']]],
            fswquery_parse('QAS10000R100t204S20500T')
        );
    }

    public function testFswQueryParsePrefixWithOr()
    {
        $this->assertSame(
            ['query' => true, 'prefix' => ['required' => true, 'parts' => ['S10000', ['or_list', ['100', '204'], 'S20500']]]],
            fswquery_parse('QAS10000R100t204oS20500T')
        );
    }

    public function testFswQueryParseSignboxBasic()
    {
        $this->assertSame(
            ['query' => true, 'signbox' => [['symbol' => 'S10000']]],
            fswquery_parse('QS10000')
        );
    }

    public function testFswQueryParseSignboxWithCoord()
    {
        $this->assertSame(
            ['query' => true, 'signbox' => [['symbol' => 'S100uu', 'coord' => [500, 500]]]],
            fswquery_parse('QS100uu500x500')
        );
    }

    public function testFswQueryParseSignboxRange()
    {
        $this->assertSame(
            ['query' => true, 'signbox' => [['range' => ['100', '105']]]],
            fswquery_parse('QR100t105')
        );
    }

    public function testFswQueryParseSignboxRangeWithCoord()
    {
        $this->assertSame(
            ['query' => true, 'signbox' => [['range' => ['100', '105'], 'coord' => [500, 500]]]],
            fswquery_parse('QR100t105500x500')
        );
    }

    public function testFswQueryParseSignboxMixed()
    {
        $this->assertSame(
            ['query' => true, 'signbox' => [['symbol' => 'S1000u'], ['range' => ['100', '105'], 'coord' => [500, 500]]]],
            fswquery_parse('QS1000uR100t105500x500')
        );
    }

    public function testFswQueryParseSignboxWithOr()
    {
        $this->assertSame(
            ['query' => true, 'signbox' => [['or_list' => ['S1000u', ['100', '105']], 'coord' => [500, 500]]]],
            fswquery_parse('QS1000uoR100t105500x500')
        );
    }

    public function testFswQueryParseInvalid()
    {
        $this->assertSame(['query' => false], fswquery_parse('a'));
    }

    public function testFswQueryComposeGeneric()
    {
        $this->assertSame('Q', fswquery_compose(['query' => true]));
        $this->assertSame('Q-', fswquery_compose(['query' => true, 'style' => true]));
    }

    public function testFswQueryComposePrefixBasic()
    {
        $this->assertSame('QT', fswquery_compose(['query' => true, 'prefix' => ['required' => true]]));
        $this->assertSame(
            'QT-',
            fswquery_compose(['query' => true, 'prefix' => ['required' => true], 'style' => true])
        );
    }

    public function testFswQueryComposePrefixParts()
    {
        $this->assertSame(
            'QAS10000R100t204S20500T',
            fswquery_compose([
                'query' => true,
                'prefix' => [
                    'required' => true,
                    'parts' => ['S10000', ['100', '204'], 'S20500'],
                ],
            ])
        );
    }

    public function testFswQueryComposePrefixWithOr()
    {
        $this->assertSame(
            'QAS10000R100t204oS20500T',
            fswquery_compose([
                'query' => true,
                'prefix' => [
                    'required' => true,
                    'parts' => ['S10000', ['or_list', ['100', '204'], 'S20500']],
                ],
            ])
        );
    }

    public function testFswQueryComposeSignboxBasic()
    {
        $this->assertSame(
            'QS10000',
            fswquery_compose(['query' => true, 'signbox' => [['symbol' => 'S10000']]])
        );
    }

    public function testFswQueryComposeSignboxWithCoord()
    {
        $this->assertSame(
            'QS100uu500x500',
            fswquery_compose(['query' => true, 'signbox' => [['symbol' => 'S100uu', 'coord' => [500, 500]]]])
        );
    }

    public function testFswQueryComposeSignboxRange()
    {
        $this->assertSame(
            'QR100t105',
            fswquery_compose(['query' => true, 'signbox' => [['range' => ['100', '105']]]])
        );
    }

    public function testFswQueryComposeSignboxRangeWithCoord()
    {
        $this->assertSame(
            'QR100t105500x500',
            fswquery_compose(['query' => true, 'signbox' => [['range' => ['100', '105'], 'coord' => [500, 500]]]])
        );
    }

    public function testFswQueryComposeSignboxMixed()
    {
        $this->assertSame(
            'QS1000uR100t105500x500',
            fswquery_compose([
                'query' => true,
                'signbox' => [
                    ['symbol' => 'S1000u'],
                    ['range' => ['100', '105'], 'coord' => [500, 500]],
                ],
            ])
        );
    }

    public function testFswQueryComposeSignboxWithOr()
    {
        $this->assertSame(
            'QS1000uoR100t105500x500',
            fswquery_compose([
                'query' => true,
                'signbox' => [
                    ['or_list' => ['S1000u', ['100', '105']], 'coord' => [500, 500]],
                ],
            ])
        );
    }

    public function testFswQueryComposeFullExample()
    {
        $this->assertSame(
            'QAS10000R100t204S20500TS20000R100t105500x500V5-',
            fswquery_compose([
                'query' => true,
                'prefix' => [
                    'required' => true,
                    'parts' => ['S10000', ['100', '204'], 'S20500'],
                ],
                'signbox' => [
                    ['symbol' => 'S20000'],
                    ['range' => ['100', '105'], 'coord' => [500, 500]],
                ],
                'variance' => 5,
                'style' => true,
            ])
        );
    }

    public function testFswQueryComposeInvalid()
    {
        $this->assertSame(null, fswquery_compose([]));
        $this->assertSame(null, fswquery_compose(['query' => false]));
    }

    public function testFswToQuery()
    {
        $fsw = 'AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475';
        $this->assertSame(
            'QAS10011S10019S2e704S2e748TS2e748483x510S10011501x466S2e704510x500S10019476x475',
            fsw_to_query($fsw, 'ASL')
        );
        $this->assertSame('QAS100uuS100uuS2e7uuS2e7uuT', fsw_to_query($fsw, 'a'));
        $this->assertSame(
            'QS2e7uu483x510S100uu501x466S2e7uu510x500S100uu476x475',
            fsw_to_query($fsw, 'sL')
        );
    }

    public function testFswToQueryBadInput()
    {
        $this->assertSame(null, fsw_to_query('invalid', 'ASL'));
        $this->assertSame(null, fsw_to_query('S10000490x490', 'ASL'));
    }

    private function randFloat()
    {
        return mt_rand() / mt_getrandmax();
    }

    private function randomSample($min, $max, $count)
    {
        $values = [];
        while (count($values) < $count) {
            $values[mt_rand($min, $max)] = true;
        }
        return array_keys($values);
    }

    public function testFswQueryRangeDecimal()
    {
        $failures = [];
        $errors = [];
        $exhaustive = false;
        $sample_rate = 0.05;
        mt_srand(1337);

        for ($start = 250; $start < 750; $start++) {
            for ($end = $start; $end <= 750; $end++) {
                if (!($exhaustive || $this->randFloat() < $sample_rate)) {
                    continue;
                }
                try {
                    $regex_pattern = fswquery_range($start, $end);
                    $test_nums = array_merge(
                        [$start - 1, $start, intval(($start + $end) / 2), $end, $end + 1],
                        $this->randomSample(100, 999, 10)
                    );
                    $test_nums = array_unique($test_nums);
                    foreach ($test_nums as $num) {
                        if ($num < 100 || $num > 999) {
                            continue;
                        }
                        $num_str = sprintf('%03d', $num);
                        $regex_match = preg_match('~^' . $regex_pattern . '$~', $num_str) === 1;
                        $numerical_match = $start <= $num && $num <= $end;
                        if ($regex_match !== $numerical_match) {
                            $failures[] = [
                                'start' => $start,
                                'end' => $end,
                                'num' => $num,
                                'regex_match' => $regex_match,
                                'numerical_match' => $numerical_match,
                                'pattern' => $regex_pattern,
                            ];
                        }
                    }
                } catch (\Exception $e) {
                    $errors[] = ['start' => $start, 'end' => $end, 'error' => $e->getMessage()];
                }
            }
        }

        $this->assertSame(0, count($failures), 'Found ' . count($failures) . ' decimal failures.');
        $this->assertSame(0, count($errors), 'Found ' . count($errors) . ' errors.');
    }

    public function testFswQueryRangeHex()
    {
        $num_to_hex = function ($num) {
            return sprintf('%03x', $num);
        };

        $failures = [];
        $errors = [];
        $exhaustive = false;
        $sample_rate = 0.05;
        mt_srand(1337);

        for ($start_num = 0x100; $start_num < 0x38C; $start_num++) {
            $start = $num_to_hex($start_num);
            for ($end_num = $start_num; $end_num < 0x38C; $end_num++) {
                $end = $num_to_hex($end_num);
                if (!($exhaustive || $this->randFloat() < $sample_rate)) {
                    continue;
                }
                try {
                    $regex_pattern = fswquery_range($start, $end, true);
                    $test_nums = array_merge(
                        [$start_num - 1, $start_num, intval(($start_num + $end_num) / 2), $end_num, $end_num + 1],
                        $this->randomSample(0x100, 0xFFF, 10)
                    );
                    $test_nums = array_unique($test_nums);
                    foreach ($test_nums as $num) {
                        if ($num < 0x100 || $num > 0x38B) {
                            continue;
                        }
                        $num_str = $num_to_hex($num);
                        $regex_match = preg_match('~^' . $regex_pattern . '$~', $num_str) === 1;
                        $numerical_match = $start_num <= $num && $num <= $end_num;
                        if ($regex_match !== $numerical_match) {
                            $failures[] = [
                                'start' => $start,
                                'end' => $end,
                                'num' => $num_str,
                                'regex_match' => $regex_match,
                                'numerical_match' => $numerical_match,
                                'pattern' => $regex_pattern,
                            ];
                        }
                    }
                } catch (\Exception $e) {
                    $errors[] = ['start' => $start, 'end' => $end, 'error' => $e->getMessage()];
                }
            }
        }

        $this->assertSame(0, count($failures), 'Found ' . count($failures) . ' hex failures.');
        $this->assertSame(0, count($errors), 'Found ' . count($errors) . ' errors.');
    }

    public function testFswQueryGeneralQuery()
    {
        $this->assertSame([
            '(?:A(?:S00000|S[123][0-9a-f]{2}[0-5][0-9a-f])+)?[BLMR][0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*'
        ], fswquery_regex('Q'));
    }

    public function testFswQueryComplexQuery1()
    {
        $this->assertSame([
            '(?:AS10000S(?:1[0-9a-f][0-9a-f]|20[0-4])[0-5][0-9a-f]S20500(?:S00000|S[123][0-9a-f]{2}[0-5][0-9a-f])*)[BLMR][0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*'
        ], fswquery_regex('QAS10000R100t204S20500T'));
    }

    public function testFswQueryComplexQuery2()
    {
        $this->assertSame([
            '(?:AS10000S(?:1[0-9a-f][0-9a-f]|20[0-4])[0-5][0-9a-f]S20500(?:S00000|S[123][0-9a-f]{2}[0-5][0-9a-f])*)[BLMR][0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*S20000(?:4[8-9][0-9]|5(?:[0-1][0-9]|20))x(?:4[8-9][0-9]|5(?:[0-1][0-9]|20))(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*'
        ], fswquery_regex('QAS10000R100t204S20500TS20000500x500'));
    }

    public function testFswQueryQueryWithStyling()
    {
        $this->assertSame([
            '(?:A(?:S00000|S[123][0-9a-f]{2}[0-5][0-9a-f])+)?[BLMR][0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*S20000[0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*(?:-(?:C)?(?:P[0-9]{2})?(?:G_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)_)?(?:D_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_)?(?:Z(?:[0-9]+(?:\.[0-9]+)?|x))?(?:-(?:(?:D[0-9]{2}_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_)*))?(?:-(?:-?[_a-zA-Z][_a-zA-Z0-9-]{0,100}(?: -?[_a-zA-Z][_a-zA-Z0-9-]{0,100})*)?!(?:(?:[a-zA-Z][_a-zA-Z0-9-]{0,100})!)?)?)?',
            '(?:A(?:S00000|S[123][0-9a-f]{2}[0-5][0-9a-f])+)?[BLMR][0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*S10[0-5][0-5][0-9a-f](?:4[8-9][0-9]|5(?:[0-1][0-9]|20))x(?:4[8-9][0-9]|5(?:[0-1][0-9]|20))(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*(?:-(?:C)?(?:P[0-9]{2})?(?:G_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)_)?(?:D_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_)?(?:Z(?:[0-9]+(?:\.[0-9]+)?|x))?(?:-(?:(?:D[0-9]{2}_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_)*))?(?:-(?:-?[_a-zA-Z][_a-zA-Z0-9-]{0,100}(?: -?[_a-zA-Z][_a-zA-Z0-9-]{0,100})*)?!(?:(?:[a-zA-Z][_a-zA-Z0-9-]{0,100})!)?)?)?'
        ], fswquery_regex('QS20000R100t105500x500-'));
    }

    public function testFswQueryPrefixOrSearch()
    {
        $this->assertSame([
            '(?:A(?:S105[0-5][0-9a-f]|S107[0-5][0-9a-f])(?:S00000|S[123][0-9a-f]{2}[0-5][0-9a-f])*)[BLMR][0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*'
        ], fswquery_regex('QAS105uuoS107uuT'));
    }

    public function testFswQuerySignboxOrSearch()
    {
        $this->assertSame([
            '(?:A(?:S00000|S[123][0-9a-f]{2}[0-5][0-9a-f])+)?[BLMR][0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*(?:S105[0-5][0-9a-f]|S107[0-5][0-9a-f])[0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*'
        ], fswquery_regex('QS105uuoS107uu'));
    }

    public function testFswQueryResultsMatchingSigns()
    {
        $signtext = 'AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475 AS15a21S15a07S21100S2df04S2df14M521x538S15a07494x488S15a21498x489S2df04498x517S2df14497x461S21100479x486 AS1f010S10018S20600M519x524S10018485x494S1f010490x494S20600481x476 S38800464x496 AS10e00M507x515S10e00492x485 AS15d41S15a36S21100S26505M535x521S15d41464x479S15a36474x503S21100507x491S26505522x508 S38700463x496 AS10020M508x515S10020493x485 AS10011S28108S30a00M540x519S30a00482x482S10011519x489S28108519x461 AS10e00S10e08S20500S27100S2711cS20500S2fc00S30006S30002M544x527S10e08470x497S10e00516x497S30006482x482S20500519x484S20500471x484S27100504x464S2711c451x463S30002482x482S2fc00491x453 S38700463x496 AS10e20M508x515S10e20493x485 AS10011S28108S30a00M540x519S30a00482x482S10011519x489S28108519x461 AS10120S15a3aS26a02S20e00M529x518S15a3a502x506S20e00487x495S10120507x483S26a02471x491 AS10020S2df04S10000M527x516S10000512x486S10020473x486S2df04489x485 AS10012S19205S22a04S20e00M529x525S10012499x477S20e00499x491S19205472x476S22a04499x510 S38800464x496 AS15a21S2a20cS15a01S15a07M538x518S15a21515x483S15a07463x482S15a01466x483S2a20c493x490 AS10011S10019S2eb04S2eb48M523x536S2eb48485x504S10011502x463S2eb04507x497S10019477x472 AS19a00S19a08S22a04S22a14S2fb04M534x521S22a14475x503S19a00506x479S19a08467x479S22a04514x504S2fb04493x515 S38800464x496 AS1eb20S15a37S26507S26507S15a10S15a18S22b04S22b14M530x550S15a37470x456S15a10515x523S15a18481x523S1eb20490x468S22b14479x488S26507504x450S22b04514x489S26507516x460 AS1d117S26505S1d417M539x531S1d117460x468S1d417514x506S26505491x492 M517x522S1000a487x507S10041483x479 S38700463x496 AS20320S22e04M509x519S20320493x481S22e04492x501 S38800464x496 M532x516S1ce20469x485S20320495x500S18620514x486 S38700463x496 M533x538S1f110504x523S34d00482x482 M554x518S1920a481x484S19202501x484S26606524x483S26612446x483S20500496x507 S38700463x496 AS15d02S15d0aS20e00S22f00M522x524S22f00487x477S15d02495x500S15d0a479x505S20e00493x493 AS11500S20308S20e00S26a02S34600M525x562S20308503x547S11500510x515S20e00495x531S26a02478x525S34600482x482 S38700463x496 M551x542S1dc2f448x465S1dc01482x459S26605502x488S26615467x490S1e101526x509S1e12f488x510 AS18040S18048S2eb08S2eb4cS2fb00M532x538S18040501x523S18048467x511S2eb4c477x470S2eb08506x483S2fb00494x462 S38800464x496 M532x516S1ce20469x485S20320495x500S18620514x486 AS19a00S19a08S22a04S22a14S2fb04M534x521S22a14475x503S19a00506x479S19a08467x479S22a04514x504S2fb04493x515 S38700463x496 AS10011S10019S2eb04S2eb48M523x536S2eb48485x504S10011502x463S2eb04507x497S10019477x472 AS1eb20S15a06S29b0bM516x531S15a06484x468S1eb20492x483S29b0b484x496 AS20350S20358S22f04S22f14S30114M528x565S20350508x530S20358477x530S22f04503x551S22f14471x551S30114482x477 S38800464x496';

        $this->assertSame([
            'AS1eb20S15a37S26507S26507S15a10S15a18S22b04S22b14M530x550S15a37470x456S15a10515x523S15a18481x523S1eb20490x468S22b14479x488S26507504x450S22b04514x489S26507516x460',
            'AS1eb20S15a06S29b0bM516x531S15a06484x468S1eb20492x483S29b0b484x496',
        ], fswquery_results('QAS1eb20T', $signtext));

        $this->assertSame([
            'AS20350S20358S22f04S22f14S30114M528x565S20350508x530S20358477x530S22f04503x551S22f14471x551S30114482x477',
        ], fswquery_results('QAS20350S203uuTS22f04S301uu480x480', $signtext));
    }

    public function testFswQueryLinesMatchingSignStart()
    {
        $signlines = "AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475 this line here\nAS15a21S15a07S21100S2df04S2df14M521x538S15a07494x488S15a21498x489S2df04498x517S2df14497x461S21100479x486 this line here\nAS1f010S10018S20600M519x524S10018485x494S1f010490x494S20600481x476 this line here\nS38800464x496 this line here\nAS10e00M507x515S10e00492x485 this line here\nAS15d41S15a36S21100S26505M535x521S15d41464x479S15a36474x503S21100507x491S26505522x508 this line here\nS38700463x496 this line here\nAS10020M508x515S10020493x485 this line here\nAS10011S28108S30a00M540x519S30a00482x482S10011519x489S28108519x461 this line here\nAS10e00S10e08S20500S27100S2711cS20500S2fc00S30006S30002M544x527S10e08470x497S10e00516x497S30006482x482S20500519x484S20500471x484S27100504x464S2711c451x463S30002482x482S2fc00491x453 this line here\nS38700463x496 this line here\nAS10e20M508x515S10e20493x485 this line here\nAS10011S28108S30a00M540x519S30a00482x482S10011519x489S28108519x461 this line here\nAS10120S15a3aS26a02S20e00M529x518S15a3a502x506S20e00487x495S10120507x483S26a02471x491 this line here\nAS10020S2df04S10000M527x516S10000512x486S10020473x486S2df04489x485 this line here\nAS10012S19205S22a04S20e00M529x525S10012499x477S20e00499x491S19205472x476S22a04499x510 this line here\nS38800464x496 this line here\nAS15a21S2a20cS15a01S15a07M538x518S15a21515x483S15a07463x482S15a01466x483S2a20c493x490 this line here\nAS10011S10019S2eb04S2eb48M523x536S2eb48485x504S10011502x463S2eb04507x497S10019477x472 this line here\nAS19a00S19a08S22a04S22a14S2fb04M534x521S22a14475x503S19a00506x479S19a08467x479S22a04514x504S2fb04493x515 this line here\nS38800464x496 this line here\nAS1eb20S15a37S26507S26507S15a10S15a18S22b04S22b14M530x550S15a37470x456S15a10515x523S15a18481x523S1eb20490x468S22b14479x488S26507504x450S22b04514x489S26507516x460 this line here\nAS1d117S26505S1d417M539x531S1d117460x468S1d417514x506S26505491x492 this line here\nM517x522S1000a487x507S10041483x479 this line here\nS38700463x496 this line here\nAS20320S22e04M509x519S20320493x481S22e04492x501 this line here\nS38800464x496 this line here\nM532x516S1ce20469x485S20320495x500S18620514x486 this line here\nS38700463x496 this line here\nM533x538S1f110504x523S34d00482x482 this line here\nM554x518S1920a481x484S19202501x484S26606524x483S26612446x483S20500496x507 this line here\nS38700463x496 this line here\nAS15d02S15d0aS20e00S22f00M522x524S22f00487x477S15d02495x500S15d0a479x505S20e00493x493 this line here\nAS11500S20308S20e00S26a02S34600M525x562S20308503x547S11500510x515S20e00495x531S26a02478x525S34600482x482 this line here\nS38700463x496 this line here\nM551x542S1dc2f448x465S1dc01482x459S26605502x488S26615467x490S1e101526x509S1e12f488x510 this line here\nAS18040S18048S2eb08S2eb4cS2fb00M532x538S18040501x523S18048467x511S2eb4c477x470S2eb08506x483S2fb00494x462 this line here\nS38800464x496 this line here\nM532x516S1ce20469x485S20320495x500S18620514x486 this line here\nAS19a00S19a08S22a04S22a14S2fb04M534x521S22a14475x503S19a00506x479S19a08467x479S22a04514x504S2fb04493x515 this line here\nS38700463x496 this line here\nAS10011S10019S2eb04S2eb48M523x536S2eb48485x504S10011502x463S2eb04507x497S10019477x472 this line here\nAS1eb20S15a06S29b0bM516x531S15a06484x468S1eb20492x483S29b0b484x496 this line here\nAS20350S20358S22f04S22f14S30114M528x565S20350508x530S20358477x530S22f04503x551S22f14471x551S30114482x477 this line here\nS38800464x496 this line here";

        $this->assertSame([
            'AS1eb20S15a37S26507S26507S15a10S15a18S22b04S22b14M530x550S15a37470x456S15a10515x523S15a18481x523S1eb20490x468S22b14479x488S26507504x450S22b04514x489S26507516x460 this line here',
            'AS1eb20S15a06S29b0bM516x531S15a06484x468S1eb20492x483S29b0b484x496 this line here',
        ], fswquery_lines('QAS1eb20T', $signlines));

        $this->assertSame([
            'AS20350S20358S22f04S22f14S30114M528x565S20350508x530S20358477x530S22f04503x551S22f14471x551S30114482x477 this line here',
        ], fswquery_lines('QAS20350S203uuTS22f04S301uu480x480', $signlines));
    }
}
