Feature:
    As a user
    I want to see the dashboard

    Scenario: As an unlogged user I want to be redirected to login page
        When I go to "/dashboard"
        Then I want to be redirected to "/authorize"
        And I want the response status code to be 302

    Scenario: As a logged in user I want to see the dashboard
        Given I am logged as "john.doe@example.com"
        When I go to "/dashboard"
        Then I want the response status code to be 200
