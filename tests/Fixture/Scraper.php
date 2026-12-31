<?php

namespace Pilipinews\Website\Philstar\Fixture;

use Pilipinews\Common\Parser;
use Pilipinews\Website\Philstar\Scraper as BaseScraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Scraper extends BaseScraper
{
    /**
     * Initializes the crawler from a recorded fixture.
     *
     * @param string $link
     *
     * @return void
     */
    protected function load($link)
    {
        $file = 'article.html';

        if (strpos($link, 'legacy') !== false)
        {
            $file = 'legacy.html';
        }

        /** @var string */
        $html = file_get_contents(__DIR__ . '/Plates/' . $file);

        $this->dom = Parser::newDom($html);
    }
}
