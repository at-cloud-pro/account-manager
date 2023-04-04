<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use Behat\Behat\Context\Context;
use Behat\Gherkin\Node\PyStringNode;
use Behat\Step\Given;
use Behat\Step\Then;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Assert;

final class DatabaseContext implements Context
{
    public function __construct(private readonly EntityManagerInterface $entityManager) { }

    /**
     * @param class-string $entityName
     * @param PyStringNode $entityData
     */
    #[Then('I see entity :entityName in the database:')]
    #[Then('I see entities :entityName in the database:')]
    public function iSeeInDatabaseTable(string $entityName, PyStringNode $entityData): void
    {
        $repository = $this->entityManager->getRepository($entityName);

        $criteria = json_decode($entityData->getRaw(), true);
        $entity = $repository->findOneBy($criteria);

        $message = sprintf(
            'Entity %s with parameters %s was not found in the database',
            $entityName,
            $entityData->getRaw()
        );
        Assert::assertNotNull($entity, $message);
    }
}
