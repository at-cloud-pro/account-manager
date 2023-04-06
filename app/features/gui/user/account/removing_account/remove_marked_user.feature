Feature:
    As an admin user
    I want to remove marked user

    Scenario: As an admin user I remove marked user
        Given I am logged as "john.doe@example.com"
        When I go to "/account/remove-marked/44a556d0-64fb-45dd-b320-082fc02ab8af"
        Then I want to be redirected to "/dashboard/accounts"
        Then I do not see "User" with ID "44a556d0-64fb-45dd-b320-082fc02ab8af" in the database

    Scenario: As a user I remove marked user
        Given I am logged as "rick.doe@example.com"
        When I go to "/account/remove-marked/44a556d0-64fb-45dd-b320-082fc02ab8af"
        Then I want the response status code to be 403

    Scenario: As an unauthorized user I remove marked user
        When I go to "/account/remove-marked/44a556d0-64fb-45dd-b320-082fc02ab8af"
        Then I want to be redirected to "/authorize"
