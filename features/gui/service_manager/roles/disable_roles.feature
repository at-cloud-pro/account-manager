Feature:
    As a user
    I want to disable role-based authorization for the service

    Scenario: As an admin user I can disable roles
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/2c84e721-653e-491c-aefb-25ad91dd2946/roles/disable"
        Then I expect redirect to "/en/service/2c84e721-653e-491c-aefb-25ad91dd2946/access-management"
        And I see entity "Service" in the database:
        """
        {
            "id": "2c84e721-653e-491c-aefb-25ad91dd2946",
            "isRoleAuthorizationEnabled": false
        }
        """

    Scenario: As a service owner I can disable roles
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/2c84e721-653e-491c-aefb-25ad91dd2946/roles/disable"
        Then I expect redirect to "/en/service/2c84e721-653e-491c-aefb-25ad91dd2946/access-management"
        And I see entity "Service" in the database:
        """
        {
            "id": "2c84e721-653e-491c-aefb-25ad91dd2946",
            "isRoleAuthorizationEnabled": false
        }
        """

    Scenario: As a service manager I cannot disable roles
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/2c84e721-653e-491c-aefb-25ad91dd2946/roles/disable"
        Then I expect response status code to be 403
        And I see entity "Service" in the database:
        """
        {
            "id": "2c84e721-653e-491c-aefb-25ad91dd2946",
            "isRoleAuthorizationEnabled": true
        }
        """

    Scenario: As a user I cannot disable roles
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/2c84e721-653e-491c-aefb-25ad91dd2946/roles/disable"
        Then I expect response status code to be 403
        And I see entity "Service" in the database:
        """
        {
            "id": "2c84e721-653e-491c-aefb-25ad91dd2946",
            "isRoleAuthorizationEnabled": true
        }
        """

    Scenario: As an unsigned user I cannot disable roles
        When I go to "/en/service/2c84e721-653e-491c-aefb-25ad91dd2946/roles/disable"
        Then I expect redirect to "/en/authorize"
        And I see entity "Service" in the database:
        """
        {
            "id": "2c84e721-653e-491c-aefb-25ad91dd2946",
            "isRoleAuthorizationEnabled": true
        }
        """

