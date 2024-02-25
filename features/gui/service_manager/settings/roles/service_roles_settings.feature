Feature:
    As an user
    I want to see service settings page with roles tab

    Scenario: As an admin user I see service settings roles page (service has roles disabled)
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        Then I expect response status code to be 200

    Scenario: As an admin user I see service settings roles page (service has roles enabled)
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        Then I expect response status code to be 200

    Scenario: As an service owner I see service settings roles page (service has roles disabled)
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        Then I expect response status code to be 200

    Scenario: As an service owner I see service settings roles page (service has roles enabled)
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        Then I expect response status code to be 200

    Scenario: As an service manager I see service settings roles page (service has roles disabled)
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        Then I expect response status code to be 200

    Scenario: As an service manager I see service settings roles page (service has roles enabled)
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        Then I expect response status code to be 200

    Scenario: As a regular user I cannot see service settings roles page (service has roles disabled)
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        Then I expect response status code to be 403

    Scenario: As a regular user I cannot see service settings roles page (service has roles disabled)
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        Then I expect response status code to be 403

    Scenario: As a unauthorized user I cannot see service settings roles page (service has roles disabled)
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        Then I expect redirect to "/en/authorize"

    Scenario: As an unauthorized user I cannot see service settings roles page (service has roles enabled)
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        Then I expect redirect to "/en/authorize"
