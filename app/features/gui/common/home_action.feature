Feature:
    As a unauthorized user
    I want to see the home page

    Scenario: I see the home page
        When I go to "/"
        Then I expect response status code to be 200
