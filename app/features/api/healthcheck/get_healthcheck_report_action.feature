Feature:
    As an unauthorized API user
    I want to get health check report

    Scenario: I see health check report
        When I send a "GET" request to "/api/health"
        Then I want the response status code to be 200
        And I want the path "isAppHealthy" in the response to be boolean true
        And I want the path "services.[].{name, status}" in the response to be:
        """
        [   {
                "name": "AppChecker",
                "status": "UP"
            },
            {
                "name": "DbalChecker",
                "status": "UP"
            },
            {
                "name": "ApiDocChecker",
                "status": "UP"
            }
        ]
        """
