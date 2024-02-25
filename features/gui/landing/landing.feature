Feature:
    As a unauthorized user
    I want to see the landing page

    Scenario: I see the landing page
        When I go to "/"
        Then I expect response status code to be 200
