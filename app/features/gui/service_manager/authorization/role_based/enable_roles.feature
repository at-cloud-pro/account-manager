Feature:
    As a user
    I want to enable role-based authorization for the service

    Scenario: As an admin user I can enable roles
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/enable-roles"
        Then I expect redirect to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "isRoleAuthorizationEnabled": true
        }
        """

    Scenario: As a service owner I can enable roles
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/enable-roles"
        Then I expect redirect to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "isRoleAuthorizationEnabled": true
        }
        """

    Scenario: As a service manager I cannot enable roles
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/enable-roles"
        Then I expect response status code to be 403
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "isRoleAuthorizationEnabled": false
        }
        """

    Scenario: As a user I cannot enable roles
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/enable-roles"
        Then I expect response status code to be 403
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "isRoleAuthorizationEnabled": false
        }
        """

    Scenario: As an unsigned user I cannot enable roles
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/enable-roles"
        Then I expect redirect to "/en/authorize"
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "isRoleAuthorizationEnabled": false
        }
        """
