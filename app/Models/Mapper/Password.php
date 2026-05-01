<?php

declare(strict_types=1);

namespace App\Models\Mapper;

use Attribute;
use Tempest\Database\Casters\EncryptedCaster;
use Tempest\Database\Serializers\EncryptedSerializer;
use Tempest\Mapper\ProvidesCaster;
use Tempest\Mapper\ProvidesSerializer;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class Password implements ProvidesSerializer
{
    public string $serializer {
        get => EncryptedSerializer::class;
    }
}
