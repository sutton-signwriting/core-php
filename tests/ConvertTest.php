<?php
namespace Sgnw\Core\Tests;

use PHPUnit\Framework\TestCase;
use function Sgnw\Core\Convert\{
    coord_to_fsw,
    coord_to_swu,
    code_to_swu,
    fsw_to_coord,
    fsw_to_swu,
    id_to_key,
    id_to_swu,
    key_to_id,
    key_to_swu,
    key_to_symid,
    mark_to_swu,
    num_to_swu,
    swu_to_code,
    swu_to_coord,
    swu_to_fsw,
    swu_to_id,
    swu_to_key,
    swu_to_mark,
    swu_to_num,
    symid_arr,
    symid_max,
    symid_min,
    symid_to_key
};

class ConvertTest extends TestCase
{
    public function testMarksAndNumbers()
    {
        $this->assertSame('A', swu_to_mark('𝠀'));
        $this->assertSame('𝠀', mark_to_swu('A'));

        $this->assertSame(500, swu_to_num('𝤆'));
        $this->assertSame('𝤆', num_to_swu(500));
    }

    public function testCoordConversions()
    {
        $this->assertSame([500, 500], swu_to_coord('𝤆𝤆'));
        $this->assertSame('𝤆𝤆', coord_to_swu([500, 500]));
        $this->assertSame([500, 500], fsw_to_coord('500x500'));
        $this->assertSame('500x500', coord_to_fsw([500, 500]));
    }

    public function testCodeIdKeyConversions()
    {
        $this->assertSame(0x40001, swu_to_code('񀀁'));
        $this->assertSame(0x40000, swu_to_code('񀀀'));
        $this->assertSame('񀀁', code_to_swu(0x40001));
        $this->assertSame('񀀀', code_to_swu(0x40000));

        $this->assertSame(1, swu_to_id('񀀁'));
        $this->assertSame(0, swu_to_id('񀀀'));
        $this->assertSame('񀀁', id_to_swu(1));
        $this->assertSame('񀀀', id_to_swu(0));

        $this->assertSame(1, key_to_id('S10000'));
        $this->assertSame(0, key_to_id('S00000'));
        $this->assertSame('S10000', id_to_key(1));
        $this->assertSame('S00000', id_to_key(0));

        $this->assertSame('S10000', swu_to_key('񀀁'));
        $this->assertSame('S00000', swu_to_key('񀀀'));
        $this->assertSame('񀀁', key_to_swu('S10000'));
        $this->assertSame('񀀀', key_to_swu('S00000'));
    }

    public function testSwuFswTextConversions()
    {
        $this->assertSame('S10000500x500', swu_to_fsw('񀀁𝤆𝤆'));
        $this->assertSame('AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475',
            swu_to_fsw('𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭'));

        $this->assertSame('񀀁𝤆𝤆', fsw_to_swu('S10000500x500'));
        $this->assertSame('𝠀񀀒񀀚񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭',
            fsw_to_swu('AS10011S10019S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475'));
    }

    public function testSwuFswNullConversions()
    {
        $this->assertSame('AS10011S00000S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475',
            swu_to_fsw('𝠀񀀒񀀀񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭'));

        $this->assertSame('𝠀񀀒񀀀񋚥񋛩𝠃𝤟𝤩񋛩𝣵𝤐񀀒𝤇𝣤񋚥𝤐𝤆񀀚𝣮𝣭',
            fsw_to_swu('AS10011S00000S2e704S2e748M525x535S2e748483x510S10011501x466S2e704510x500S10019476x475'));
    }

    public function testNoCorruptionOfOtherText()
    {
        $text = '-CP10G_blue_D_red,Cyan_Z1.1-D01_blue_D02_yellow,green_Z01,10,500x500Z02,5.5-primary blinking!cursor!';
        $this->assertSame($text, fsw_to_swu($text));
    }

    public function testSymidArray()
    {
        $this->assertSame(652, count(symid_arr()));
    }

    public function testSymidConversions()
    {
        $this->assertSame('01-01-001-01-01-01', symid_max('101011101'));
        $this->assertSame('01-01-001-01-05-16', symid_max('101011516'));
        $this->assertSame('01-01-001-01', symid_max('101011'));

        $this->assertSame('101011101', symid_min('01-01-001-01-01-01'));
        $this->assertSame('101011516', symid_min('01-01-001-01-05-16'));
        $this->assertSame('101011', symid_min('01-01-001-01'));

        $this->assertSame('S10000', symid_to_key('01-01-001-01-01-01'));
        $this->assertSame('S1005f', symid_to_key('01-01-001-01-06-16'));
        $this->assertSame('S36200', symid_to_key('04-05-005-02-01-01'));

        $this->assertSame('S100', symid_to_key('01-01-001-01'));
        $this->assertSame('S362', symid_to_key('04-05-005-02'));

        $this->assertSame('01-01-001-01-01-01', key_to_symid('S10000'));
        $this->assertSame('01-01-001-01-06-16', key_to_symid('S1005f'));
        $this->assertSame('04-05-005-02-01-01', key_to_symid('S36200'));

        $this->assertSame('01-01-001-01', key_to_symid('S100'));
        $this->assertSame('04-05-005-02', key_to_symid('S362'));
    }
}
