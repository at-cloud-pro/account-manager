<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20230607000030 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Migrate email is confirmed user role to separate column';
    }

    public function up(Schema $schema): void
    {
        $queryBuilder = $this->connection->createQueryBuilder();
        $allUsers = $queryBuilder
            ->select('u.email, u.roles')
            ->from('user', 'u')
            ->executeQuery()
            ->fetchAllAssociative()
        ;

        foreach ($allUsers as ['email' => $email, 'roles' => $rolesJson]) {
            $roles = json_decode($rolesJson, true);

            if (!in_array('ROLE_EMAIL_VERIFIED', $roles)) {
                continue;
            }

            $clearedRoles = array_filter($roles, fn (string $role) => 'ROLE_EMAIL_VERIFIED' !== $role);
            $clearedRolesJson = json_encode(array_values($clearedRoles));

            $queryBuilder
                ->update('user', 'u')
                ->set('u.email_confirmed', true)
                ->where('u.email = :email')
                ->setParameter('email', $email)
                ->executeQuery()
            ;

            $sql = $queryBuilder
                ->update('user', 'u')
                ->set('u.roles', "'{$clearedRolesJson}'")
                ->where('u.email = :email')
                ->setParameter('email', $email)
                ->executeQuery()
            ;
        }
    }

    public function down(Schema $schema): void
    {
        $queryBuilder = $this->connection->createQueryBuilder();
        $allUsers = $queryBuilder
            ->select('u.email, u.roles, u.email_confirmed')
            ->from('user', 'u')
            ->executeQuery()
            ->fetchAllAssociative()
        ;

        foreach ($allUsers as ['email' => $email, 'roles' => $rolesJson, 'email_confirmed' => $confirmedInt]) {
            $roles = json_decode($rolesJson, true);

            if (0 === $confirmedInt) {
                continue;
            }

            $addedRoles = [...$roles, 'ROLE_EMAIL_VERIFIED'];
            $addedRolesJson = json_encode(array_values($addedRoles));

            $sql = $queryBuilder
                ->update('user', 'u')
                ->set('u.roles', "'{$addedRolesJson}'")
                ->where('u.email = :email')
                ->setParameter('email', $email)
                ->executeQuery()
            ;
        }
    }
}
