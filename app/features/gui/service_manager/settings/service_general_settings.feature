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

    Scenario: As an service owner I see service settings general page
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/general"
        Then I expect response status code to be 200

    Scenario: As an service owner I see service settings general page
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings"
        Then I expect response status code to be 200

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
