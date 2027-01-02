<?php

namespace Pilipinews\Website\Philstar;

use Pilipinews\Website\Philstar\Fixture\Crawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class CrawlerTest extends Testcase
{
    /**
     * @var \Pilipinews\Website\Philstar\Fixture\Crawler
     */
    protected $self;

    /**
     * Initializes the crawler instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Crawler;
    }

    /**
     * @return void
     */
    public function test_passed_if_links_are_crawled()
    {
        $expect = array(
            'https://www.philstar.com/headlines/2027/01/01/1/one',
            'https://www.philstar.com/sports/2027/01/01/2/two',
        );

        $actual = $this->self->crawl();

        $this->assertEquals($expect, $actual);
    }
}
