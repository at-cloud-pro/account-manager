Feature:
    As an user
    I want to see account settings page with general tab

    Scenario: As an admin user I can change account language and region
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/settings/language-and-region/change-localization"
        Then I expect response status code to be 200

    Scenario: As an admin user I can change account language and region settings for other user
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/language-and-region/change-localization"
        Then I expect response status code to be 403

    Scenario: As a normal user I can change account language and region
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/language-and-region/change-localization"
        Then I expect response status code to be 200

    Scenario: As an unauthorized user I cannot can change someone account language and region
        When I go to "/en/account/a127c443-f049-4c56-9935-035f755146a5/settings/language-and-region/change-localization"
        Then I expect redirect to "/en/authorize"
