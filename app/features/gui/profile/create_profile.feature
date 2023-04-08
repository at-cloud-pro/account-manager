Feature:
    As a user
    I want to create the profile
    If I haven't done it before

    Scenario: I create profile as an unauthorized user
        When I go to "/gather_identifier_type"
        Then I expect redirect to "/authorize"

    Scenario: I do not have to create profile if I have it created already
        Given I go to "/authorize?service=mock_service_1"
        Given I submit the "sign_in_form" form with:
            | email    | john.doe@example.com |
            | password | awesomejoe           |
        Then I expect to be on url starting with "https://mock-domain-1.com/mock-url-2?token="

    Scenario: I create profile using id
        Given I go to "/authorize?service=mock_service_1"
        Then I submit the "sign_in_form" form with:
            | email    | alice.doe@example.com |
            | password | awesomealice           |
        And I expect to be on url starting with "/gather_identifier_type"
        Then I submit the "create_profile" form with:
            | type | id |
        Then I expect to be on url starting with "https://mock-domain-1.com/mock-url-2?token="
        And I see entity "Profile" in the database:
        """
        {
            "user": "c8200823-04a2-4bb7-b0e1-563e02bb9dda",
            "identifierType": "id"
        }
        """

    Scenario: I create profile using email
        When I go to "/authorize?service=mock_service_1"
        Then I submit the "sign_in_form" form with:
            | email    | alice.doe@example.com |
            | password | awesomealice           |
        And I expect to be on url starting with "/gather_identifier_type"
        Then I submit the "create_profile" form with:
            | type | email |
        Then I expect to be on url starting with "https://mock-domain-1.com/mock-url-2?token="
        And I see entity "Profile" in the database:
        """
        {
            "user": "c8200823-04a2-4bb7-b0e1-563e02bb9dda",
            "identifierType": "email",
            "identifierValue": "alice.doe@example.com"
        }
        """

