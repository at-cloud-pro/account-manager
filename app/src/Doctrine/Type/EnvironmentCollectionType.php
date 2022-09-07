<?php

declare(strict_types=1);

namespace App\Doctrine\Type;

use App\Entity\ExternalServiceEnvironment;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\JsonType;
use Hoa\Iterator\Mock;

final class EnvironmentCollectionType extends JsonType
{
    public const NAME = 'environment_collection_type';

    /**
     * {@inheritdoc}
     */
    public function convertToDatabaseValue($value, AbstractPlatform $platform)
    {
        if (null === $value) {
            return null;
        }

        if (!$value instanceof ExternalServiceEnvironment) {
            return null;
        }
        
        parent::convertToDatabaseValue($value->toArray(), $platform);
    }

    /**
     * @inheritdoc
     * 
     * @return ExternalServiceEnvironment[]
     */
    public function convertToPHPValue($value, AbstractPlatform $platform)
    {
        if (null === $value || '' === $value) {
            return null;
        }

        if (is_resource($value)) {
            $value = stream_get_contents($value);
        }

        $environmentsArrays = parent::convertToPHPValue($value, $platform);
        
        if($environmentsArrays === null){
            return null;
        }
        
        $environmentsObjects = [];
        foreach ($environmentsArrays as $each){
            $environmentsObjects[] = ExternalServiceEnvironment::fromArray($each);
        }
        
        return $environmentsObjects;
    }

    public function getName(): string
    {
        return self::NAME;
    }
}
