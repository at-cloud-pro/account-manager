Feature:
    As a user
    I want to launch the service authorization wizard

    Scenario: As an admin user I launch the service authorization wizard
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 200

    Scenario: As an admin user I see 404 when the service does not exist
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 404

    Scenario: As a service owner I launch the service authorization wizard
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 200

    Scenario: As a service manager I launch the service authorization wizard
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 200

    Scenario: As a service owner I launch the service authorization wizard
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 200

    Scenario: As a normal user I cannot launch the service authorization wizard
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot launch the service authorization wizard
        Given I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect redirect to "/en/authorize"
