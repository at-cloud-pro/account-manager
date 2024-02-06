Feature:
    As an admin user
    I want to remove service

    Scenario: As an admin user I can remove service
        Given I follow redirects
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/remove"
        Then I expect to be on "/en/service"
        Then I do not see "Service" with ID "942374d2-57d5-4deb-80c6-68713b3dbcd9" in the database
        Then I do not see "ServiceEnvironment" with ID "4958ec02-a358-415a-b423-8ec6bc13fa33" in the database
        Then I do not see "ServiceEnvironment" with ID "a0c2c599-6f8c-481c-8f7b-1c4a2c64da24" in the database
        Then I do not see "Profile" with ID "a0c2c599-6f8c-481c-8f7b-1c4a2c64da24" in the database
        Then I do not see "Profile" with ID "a0c2c599-6f8c-481c-8f7b-1c4a2c64da24" in the database

    Scenario: As an admin user I remove non-existing service
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/remove"
        Then I expect response status code to be 404

    Scenario: As a service owner I can remove service
        Given I follow redirects
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/remove"
        Then I expect to be on "/en/service"
        Then I do not see "Service" with ID "942374d2-57d5-4deb-80c6-68713b3dbcd9" in the database
        Then I do not see "ServiceEnvironment" with ID "4958ec02-a358-415a-b423-8ec6bc13fa33" in the database
        Then I do not see "ServiceEnvironment" with ID "a0c2c599-6f8c-481c-8f7b-1c4a2c64da24" in the database
        Then I do not see "Profile" with ID "a0c2c599-6f8c-481c-8f7b-1c4a2c64da24" in the database
        Then I do not see "Profile" with ID "a0c2c599-6f8c-481c-8f7b-1c4a2c64da24" in the database

    Scenario: As a service owner I remove non-existing service
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/remove"
        Then I expect response status code to be 404

    Scenario: As a service manager I remove service
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/remove"
        Then I expect response status code to be 403

    Scenario: As a service manager I remove non-existing service
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/remove"
        Then I expect response status code to be 404

    Scenario: As a normal user I remove service
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/remove"
        Then I expect response status code to be 403

    Scenario: As a normal user I remove non-existing service
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/remove"
        Then I expect response status code to be 404

    Scenario: As an unauthorized user I remove service
        Given I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/remove"
        Then I expect redirect to "/en/authorize"

    Scenario: As an unauthorized user I remove non-existing service
        Given I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/remove"
        Then I expect response status code to be 404
