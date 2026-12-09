<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\TixEvents\Fixups;

class NullMapPurchaseDomain implements MapPurchaseDomainInterface
{
    public function mapPurchaseUrl(array $data, ?string $url): ?string
    {
        return $url;
    }
}
