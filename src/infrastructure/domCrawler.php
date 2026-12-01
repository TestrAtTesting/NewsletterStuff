<?php
namespace Infrastructure;

use Symfony\Component\DomCrawler\Crawler;

final class DomCrawler
{
    public static function closure(): \Closure
    {
        return static function (string $html, string $contentSel, array $excludeSelectors): array {
            if (trim($html) === '') {
                return ['', ''];
            }

            $crawler = new \Symfony\Component\DomCrawler\Crawler($html);

            $title = $crawler->filter('title')->count() > 0
                ? trim($crawler->filter('title')->text())
                : '';

            $nodes = $crawler->filter($contentSel);
            if ($nodes->count() === 0) {
                return [$title, ''];
            }

            if ($excludeSelectors !== []) {
                $selector = implode(', ', $excludeSelectors);
                $nodes->filter($selector)->each(static function (\Symfony\Component\DomCrawler\Crawler $n): void {
                    $el = $n->getNode(0);
                    $el->parentNode?->removeChild($el);
                });
            }

            $out = '';
            foreach ($nodes as $n) {
                $out .= $n->ownerDocument->saveHTML($n);
            }
            return [$title, $out];
        };
    }
}