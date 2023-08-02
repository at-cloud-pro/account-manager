<?php

declare(strict_types=1);

namespace App\Tests\helper\mock;

use App\AccountManager\Domain\Service\UserFactory\UserRegistrationSource;
use Symfony\Component\Uid\Uuid;

class MockUserFactory
{
    public static function getFirst(): MockUser
    {
        $id = Uuid::fromString('00000000-0000-0001-0000-000000000000');

        return new MockUser(
            $id,
            'Mock test user 1',
            'mock_test_user_1@example.com',
            [],
            UserRegistrationSource::FromAppFixtures
        );
    }

    public static function getSecond(): MockUser
    {
        $id = Uuid::fromString('00000000-0000-0002-0000-000000000000');

        return new MockUser(
            $id,
            'Mock test user 2',
            'mock_test_user_2@example.com',
            [],
            UserRegistrationSource::FromAppFixtures
        );
    }
}
