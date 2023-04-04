Feature:
    As an admin user
    I want to enable a service

    Scenario: As an admin user I am disabling service
        Given I am logged as "john.doe@example.com"
        When I go to "/dashboard/services/f855f0dc-cca5-41b6-abe7-3510acbca887/disable"
        Then I want to be redirected to "/dashboard/services/f855f0dc-cca5-41b6-abe7-3510acbca887"
        And I see entity "App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService" in the database:
        """
        {
            "id": "f855f0dc-cca5-41b6-abe7-3510acbca887",
            "status": false
        }
        """

    Scenario: As an admin user I am disabling non-existing service
        Given I am logged as "john.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/disable"
        Then I want to be redirected to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb"

    Scenario: As a normal user I am disabling service
        Given I am logged as "alice.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/disable"
        Then I want the response status code to be 403

    Scenario: As a normal` user I am disabling non-existing service
        Given I am logged as "alice.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/disable"
        Then I want the response status code to be 403

    Scenario: As an unauthorized user I am disabling service
        Given I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/disable"
        Then I want to be redirected to "/authorize"

    Scenario: As an unauthorized user I am disabling non-existing service
        Given I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/disable"
        Then I want to be redirected to "/authorize"
