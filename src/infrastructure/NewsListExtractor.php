<?php
namespace Infrastructure;

class NewsListExtractor
{
    public function __construct(private DomCrawler $crawler) {}

    public function fetchLinks(string $listUrl): array
    {
        $context = stream_context_create([
            'http' => [
                'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36\r\n",
                'timeout' => 15,
                'ignore_errors' => true,
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);

        $html = @file_get_contents($listUrl, false, $context);

        if ($html == false) {
            throw new \RuntimeException("Failed to load news list: {$listUrl}");
        }

        return $this->crawler->extractLinks($html, $listUrl);
    }
}