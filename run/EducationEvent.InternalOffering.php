<?php

require_once __DIR__ . '/../vendor/autoload.php';

use SchemaTransformer\IO\V2\HttpReader;
use SchemaTransformer\Loggers\TerminalLogger;
use SchemaTransformer\Paginators\WordpressPaginator;
use SchemaTransformer\Run\Factories\StorageFactory;
use SchemaTransformer\Storage\TypesenseStorage\TypesenseCollection;
use SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\WPInternalOfferingEducationalEventTransform;
use SchemaTransformer\Webhooks\Webhooks;

$id         = 'WPInternalOfferingEducationalEvents';
$logger     = new TerminalLogger($id);
$lockRunner = new \SchemaTransformer\LockRunner\LockRunner($id, $logger);
$options    = new \SchemaTransformer\Run\Cli\Options();

$lockRunner->lock();

$httpReaderPath = getenv('WP_INTERNAL_OFFERING_EDUCATIONAL_EVENTS_PATH');
$transformer    = new WPInternalOfferingEducationalEventTransform('wpioee-');
$reader         = new HttpReader($httpReaderPath, $transformer, [ 'Content-Type' => 'application/json', 'Accept' => 'application/json', ], new WordpressPaginator(), $logger);
$storage        = StorageFactory::create(
    target: $options->getTarget(),
    logger: $logger,
    options: [
        'collection'            => TypesenseCollection::EducationalEventTest,
        'collectionClearFilter' => ['filter_by' => 'x-created-by:=municipio://schema.org-transformer/wp-internal-offering-educational-events'],
    ],
);

$storage->store($reader->read());

(new Webhooks(logger: $logger))->trigger(getenv('WP_INTERNAL_OFFERING_EDUCATIONAL_EVENTS_MONITOR_URL'));
