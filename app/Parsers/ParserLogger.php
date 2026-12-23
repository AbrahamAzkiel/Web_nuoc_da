<?php

namespace App\Parsers;

/** Ghi log quá trình nhập dữ liệu catalog để dễ theo dõi lỗi. */
class ParserLogger
{
    public function log(string $v): void
    {
        dump($v);
    }
}
