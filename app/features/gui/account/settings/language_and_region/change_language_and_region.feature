Feature:
    As an user
    I want to see account settings page with general tab

    Scenario: As an admin user I can change account language and region
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/settings/language-and-region/change-localization"
        Then I expect response status code to be 200
        When I submit the "change_localization_settings" form with:
            | country  | GB |
            | language | en |
        Then I expect to be on "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/settings/language-and-region"
        Then I see entity "User" in the database:
        """
        {
            "id": "44ac01e2-25bd-4ca4-b709-cd09ff584d73",
            "appLanguage": "en",
            "country": "GB"
        }
        """

    Scenario: As an admin user I can change account language and region settings for other user
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/language-and-region/change-localization"
        Then I expect response status code to be 403

    Scenario: As a normal user I can change account language and region
        Given I am signed in as "alice.doe@example.com"
        Given I follow redirects
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/language-and-region/change-localization"
        Then I expect response status code to be 200
        Then I expect response status code to be 200
        When I submit the "change_localization_settings" form with:
            | country  | GB |
            | language | en |
        Then I expect to be on "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/language-and-region"
        Then I see entity "User" in the database:
        """
        {
            "id": "c8200823-04a2-4bb7-b0e1-563e02bb9dda",
            "appLanguage": "en",
            "country": "GB"
        }
        """

    Scenario: As a normal user I can change account language I am redirected to correct language version
        Given I am signed in as "alice.doe@example.com"
        Given I follow redirects
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/language-and-region/change-localization"
        Then I expect response status code to be 200
        When I submit the "change_localization_settings" form with:
            | country  | GB |
            | language | pl |
        Then I expect to be on "/pl/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/language-and-region"
        Then I see entity "User" in the database:
        """
        {
            "id": "c8200823-04a2-4bb7-b0e1-563e02bb9dda",
            "appLanguage": "pl",
            "country": "GB"
        }
        """

    Scenario: As a normal user I can withdraw from form
        Given I am signed in as "alice.doe@example.com"
        Given I follow redirects
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/language-and-region/change-localization"
        Then I expect response status code to be 200
        When I click "Cancel"
        Then I expect to be on "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/language-and-region"
        Then I see entity "User" in the database:
        """
        {
            "id": "c8200823-04a2-4bb7-b0e1-563e02bb9dda",
            "appLanguage": "en",
            "country": "US"
        }
        """

    Scenario: As an unauthorized user I cannot can change someone account language and region
        When I go to "/en/account/a127c443-f049-4c56-9935-035f755146a5/settings/language-and-region/change-localization"
        Then I expect redirect to "/en/authorize"
