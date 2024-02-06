Feature:
    As an admin user
    I want to enable a service

    Scenario: As an admin user I am disabling service
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/disable"
        Then I expect redirect to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings"
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "status": false
        }
        """

    Scenario: As an admin user I am disabling non-existing service
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/disable"
        Then I expect response status code to be 404

    Scenario: As an service owner I am disabling service
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/disable"
        Then I expect redirect to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings"
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "status": false
        }
        """

    Scenario: As an service owner I am disabling non-existing service
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/disable"
        Then I expect response status code to be 404

    Scenario: As a service manager user I am disabling service
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/disable"
        Then I expect redirect to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings"
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "status": false
        }
        """

    Scenario: As a service manager I am disabling non-existing service
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/disable"
        Then I expect response status code to be 404

    Scenario: As a normal user I am disabling service
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/disable"
        Then I expect response status code to be 403

    Scenario: As a normal` user I am disabling non-existing service
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/disable"
        Then I expect response status code to be 404

    Scenario: As an unauthorized user I am disabling service
        Given I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/disable"
        Then I expect redirect to "/en/authorize"

    Scenario: As an unauthorized user I am disabling non-existing service
        Given I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/disable"
        Then I expect response status code to be 404
