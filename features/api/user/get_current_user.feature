Feature:
    As a user
    I want to retrieve information about current user

    Scenario: I get the user without being logged in
        When I send a "GET" request to "/api/security/me"
        Then I expect response status code to be 401
        And I expect the response content to be:
        """
        {
            "code": 401,
            "message": "JWT Token not found"
        }
        """

    Scenario: I get the user without providing external service ID
        Given I am authenticated as "john.doe@example.com"
        When I send a "GET" request to "/api/security/me"
        And I expect response status code to be 400
        And I expect the response content to be:
        """
        {
            "code": 400,
            "message": "Bad Request",
            "details": "No service ID provided in header."
        }
        """

    Scenario: I get the user when being logged in and I provide incorrect external service ID
        Given I am authenticated as "john.doe@example.com"
        Given I set up HTTP header "X-Sso-External-Service-Id" with value "ec188e62-c1ff-4300-a2b6-6fc1a53e0412"
        When I send a "GET" request to "/api/security/me"
        And I expect response status code to be 404
        And I expect the response content to be:
        """
        {
            "code": 404,
            "message": "Not Found",
            "details": "Service with ID provided in header does not exist."
        }
        """

    Scenario: I get the account details with id identifier
        Given I am authenticated as "john.doe@example.com"
        Given I set up HTTP header "X-Sso-External-Service-Id" with value "942374d2-57d5-4deb-80c6-68713b3dbcd9"
        When I send a "GET" request to "/api/security/me"
        And I expect response status code to be 200
        And I expect the response content to be:
        """
        {
            "name": "John Doe",
            "identifier": {
                "type": "id",
                "value": "44ac01e2-25bd-4ca4-b709-cd09ff584d73"
            },
            "roles": []
        }
        """

    Scenario: I get the account details with email identifier
        Given I am authenticated as "john.doe@example.com"
        Given I set up HTTP header "X-Sso-External-Service-Id" with value "e01ab6f5-782d-4af2-a188-56d14958d986"
        When I send a "GET" request to "/api/security/me"
        And I expect response status code to be 200
        And I expect the response content to be:
        """
        {
            "name": "John Doe",
            "identifier": {
                "type": "email",
                "value": "john.doe@example.com"
            },
            "roles": []
        }
        """

    Scenario: I get the account details with roles
        Given I am authenticated as "john.doe@example.com"
        Given I set up HTTP header "X-Sso-External-Service-Id" with value "ba47ebe7-7b17-4259-8867-929d5797ed0f"
        When I send a "GET" request to "/api/security/me"
        And I expect response status code to be 200
        And I expect the response content to be:
        """
        {
            "name": "John Doe",
            "identifier": {
                "type": "id",
                "value": "44ac01e2-25bd-4ca4-b709-cd09ff584d73"
            },
            "roles": [
                "ROLE_CONTENT_VIEWER",
                "ROLE_USER",
                "ROLE_CONTENT_CREATOR",
                "ROLE_CONTENT_EDITOR",
                "ROLE_ADMIN"
            ]
        }
        """

    Scenario: User has no created profile for the service
        Given I am authenticated as "albert.doe@example.com"
        Given I set up HTTP header "X-Sso-External-Service-Id" with value "942374d2-57d5-4deb-80c6-68713b3dbcd9"
        When I send a "GET" request to "/api/security/me"
        And I expect response status code to be 403
        And I expect the response content to be:
        """
        {
            "code": 403,
            "message": "Forbidden",
            "details": "This user never logged in to your application."
        }
        """

