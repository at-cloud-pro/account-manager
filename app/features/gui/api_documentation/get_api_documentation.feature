Feature:
    As an unauthorized user
    I want to get API documentation GUI

    Scenario: I can read API documentation GUI
        When I go to "/api/doc"
        Then I want the response status code to be 200
