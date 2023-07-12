Feature:
    As a user
    I want to see the service profiles

    Scenario: As an admin user I see the service profiles
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/profiles"
        Then I expect response status code to be 200

    Scenario: As a service owner I see the service profiles
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/profiles"
        Then I expect response status code to be 200

    Scenario: As a service manager I see the service profiles
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/profiles"
        Then I expect response status code to be 200

    Scenario: As a service owner I see the my service profiles
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/profiles"
        Then I expect response status code to be 200

    Scenario: As a normal user I cannot see the service profiles
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/profiles"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I am redirected to sign in page
        Given I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/profiles"
        Then I expect redirect to "/en/authorize"
