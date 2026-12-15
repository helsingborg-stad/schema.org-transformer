<?php

require_once __DIR__ . '/../vendor/autoload.php';

use SchemaTransformer\IO\V2\HttpReader;
use SchemaTransformer\Loggers\TerminalLogger;
use SchemaTransformer\Paginators\WordpressPaginator;
use SchemaTransformer\Run\Factories\StorageFactory;
use SchemaTransformer\Run\Factories\WordpressBasicAuth;
use SchemaTransformer\Storage\TypesenseStorage\TypesenseCollection;
use SchemaTransformer\Transforms\Event\WPHeadLessEvents\WPHeadlessEventTransform;
use SchemaTransformer\Webhooks\Webhooks;

$id         = 'Event';
$logger     = new TerminalLogger($id);
$lockRunner = new \SchemaTransformer\LockRunner\LockRunner($id, $logger);
$options    = new \SchemaTransformer\Run\Cli\Options();

$lockRunner->lock();

$httpReaderPath = getenv('WP_EVENTS_API_URL');
$transformer    = new WPHeadlessEventTransform('WPH-');
$credentials    = getenv('WP_EVENTS_BASIC_AUTH');
$headers        = [ 'Content-Type' => 'application/json', 'Accept' => 'application/json' ];
$paginator      = new WordpressPaginator();
if ($credentials !== false) {
    $headers['Authorization'] = WordpressBasicAuth::headerValue($credentials);
    $paginator                = new WordpressPaginator($httpReaderPath);
}
$reader  = new HttpReader($httpReaderPath, $transformer, $headers, $paginator, $logger);
$storage = StorageFactory::create(
    target: $options->getTarget(),
    logger: $logger,
    options: [
        'collection'            => TypesenseCollection::Event,
        'collectionClearFilter' => ['filter_by' => 'x-created-by:=municipio://schema.org-transformer/wp-headless'],
    ],
);

(new \SchemaTransformer\LockRunner\LockRunner($id . '-update', $logger))->lock();
$storage->store($reader->read());

(new Webhooks(logger: $logger))->trigger(getenv('WP_EVENTS_MONITOR_URL'));
