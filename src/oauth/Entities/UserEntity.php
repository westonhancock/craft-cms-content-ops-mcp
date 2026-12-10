<?php

declare(strict_types=1);

namespace westonhancock\editormcp\oauth\Entities;

use League\OAuth2\Server\Entities\UserEntityInterface;

class UserEntity implements UserEntityInterface
{
    /** @var non-empty-string */
    private readonly string $id;

    /**
     * league/oauth2-server 9 requires a string identifier. Version 8 accepts
     * one too, so the Craft user ID is always stored as a string.
     */
    public function __construct(int|string $id)
    {
        $id = (string) $id;
        if ($id === '') {
            throw new \InvalidArgumentException('User identifier cannot be empty');
        }
        $this->id = $id;
    }

    /** @return non-empty-string */
    public function getIdentifier(): string
    {
        return $this->id;
    }
}
