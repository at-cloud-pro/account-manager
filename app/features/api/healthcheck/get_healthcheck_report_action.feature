Feature:
    As an API user
    I want to get health check report

    Scenario: I see health check report
        When I send a "POST" request to "/api/health"
        And I want the response status code to be 200
        And I want body to be
        """
        {
          "isAppHealthy": true,
          "services": [
            {
              "name": "string",
              "status": "UP",
              "lastCheckedAt": "2023-03-23T20:34:41.417Z"
            }
          ]
        }
        """
