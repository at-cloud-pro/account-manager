<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Command\UpdateBillingData;

use App\AccountManager\Application\Command\UpdateBillingData\UpdateBillingDataCommand;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\UserBillingData;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\AccountManager\Application\Command\UpdateBillingData\UpdateBillingDataCommand
 */
final class UpdateBillingDataCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $id = Uuid::fromString('7de8bf64-3932-416d-bc35-56ffdfa89533');

        $command = new UpdateBillingDataCommand($id);

        $this->assertEquals($id, $command->userId);
        $this->assertNull($command->address);
        $this->assertNull($command->companyName);
        $this->assertNull($command->taxIdentifier);
        $this->assertNull($command->courtRegistryIdentifier);
    }

    public function testCreationFromUser(): void
    {
        $billingData = new UserBillingData(
            'address',
            'company_name',
            'tax_id',
            'court_registry_id'
        );

        $userMock = $this->createStub(User::class);
        $userMock
            ->method('getId')
            ->willReturn(Uuid::fromString('7de8bf64-3932-416d-bc35-56ffdfa89533'))
        ;
        $userMock
            ->method('getBillingData')
            ->willReturn($billingData)
        ;

        $command = UpdateBillingDataCommand::fromUser($userMock);

        $this->assertEquals(Uuid::fromString('7de8bf64-3932-416d-bc35-56ffdfa89533'), $command->userId);
        $this->assertEquals('address', $command->address);
        $this->assertEquals('company_name', $command->companyName);
        $this->assertEquals('tax_id', $command->taxIdentifier);
        $this->assertEquals('court_registry_id', $command->courtRegistryIdentifier);
    }
}
