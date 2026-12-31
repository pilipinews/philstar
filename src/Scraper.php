<?php

namespace Pilipinews\Website\Philstar;

use Pilipinews\Common\Article;
use Pilipinews\Common\ScraperInterface;
use Pilipinews\Common\AbstractScraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Scraper extends AbstractScraper implements ScraperInterface
{
    /**
     * @var string[]
     */
    protected $removables = array('#related_block');

    /**
     * Returns the contents of an article.
     *
     * @param string $link
     *
     * @return \Pilipinews\Common\Article
     */
    public function scrape($link)
    {
        $this->load($link);

        $this->remove($this->removables);

        if ($this->dom->filter('h1')->count() > 0)
        {
            $title = $this->getTitle('h1');
        }
        else
        {
            $title = $this->getTitle('#sports_title');
        }

        $selector = '#sports_article_writeup';

        $body = $this->getBody($selector);

        $html = $this->toText($body);

        return new Article($title, $html, $link);
    }
}
