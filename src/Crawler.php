<?php

namespace Pilipinews\Website\Philstar;

use Pilipinews\Common\AbstractCrawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Crawler extends AbstractCrawler
{
    /**
     * @var string
     */
    protected $link = 'https://www.philstar.com/rss/headlines';

    /**
     * @var string
     */
    protected $base = 'https://www.philstar.com';

    /**
     * Returns an array of articles to scrape.
     *
     * @return string[]
     */
    public function crawl()
    {
        return $this->getRss($this->link, $this->base);
    }
}
