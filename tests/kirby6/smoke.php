<?php

use Bnomei\APIRecords;
use Bnomei\APIRecordsPage;
use Composer\InstalledVersions;
use Kirby\Cms\App;

require __DIR__.'/vendor/autoload.php';

$version = InstalledVersions::getPrettyVersion('getkirby/cms');
$kirby = new App([
    'roots' => ['index' => dirname(__DIR__)],
]);

if ($kirby->plugin('bnomei/api-pages') === null) {
    throw new RuntimeException('Kirby did not load the API Pages plugin.');
}

$page = new class(['slug' => 'api-smoke']) extends APIRecordsPage
{
    public function recordsConfig(): array
    {
        return [
            'cache' => false,
            'query' => 'items',
            'map' => [
                'title' => 'name',
                'content' => ['summary' => 'details.description'],
            ],
        ];
    }

    public function records(): APIRecords
    {
        return new class($this) extends APIRecords
        {
            public function fetch(?string $after = null): array
            {
                return ['items' => [
                    ['name' => 'First Record', 'details' => ['description' => 'Mapped from the API']],
                    ['name' => 'Second Record', 'details' => ['description' => 'Another record']],
                ]];
            }
        };
    }
};

$children = $page->children();
$child = $children->find('api-smoke/first-record');

if ($children->count() !== 2 || $child?->parent() !== $page ||
    $child->title()->value() !== 'First Record' || $child->content()->get('summary')->value() !== 'Mapped from the API') {
    throw new RuntimeException('API records did not become Kirby child pages with mapped content.');
}

echo "Kirby {$version}: plugin loaded and two API records became virtual child pages.\n";
