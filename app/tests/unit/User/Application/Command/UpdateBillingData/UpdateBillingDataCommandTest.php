<?php

declare(strict_types=1);

namespace App\Tests\unit\User\Application\Command\UpdateBillingData;

use App\User\Application\Command\UpdateBillingData\UpdateBillingDataCommand;
use App\User\Application\Command\UpdateBillingData\UpdateBillingDataHandler;
use App\User\Domain\Store\UserStoreInterface;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @coversNothing
 */
final class UpdateBillingDataCommandTest extends TestCase
{
    public function testCorrectMethodsAreUsed(): void
    {
        $id = Uuid::v4();

        $userMock = $this->createMock(User::class);
        $userMock
            ->expects(self::once())
            ->method('setBillingAddress')
            ->with("Test Street \nTest City \nTestCountry")
        ;
        $userMock
            ->expects(self::once())
            ->method('setBillingTaxIdentifier')
            ->with('testTaxID')
        ;
        $userMock
            ->expects(self::once())
            ->method('setBillingCompanyName')
            ->with('Test Company Name')
        ;
        $userMock
            ->expects(self::once())
            ->method('setBillingCourtRegistryIdentifier')
            ->with('testCourtID')
        ;

        $userStoreMock = $this->createMock(UserStoreInterface::class);
        $userStoreMock
            ->expects(self::once())
            ->method('get')
            ->with($id)
            ->willReturn($userMock)
        ;

        $userStoreMock
            ->expects(self::once())
            ->method('store')
        ;

        $commandMock = new UpdateBillingDataCommand($id);
        $commandMock->courtRegistryIdentifier = 'testCourtID';
        $commandMock->taxIdentifier = 'testTaxID';
        $commandMock->address = "Test Street \nTest City \nTestCountry";
        $commandMock->companyName = 'Test Company Name';

        $sut = new UpdateBillingDataHandler($userStoreMock);
        $sut($commandMock);
    }
}
