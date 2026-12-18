<?php

require_once __DIR__ . '/../vendor/autoload.php';

use SchemaTransformer\IO\V2\HttpReader;
use SchemaTransformer\Loggers\TerminalLogger;
use SchemaTransformer\Paginators\WordpressPaginator;
use SchemaTransformer\Run\Factories\StorageFactory;
use SchemaTransformer\Storage\TypesenseStorage\TypesenseCollection;
use SchemaTransformer\Transforms\Event\TixEvents\TixEventTransform;
use SchemaTransformer\Webhooks\Webhooks;

$id         = 'Event.tix';
$logger     = new TerminalLogger($id);
$lockRunner = new \SchemaTransformer\LockRunner\LockRunner($id, $logger);
$options    = new \SchemaTransformer\Run\Cli\Options();

$lockRunner->lock();

$httpReaderPath = getenv('TIX_EVENTS_API_URL');
$transformer    = (new TixEventTransform('TIX'))
    ->withFilters([
        // fn($item) => !str_starts_with($item['Name'] ?? '', 'Sofiero Entré'),
        // fn($item) => !str_starts_with($item['Name'] ?? '', 'Terrasspaket'),
    ])
    ->withPurchaseDomainForOrganization('Helsingborgs Konserthus', 'https://biljett.helsingborgskonserthus.se')
    ->withPurchaseDomainForOrganization('Sofiero slott & slottsträdgård', 'https://biljett.sofiero.se')
    ->withPurchaseDomainForOrganization('Helsingborgs stadsteater', 'https://biljett.helsingborgsstadsteater.se')
    ->withPurchaseDomainForOrganization('Helsingborg Arena', 'https://biljett.helsingborgarenaochscen.se');

$reader  = new HttpReader($httpReaderPath, $transformer, [ 'Content-Type' => 'application/json', 'Accept' => 'application/json', ], new WordpressPaginator(), $logger);
$storage = StorageFactory::create(
    target: $options->getTarget(),
    logger: $logger,
    options: [
        'collection'            => TypesenseCollection::Event,
        'collectionClearFilter' => ['filter_by' => 'x-created-by:=municipio://schema.org-transformer/tix'],
    ],
);

(new \SchemaTransformer\LockRunner\LockRunner($id . '-update', $logger))->lock();
$storage->store($reader->read());

(new Webhooks(logger: $logger))->trigger(getenv('TIX_EVENTS_MONITOR_URL'));
