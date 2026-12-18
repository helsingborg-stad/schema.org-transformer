<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\TixEvents\Mappers;

use Municipio\Schema\Schema;
use Municipio\Schema\Event;
use SchemaTransformer\Transforms\Event\TixEvents\Fixups\MapPurchaseDomainInterface;
use SchemaTransformer\Transforms\Event\TixEvents\Fixups\NullMapPurchaseDomain;

class MapOffers extends AbstractTixDataMapper
{
    public function __construct(private ?bool $includeProducts = false, private MapPurchaseDomainInterface $mapPurchaseDomain = new NullMapPurchaseDomain())
    {
        parent::__construct();
    }

    public function map(Event $event, array $data): Event
    {
        return $event->offers(
            array_merge(
                $this->tryCreatePurchaseOffers($data) ?? [],
                $this->includeProducts ? ($this->tryCreateProductOffers($data) ?? []) : []
            ),
        );
    }

    private function tryCreatePurchaseOffers(array $data): ?array
    {
        // Iterate eagerly to find the first date with purchase and prices
        foreach ($this->getValidDatesFromSource($data) as $date) {
            $offers = $this->tryCreatePurchaseOffersFromDateLikeObject($data, $date);
            if ($offers !== null) {
                return $offers;
            }
        }
        // Test if event group itself has purchase and prices
        return $this->tryCreatePurchaseOffersFromDateLikeObject($data, $data); // No valid offers found
    }

    private function tryCreatePurchaseOffersFromDateLikeObject(array $data, $dateLike = null): ?array
    {
        // Iterate eagerly to find the first date with products and prices
        $purchaseUrls = array_filter(
            $dateLike['PurchaseUrls'] ?? [],
            fn ($d) => $d['Culture'] === 'sv-SE'
        );
        if (empty($purchaseUrls)) {
            return null;
        }
            $prices = $dateLike['Prices'] ?? null;
        if (empty($prices)) {
            return null;
        }

        foreach ($purchaseUrls as $purchaseUrl) {
            return [
                Schema::offer()
                    ->availabilityStarts(self::formatDate($dateLike['OnlineSaleStart'] ?? null))
                    ->availabilityEnds(self::formatDate($dateLike['OnlineSaleEnd'] ?? null))
                    ->url(
                        $this->mapPurchaseDomain->mapPurchaseUrl($data, $purchaseUrl['Link'] ?? null)
                    )
                    ->mainEntityOfPage(
                        $this->mapPurchaseDomain->mapPurchaseUrl($data, $purchaseUrl['Link'] ?? null)
                    )

                ->priceSpecification(
                    array_values(
                        array_map(
                            fn ($p) => Schema::priceSpecification()
                                    ->name($p['TicketType'] ?? null)
                                    ->description($p['TicketType'] ?? null)
                                    ->priceCurrency('SEK')
                                    ->price(
                                        array_filter(
                                            array_values(
                                                array_map(
                                                    fn ($pp) => $pp['Price'] ?? null,
                                                    $p['Prices'] ?? []
                                                )
                                            ),
                                            fn ($val) => is_numeric($val)
                                        )[0] ?? null
                                    ),
                            $prices
                        )
                    )
                )
            ];
        }
        return null;
    }

    private function tryCreateProductOffers(array $data): ?array
    {
        // Iterate eagerly to find the first date with products
        foreach ($this->getValidDatesFromSource($data) as $date) {
            $offers = $this->tryCreateProductOffersFromDateLikeObject($data, $date);
            if ($offers !== null) {
                return $offers;
            }
        }
        // Test if event group itself has products
        return $this->tryCreateProductOffersFromDateLikeObject($data, $data); // No valid offers found
    }

    private function tryCreateProductOffersFromDateLikeObject(array $data, mixed $dateLike): ?array
    {
        $productPurchaseUrls = array_filter(
            $dateLike['ProductPurchaseUrls'] ?? [],
            fn ($d) => $d['Culture'] === 'sv-SE'
        );
        if (empty($productPurchaseUrls)) {
            return null;
        }
        $products = $dateLike['Products'] ?? null;
        if (empty($products)) {
            return null;
        }

        $link = $productPurchaseUrls[0]['Link'] ?? null;

        foreach ($products as $product) {
            return [
                Schema::offer()
                    ->url($this->mapPurchaseDomain->mapPurchaseUrl($data, $link))
                    ->mainEntityOfPage($this->mapPurchaseDomain->mapPurchaseUrl($data, $link))
                    ->name($product['Name'] ?? null)
                    ->description($product['Description'] ?? null)
                    ->priceSpecification(
                        Schema::priceSpecification()
                            ->name($product['Name'] ?? null)
                            ->description($product['Description'] ?? null)
                            ->price($product['Price'] ?? null)
                            ->priceCurrency('SEK')
                    )
                    ->image(
                        ($product['ProductImagePath'] ?? null) ?
                            Schema::imageObject()
                                ->name($product['Name'] ?? null)
                                ->description($product['Name'] ?? null)
                                ->caption($product['Name'] ?? null)
                                ->url($product['ProductImagePath'] ?? null)
                         : null
                    )
                ];
        }
        return null;
    }
}
