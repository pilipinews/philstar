<?php

namespace Pilipinews\Website\Philstar\Fixture;

use Pilipinews\Website\Philstar\Crawler as BaseCrawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Crawler extends BaseCrawler
{
    /**
     * Returns the raw HTML of the specified link.
     *
     * @param string $link
     *
     * @return string
     */
    protected function request($link)
    {
        /** @var string */
        $html = file_get_contents(__DIR__ . '/Plates/feed.xml');

        return $html;
    }
}
