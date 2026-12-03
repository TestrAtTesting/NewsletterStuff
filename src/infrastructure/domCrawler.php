<?php
namespace Infrastructure;

use Symfony\Component\DomCrawler\Crawler;

class DomCrawler
{
    public function extractArticle(string $html, string $contentSel, array $excludeSelectors): array
    {
        if (trim($html) == '') {
            return ['', ''];
        }

        $crawler = new Crawler($html);

        $title = $crawler->filter('title')->count() > 0
            ? trim($crawler->filter('title')->text())
            : '';

        $nodes = $crawler->filter($contentSel);
        if ($nodes->count() == 0) {
            return [$title, ''];
        }

        if ($excludeSelectors != []) {
            $selector = implode(', ', $excludeSelectors);
            $nodes->filter($selector)->each(static function (Crawler $n): void {
                $el = $n->getNode(0);
                $el->parentNode?->removeChild($el);
            });
        }

        $out = '';
        foreach ($nodes as $n) {
            $out .= $n->ownerDocument->saveHTML($n);
        }
        return [$title, $out];
    }

    public function extractLinks(string $html, string $listUrl): array
    {
        $crawler = new Crawler($html);
        $links = [];

        if (str_contains($listUrl, 'stopgame.ru')) {
            $crawler->filter('div.list-view [data-key] a')->each(
                static function (Crawler $node) use (&$links): void {
                    $href = $node->attr('href');
                    if ($href == null || $href == '') return;
                    $links[] = str_starts_with($href, 'http') ? $href : 'https://stopgame.ru' . $href;
                }
            );
        }

        if (str_contains($listUrl, 'igromania.ru')) {
            $crawler->filter('a.ShelfCard_cardLink__mSxdR')->each(
                static function (Crawler $node) use (&$links): void {
                    $href = $node->attr('href');
                    if ($href == null || $href == '') return;
                    $links[] = str_starts_with($href, 'http') ? $href : 'https://www.igromania.ru' . $href;
                }
            );
        }

        return array_values(array_unique($links));
    }
}