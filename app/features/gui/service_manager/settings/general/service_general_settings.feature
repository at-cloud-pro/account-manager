Feature:
    As an user
    I want to see service settings page with general tab

    Scenario: As an admin user I see service settings general page
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/f855f0dc-cca5-41b6-abe7-3510acbca887/settings/general"
        Then I expect response status code to be 200

    Scenario: As an admin user I see service settings general page
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/f855f0dc-cca5-41b6-abe7-3510acbca887/settings"
        Then I expect response status code to be 200

    Scenario: As a service owner I see service settings general page
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/general"
        Then I expect response status code to be 200

    Scenario: As a service owner I see service settings general page
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings"
        Then I expect response status code to be 200

    Scenario: As a service manager I see service settings general page
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/general"
        Then I expect response status code to be 200

    Scenario: As a service manager I see service settings general page
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings"
        Then I expect response status code to be 200

    Scenario: As a service manager I cannot see settings general page of service that I do not manage
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/e01ab6f5-782d-4af2-a188-56d14958d986/settings/general"
        Then I expect response status code to be 403

    Scenario: As a service manager I cannot see settings general page of service that I do not manage
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/e01ab6f5-782d-4af2-a188-56d14958d986/settings"
        Then I expect response status code to be 403

    Scenario: As a normal user I see service settings general page
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/f855f0dc-cca5-41b6-abe7-3510acbca887/settings/general"
        Then I expect response status code to be 403

    Scenario: As a normal user I see service settings general page
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/f855f0dc-cca5-41b6-abe7-3510acbca887/settings"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot see service settings general page
        When I go to "/en/service/f855f0dc-cca5-41b6-abe7-3510acbca887/settings/general"
        Then I expect redirect to "/en/authorize"

    Scenario: As an unauthorized user I cannot see service settings general page
        When I go to "/en/service/f855f0dc-cca5-41b6-abe7-3510acbca887/settings"
        Then I expect redirect to "/en/authorize"
