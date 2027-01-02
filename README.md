# Philippine Star

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

A crawler and scraper for the [Philippine Star](https://www.philstar.com/) website.

## Installation

Install `Philippine Star` via [Composer](https://getcomposer.org/):

``` bash
$ composer require pilipinews/philstar
```

## Basic usage

```php
use Pilipinews\Website\Philstar\Scraper;

$scraper = new Scraper();
$article = $scraper->scrape('https://www.philstar.com/...');

echo $article->getTitle();
echo $article->getBody();
echo $article->getPost();
```

## Changelog

Please see [CHANGELOG][link-changelog] for more recent changes and latest updates.

## Contributing

See [CONTRIBUTING][link-contributing] on how to contribute to the project.

## License

The MIT License (MIT). Please see [LICENSE][link-license] for more information.

[ico-build]: https://img.shields.io/github/actions/workflow/status/pilipinews/philstar/build.yml?style=flat-square
[ico-coverage]: https://img.shields.io/codecov/c/github/pilipinews/philstar?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/pilipinews/philstar.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-version]: https://img.shields.io/packagist/v/pilipinews/philstar.svg?style=flat-square

[link-build]: https://github.com/pilipinews/philstar/actions
[link-changelog]: https://github.com/pilipinews/philstar/blob/master/CHANGELOG.md
[link-contributing]: https://github.com/pilipinews/philstar/blob/master/CONTRIBUTING.md
[link-coverage]: https://app.codecov.io/gh/pilipinews/philstar
[link-downloads]: https://packagist.org/packages/pilipinews/philstar
[link-license]: https://github.com/pilipinews/philstar/blob/master/LICENSE.md
[link-packagist]: https://packagist.org/packages/pilipinews/philstar
