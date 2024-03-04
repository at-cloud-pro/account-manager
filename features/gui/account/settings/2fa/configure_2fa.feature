
Feature:
    As an user
    I want to configure 2fa for an account

    Scenario: As a normal user I can configure my 2FA
        Given I am signed in as "rick.doe@example.com"
        And I follow redirects
        When I go to "/en/account/me/settings/two-factor-authentication/token/start-configuring"
        Then I expect response status code to be 200
        When I click "I have an app"
        Then I expect to be on "/en/account/me/settings/two-factor-authentication/token/show-qr-code"
        And I expect response status code to be 200
        And I see entity "User" in the database:
        """
        {
            "id": "44a556d0-64fb-45dd-b320-082fc02ab8af",
            "totpSecret": "FDFF3DET2XMVDDBPWCRNBKE22KZUAL4R2RREMPWU2CLJ3B4DLVMQ",
            "totpSuccessfullyConfiguredAt": null
        }
        """
        When I submit the "confirm_two_factor_authentication_code" form with:
            | code | 123456 |
        Then I expect to be on "/en/account/44a556d0-64fb-45dd-b320-082fc02ab8af/settings/two-factor-authentication"
        And I expect response status code to be 200

    Scenario: As an user I can configure my 2FA and reenter the code if first try is mistaken
        Given I am signed in as "rick.doe@example.com"
        And I follow redirects
        When I go to "/en/account/me/settings/two-factor-authentication/token/start-configuring"
        Then I expect response status code to be 200
        When I click "I have an app"
        Then I expect to be on "/en/account/me/settings/two-factor-authentication/token/show-qr-code"
        And I expect response status code to be 200
        And I see entity "User" in the database:
        """
        {
            "id": "44a556d0-64fb-45dd-b320-082fc02ab8af",
            "totpSecret": "FDFF3DET2XMVDDBPWCRNBKE22KZUAL4R2RREMPWU2CLJ3B4DLVMQ",
            "totpSuccessfullyConfiguredAt": null
        }
        """
        When I submit the "confirm_two_factor_authentication_code" form with:
            | code | 654321 |
        Then I expect to be on "/en/account/me/settings/two-factor-authentication/token/show-qr-code"
        And I expect response status code to be 200
        When I submit the "confirm_two_factor_authentication_code" form with:
            | code | 123456 |
        Then I expect to be on "/en/account/44a556d0-64fb-45dd-b320-082fc02ab8af/settings/two-factor-authentication"
        And I expect response status code to be 200

    Scenario: As an user I can withdraw from configuring my 2FA
        Given I am signed in as "rick.doe@example.com"
        And I follow redirects
        When I go to "/en/account/me/settings/two-factor-authentication/token/start-configuring"
        Then I expect response status code to be 200
        When I click "Cancel"
        Then I expect to be on "/en/account/44a556d0-64fb-45dd-b320-082fc02ab8af/settings/two-factor-authentication"
        And I expect response status code to be 200

    Scenario: As a user with already configured 2FA I am redirected to the 2FA settings page
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/me/settings/two-factor-authentication/token/start-configuring"
        Then I expect response status code to be 302
        And I expect redirect to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/two-factor-authentication"

