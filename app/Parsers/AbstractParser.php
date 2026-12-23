<?php

namespace App\Parsers;

use Symfony\Component\DomCrawler\Crawler;

/** Lớp nền cho các bộ nhập dữ liệu catalog từ nguồn ngoài (chức năng legacy). */
abstract class AbstractParser
{
    public function __construct(protected ParserLogger $logger)
    {
    }

    abstract protected function request(string $method, string $url): Crawler;

    protected function log(string $v): void
    {
        $this->logger->log($v);
    }
}
