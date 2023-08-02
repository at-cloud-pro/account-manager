<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command\UpdateBillingData;

use App\AccountManager\Application\Command\UpdateBillingData\UpdateBillingDataCommand;
use App\AccountManager\Application\Command\UpdateBillingData\UpdateBillingDataHandler;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\UserBillingData;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\AccountManager\Application\Command\UpdateBillingData\UpdateBillingDataHandler
 */
final class UpdateBillingDataHandlerTest extends TestCase
{
    public function testCorrectMethodsAreUsed(): void
    {
        $id = Uuid::v4();

        $billingDataMock = new UserBillingData(
            "Test Street \nTest City \nTestCountry",
            'Test Company Name',
            'testTaxID',
            'testCourtID'
        );

        $userMock = $this->createMock(User::class);
        $userMock
            ->expects(self::once())
            ->method('updateBillingData')
            ->with($billingDataMock)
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
