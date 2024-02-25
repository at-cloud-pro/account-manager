Feature:
    As an admin user
    I want to remove environment for my service

    Scenario: As an admin user I can remove environment for existing service
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/remove"
        Then I expect redirect to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment"
        Then I do not see "ServiceEnvironment" with ID "4958ec02-a358-415a-b423-8ec6bc13fa33" in the database

    Scenario: As a service owner I can remove environment
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/remove"
        Then I expect redirect to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment"
        Then I do not see "ServiceEnvironment" with ID "4958ec02-a358-415a-b423-8ec6bc13fa33" in the database

    Scenario: As a service manager I can remove environment
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/remove"
        Then I expect redirect to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment"
        Then I do not see "ServiceEnvironment" with ID "4958ec02-a358-415a-b423-8ec6bc13fa33" in the database

    Scenario: As a normal user I cannot remove environment
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/remove"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot remove edit environment
        Given I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/remove"
        Then I expect redirect to "/en/authorize"
