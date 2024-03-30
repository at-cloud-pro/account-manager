Feature:
    As a user
    I want to create the profile
    If I haven't done it before

    Scenario: I create profile as an unauthorized user
        When I go to "/en/profile/create"
        Then I expect redirect to "/en/authorize"

    Scenario: I do not have to create profile if I have it created already
        Given I go to "/en/authorize?service=mock_service_1"
        Given I submit the "sign_in_form" form with:
            | email    | john.doe@example.com |
            | password | awesomejoe           |
        And I expect to be on "/en/authorize/two-factor-authentication"
        When I submit two-factor authentication form with values:
        """
        {
            "_auth_code": "123456"
        }
        """
        Then I expect to be on url starting with "https://mock-domain-2.com/mock-url-2?token="

    Scenario: I create profile using id
        Given I go to "/en/authorize?service=mock_service_1"
        Then I submit the "sign_in_form" form with:
            | email    | albert.doe@example.com |
            | password | awesomealbert          |
        And I expect to be on url starting with "/en/profile/create"
        Then I submit the "create_profile" form with:
            | type | id |
        Then I expect to be on url starting with "https://mock-domain-2.com/mock-url-2?token="
        And I see entity "Profile" in the database:
        """
        {
            "user": "a127c443-f049-4c56-9935-035f755146a5",
            "identifierType": "id"
        }
        """

    Scenario: I create profile using email
        When I go to "/en/authorize?service=mock_service_1"
        Then I submit the "sign_in_form" form with:
            | email    | albert.doe@example.com |
            | password | awesomealbert          |
        And I expect to be on url starting with "/en/profile/create"
        Then I submit the "create_profile" form with:
            | type | email |
        Then I expect to be on url starting with "https://mock-domain-2.com/mock-url-2?token="
        And I see entity "Profile" in the database:
        """
        {
            "user": "a127c443-f049-4c56-9935-035f755146a5",
            "identifierType": "email",
            "identifierValue": "albert.doe@example.com"
        }
        """

