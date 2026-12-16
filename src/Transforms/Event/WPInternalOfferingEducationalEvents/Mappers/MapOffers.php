<?php

declare(strict_types=1);

namespace SchemaTransformer\Transforms\Event\WPInternalOfferingEducationalEvents\Mappers;

use Municipio\Schema\EducationEvent;
use Municipio\Schema\Schema;

class MapOffers extends AbstractWPInternalOfferingEducationalEventMapper
{
    public const DEFAULT_REGISTRATION_DEADLINE_INFO = 'Sista anmälningsdag';
    public function map(EducationEvent $educationEvent, array $data): EducationEvent
    {
        return $educationEvent->offers(
            array_values(
                array_merge(
                    $this->mapPriceListOffers($data),
                    $this->mapRegistrationDeadlineOffers($data)
                )
            )
        );
    }

    private function mapRegistrationDeadlineOffers(array $data): array
    {
        return array_values(
            array_filter(
                array_map(
                    fn($deadline) => is_array($deadline) && !empty($deadline['date'] ?? null)
                        ? Schema::offer()
                            ->name(self::assumeString($deadline['deadlineLabel'] ?? null))
                            ->description(
                                self::coalesce(self::assumeString($data['acf']['registrationDeadlineInfo'] ?? null), self::DEFAULT_REGISTRATION_DEADLINE_INFO)
                            )
                                ->url(self::assumeString($data['acf']['registrationUrl'] ?? null))
                                ->availabilityEnds(self::tryMapDate($deadline['date'] ?? null))
                                : null,
                    self::assumeArray($data['acf']['registrationDeadlines'] ?? [])
                )
            )
        );
    }

    private function mapPriceListOffers(array $data): array
    {
        return array_values(
            array_filter(
                array_map(
                    fn($price) => is_array($price) && is_numeric($price['price'] ?? null)
                        ? Schema::offer()
                            ->priceSpecification(
                                Schema::priceSpecification()
                                    ->name(self::assumeString($price['priceLabel'] ?? null))
                                    ->price($price['price'])
                                    ->priceCurrency('SEK')
                            )
                            ->name(self::assumeString($price['priceLabel'] ?? null))
                            ->description(self::assumeString($data['acf']['priceInfo'] ?? null))
                            ->url(self::assumeString($data['acf']['registrationUrl'] ?? null))
                        : null,
                    self::assumeArray($data['acf']['pricesList'] ?? [])
                )
            )
        );
    }
}
