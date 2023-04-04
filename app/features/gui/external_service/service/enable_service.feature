Feature:
    As an admin user
    I want to enable a service

    Scenario: As an admin user I am enabling service
        Given I am logged as "john.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/enable"
        Then I want to be redirected to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        And I see entity "App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "status": true
        }
        """

    Scenario: As an admin user I am enabling non-existing service
        Given I am logged as "john.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/enable"
        Then I want to be redirected to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb"

    Scenario: As a normal user I am enabling service
        Given I am logged as "alice.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/enable"
        Then I want the response status code to be 403

    Scenario: As a normal user I am enabling non-existing service
        Given I am logged as "alice.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/enable"
        Then I want the response status code to be 403

    Scenario: As an unauthorized user I am enabling service
        Given I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/enable"
        Then I want to be redirected to "/authorize"

    Scenario: As an unauthorized user I am enabling non-existing service
        Given I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/enable"
        Then I want to be redirected to "/authorize"
