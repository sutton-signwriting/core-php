<?php
namespace Sgnw\Core\Tests;

use PHPUnit\Framework\TestCase;

class SwuQueryTest extends TestCase
{
    public function testSwuQueryParseBasic()
    {
        $this->assertSame(['query' => true], swuquery_parse('Q'));
        $this->assertSame(['query' => true, 'style' => true], swuquery_parse('Q-'));
    }

    public function testSwuQueryParseExample()
    {
        $query = 'QA񀀁R񀀁񆆑񆇡T񆀁R񀀁񀇱𝤆𝤆V5-';
        $this->assertSame([
            'query' => true,
            'prefix' => [
                'required' => true,
                'parts' => ['񀀁', ['񀀁', '񆆑'], '񆇡'],
            ],
            'signbox' => [
                ['symbol' => '񆀁'],
                ['range' => ['񀀁', '񀇱'], 'coord' => [500, 500]],
            ],
            'variance' => 5,
            'style' => true,
        ], swuquery_parse($query));
    }

    public function testSwuQueryParseInvalid()
    {
        $this->assertSame(['query' => false], swuquery_parse('a'));
    }

    public function testSwuQueryComposeExample()
    {
        $obj = [
            'query' => true,
            'prefix' => [
                'required' => true,
                'parts' => ['񀀁', ['񀀁', '񆆑'], '񆇡'],
            ],
            'signbox' => [
                ['symbol' => '񆀁'],
                ['range' => ['񀀁', '񀇱'], 'coord' => [500, 500]],
            ],
            'variance' => 5,
            'style' => true,
        ];
        $this->assertSame('QA񀀁R񀀁񆆑񆇡T񆀁R񀀁񀇱𝤆𝤆V5-', swuquery_compose($obj));
    }

    public function testSwuQueryComposeInvalid()
    {
        $this->assertSame(null, swuquery_compose([]));
        $this->assertSame(null, swuquery_compose(['query' => false]));
    }

    public function testSwuToQuery()
    {
        $sign = '𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭';
        $this->assertSame(
            'QA񀀒񀀚񋚥񋛩T񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭',
            swu_to_query($sign, 'ASL')
        );
    }

    public function testSwuQueryRange()
    {
        $this->assertSame('[\\x{40001}-\\x{401E1}]', swuquery_range('񀀁', '񀇡'));
    }

    public function testSwuQueryRegexBasics()
    {
        $this->assertSame([
            \Sgnw\Core\Regex\swu_pattern_prefix() . '?' .
            \Sgnw\Core\Regex\swu_pattern_box() .
            \Sgnw\Core\Regex\swu_pattern_coord() .
            '(?:' . \Sgnw\Core\Regex\swu_pattern_symbol() . \Sgnw\Core\Regex\swu_pattern_coord() . ')*',
        ], swuquery_regex('Q'));

        $this->assertSame([
            \Sgnw\Core\Regex\swu_pattern_prefix() .
            \Sgnw\Core\Regex\swu_pattern_box() .
            \Sgnw\Core\Regex\swu_pattern_coord() .
            '(?:' . \Sgnw\Core\Regex\swu_pattern_symbol() . \Sgnw\Core\Regex\swu_pattern_coord() . ')*',
        ], swuquery_regex('QT'));
    }

    public function testSwuQueryResults()
    {
        $query = 'QA񀀒T';
        $text = '𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭 𝠀񂇢񂇈񆙡񋎥񋎵𝠃𝤛𝤬񂇈𝤀𝣺񂇢𝤄𝣻񋎥𝤄𝤗񋎵𝤃𝣟񆙡𝣱𝣸 𝠀񅨑񀀙񆉁𝠃𝤙𝤞񀀙𝣷𝤀񅨑𝣼𝤀񆉁𝣳𝣮';
        $this->assertSame(
            ['𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭'],
            swuquery_results($query, $text)
        );
    }

    public function testSwuQueryLines()
    {
        $query = 'QA񀀒T';
        $text = "𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭 line one\n𝠀񂇢񂇈񆙡񋎥񋎵𝠃𝤛𝤬񂇈𝤀𝣺񂇢𝤄𝣻񋎥𝤄𝤗񋎵𝤃𝣟񆙡𝣱𝣸 line two\n𝠀񅨑񀀙񆉁𝠃𝤙𝤞񀀙𝣷𝤀񅨑𝣼𝤀񆉁𝣳𝣮 line three";
        $this->assertSame(
            ['𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭 line one'],
            swuquery_lines($query, $text)
        );
    }
}
