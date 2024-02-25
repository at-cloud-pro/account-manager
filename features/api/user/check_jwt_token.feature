Feature:
    As a user
    I want to check my JWT token
    to be sure that I can use it with next request or store it for later

    Scenario: I check the JWT token without being logged in
        When I send a "GET" request to "/api/security/check-token"
        Then I expect response status code to be 401
        And I expect the response content to be:
        """
        {
            "code": 401,
            "message": "JWT Token not found"
        }
        """

    Scenario: I check the JWT token when being logged in
        Given I am authenticated as "john.doe@example.com"
        When I send a "GET" request to "/api/security/check-token"
        And I expect response status code to be 400
        And I expect the response content to be:
        """
        {
            "code": 400,
            "message": "Bad Request",
            "details": "No service ID provided in header."
        }
        """

    Scenario: I check the JWT token when being logged in and I provide my external service ID
        Given I am authenticated as "john.doe@example.com"
        Given I set up HTTP header "X-Sso-External-Service-Id" with value "942374d2-57d5-4deb-80c6-68713b3dbcd9"
        When I send a "GET" request to "/api/security/check-token"
        And I expect response status code to be 204
