<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\TixEvents\Fixups;

interface MapPurchaseDomainInterface
{
    public function mapPurchaseUrl(array $data, ?string $url): ?string;
}
