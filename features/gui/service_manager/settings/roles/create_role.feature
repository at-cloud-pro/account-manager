Feature:
    As an user
    I want to create new role in a service

    Scenario: As an admin user I create new role in a service
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles/new"
        Then I expect response status code to be 200
        When I submit the "create_role" form with:
            | friendlyName | Regular user               |
            | apiValue     | ROLE_USER                  |
            | description  | lorem ipsum dolor sit amet |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        And I see a success flash message with message "Role was created."
        And I see entity "ServiceRole" in the database:
        """
        {
            "friendlyName": "Regular user",
            "apiValue": "ROLE_USER",
            "description": "lorem ipsum dolor sit amet",
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "isDefault": false
        }
        """

    Scenario: As an admin user I create new default role in a service
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles/new"
        Then I expect response status code to be 200
        When I submit the "create_role" form with:
            | friendlyName | Regular default user       |
            | apiValue     | ROLE_DEFAULT_USER          |
            | description  | lorem ipsum dolor sit amet |
            | isDefault    | 1                          |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        And I see a success flash message with message "Role was created."
        And I see entity "ServiceRole" in the database:
        """
        {
            "friendlyName": "Regular default user",
            "apiValue": "ROLE_DEFAULT_USER",
            "description": "lorem ipsum dolor sit amet",
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "isDefault": true
        }
        """

    Scenario: As a service owner I create new role in my service
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles/new"
        Then I expect response status code to be 200
        When I submit the "create_role" form with:
            | friendlyName | Regular user               |
            | apiValue     | ROLE_USER                  |
            | description  | lorem ipsum dolor sit amet |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        And I see a success flash message with message "Role was created."
        And I see entity "ServiceRole" in the database:
        """
        {
            "friendlyName": "Regular user",
            "apiValue": "ROLE_USER",
            "description": "lorem ipsum dolor sit amet",
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "isDefault": false
        }
        """

    Scenario: As a service owner I create new default role in my service
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles/new"
        Then I expect response status code to be 200
        When I submit the "create_role" form with:
            | friendlyName | Regular default user       |
            | apiValue     | ROLE_DEFAULT_USER          |
            | description  | lorem ipsum dolor sit amet |
            | isDefault    | 1                          |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        And I see a success flash message with message "Role was created."
        And I see entity "ServiceRole" in the database:
        """
        {
            "friendlyName": "Regular default user",
            "apiValue": "ROLE_DEFAULT_USER",
            "description": "lorem ipsum dolor sit amet",
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "isDefault": true
        }
        """

    Scenario: As a service manager I create new role in my service
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles/new"
        Then I expect response status code to be 200
        When I submit the "create_role" form with:
            | friendlyName | Regular user               |
            | apiValue     | ROLE_USER                  |
            | description  | lorem ipsum dolor sit amet |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        And I see a success flash message with message "Role was created."
        And I see entity "ServiceRole" in the database:
        """
        {
            "friendlyName": "Regular user",
            "apiValue": "ROLE_USER",
            "description": "lorem ipsum dolor sit amet",
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "isDefault": false
        }
        """

    Scenario: As a service manager I create new default role in my service
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles/new"
        Then I expect response status code to be 200
        When I submit the "create_role" form with:
            | friendlyName | Regular default user       |
            | apiValue     | ROLE_DEFAULT_USER          |
            | description  | lorem ipsum dolor sit amet |
            | isDefault    | 1                          |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        And I see a success flash message with message "Role was created."
        And I see entity "ServiceRole" in the database:
        """
        {
            "friendlyName": "Regular default user",
            "apiValue": "ROLE_DEFAULT_USER",
            "description": "lorem ipsum dolor sit amet",
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "isDefault": true
        }
        """

    Scenario: As a service manager I cannot create new role to my service where friendly name is already in use
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/new"
        Then I expect response status code to be 200
        When I submit the "create_role" form with:
            | friendlyName | Regular user               |
            | apiValue     | JUST_ROLE_USER             |
            | description  | lorem ipsum dolor sit amet |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/new"
        And I see 1 form error
        And I see form error message "Role with given friendly name already exists in this service. Choose new, unique friendly name."

    Scenario: As a service manager I can withdraw from the form
        Given I am signed in as "albert.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/new"
        Then I expect response status code to be 200
        When I click "Cancel"
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"

    Scenario: As a regular user I cannot create new role
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot create new role
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        Then I expect redirect to "/en/authorize"

