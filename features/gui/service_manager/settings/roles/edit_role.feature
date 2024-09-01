Feature:
    As an user
    I want to edit role in a service

    Scenario: As an admin user I edit role in a service
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 200
        When I submit the "edit_role" form with:
            | friendlyName | Changed regular user               |
            | apiValue     | CHANGED_ROLE_USER                  |
            | description  | changed lorem ipsum dolor sit amet |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        And I see a success flash message with message "Role changes were saved."
        And I see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96",
            "friendlyName": "Changed regular user",
            "apiValue": "CHANGED_ROLE_USER",
            "description": "changed lorem ipsum dolor sit amet",
            "service": "ba47ebe7-7b17-4259-8867-929d5797ed0f",
            "isDefault": true
        }
        """

    Scenario: As a service owner I edit role in my service
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 200
        When I submit the "edit_role" form with:
            | friendlyName | Changed regular user               |
            | apiValue     | CHANGED_ROLE_USER                  |
            | description  | changed lorem ipsum dolor sit amet |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        And I see a success flash message with message "Role changes were saved."
        And I see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96",
            "friendlyName": "Changed regular user",
            "apiValue": "CHANGED_ROLE_USER",
            "description": "changed lorem ipsum dolor sit amet",
            "service": "ba47ebe7-7b17-4259-8867-929d5797ed0f",
            "isDefault": true
        }
        """

    Scenario: As a service manager I edit role in my service
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 200
        When I submit the "edit_role" form with:
            | friendlyName | Changed regular user               |
            | apiValue     | CHANGED_ROLE_USER                  |
            | description  | changed lorem ipsum dolor sit amet |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        And I see a success flash message with message "Role changes were saved."
        And I see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96",
            "friendlyName": "Changed regular user",
            "apiValue": "CHANGED_ROLE_USER",
            "description": "changed lorem ipsum dolor sit amet",
            "service": "ba47ebe7-7b17-4259-8867-929d5797ed0f",
            "isDefault": true
        }
        """

    Scenario: As a service manager I edit role in my service and I assign it to every profile in the service
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 200
        When I submit the "edit_role" form with:
            | friendlyName                 | Changed regular user               |
            | apiValue                     | CHANGED_ROLE_USER                  |
            | description                  | changed lorem ipsum dolor sit amet |
            | assignRoleToExistingProfiles | 1                                  |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        And I see a success flash message with message "Role changes were saved and edited role was assigned to all existing profiles in this service."
        And I see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96",
            "friendlyName": "Changed regular user",
            "apiValue": "CHANGED_ROLE_USER",
            "description": "changed lorem ipsum dolor sit amet",
            "service": "ba47ebe7-7b17-4259-8867-929d5797ed0f",
            "isDefault": true
        }
        """

    Scenario: As a service manager I edit role in my service and I set it as a default
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 200
        When I submit the "edit_role" form with:
            | friendlyName | Changed regular user               |
            | apiValue     | CHANGED_ROLE_USER                  |
            | description  | changed lorem ipsum dolor sit amet |
            | isDefault    | 1                                  |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        And I see a success flash message with message "Role changes were saved."
        And I see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96",
            "friendlyName": "Changed regular user",
            "apiValue": "CHANGED_ROLE_USER",
            "description": "changed lorem ipsum dolor sit amet",
            "service": "ba47ebe7-7b17-4259-8867-929d5797ed0f",
            "isDefault": true
        }
        """

    Scenario: As a service manager I cannot edit role where friendly name is already in use
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 200
        When I submit the "edit_role" form with:
            | friendlyName | Admin user |
            | apiValue     | ROLE_USER  |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        And I see 1 form error
        And I see form error message "Role with given friendly name already exists in this service. Choose new, unique friendly name."
        And I see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96",
            "friendlyName": "Regular user",
            "apiValue": "ROLE_USER",
            "description": null,
            "service": "ba47ebe7-7b17-4259-8867-929d5797ed0f",
            "isDefault": true
        }
        """

    Scenario: As a service manager I cannot edit role where api value is already in use
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 200
        When I submit the "edit_role" form with:
            | friendlyName | Regular user |
            | apiValue     | ROLE_ADMIN   |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        And I see 1 form error
        And I see form error message "Role with given API value already exists in this service. Choose new, unique API value."
        And I see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96",
            "friendlyName": "Regular user",
            "apiValue": "ROLE_USER",
            "description": null,
            "service": "ba47ebe7-7b17-4259-8867-929d5797ed0f",
            "isDefault": true
        }
        """

    Scenario: As a service manager I edit role friendly name only in my service
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 200
        When I submit the "edit_role" form with:
            | friendlyName | Changed regular user |
            | apiValue     | ROLE_USER            |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        And I see a success flash message with message "Role changes were saved."
        And I see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96",
            "friendlyName": "Changed regular user",
            "apiValue": "ROLE_USER",
            "description": null,
            "service": "ba47ebe7-7b17-4259-8867-929d5797ed0f",
            "isDefault": true
        }
        """

    Scenario: As a service manager I edit role api value only
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 200
        When I submit the "edit_role" form with:
            | friendlyName | Regular user      |
            | apiValue     | CHANGED_ROLE_USER |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        And I see a success flash message with message "Role changes were saved."
        And I see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96",
            "friendlyName": "Regular user",
            "apiValue": "CHANGED_ROLE_USER",
            "description": null,
            "service": "ba47ebe7-7b17-4259-8867-929d5797ed0f",
            "isDefault": true
        }
        """

    Scenario: As a service manager I edit role description only
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 200
        When I submit the "edit_role" form with:
            | friendlyName | Regular user                       |
            | apiValue     | ROLE_USER                          |
            | description  | changed lorem ipsum dolor sit amet |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"
        And I see a success flash message with message "Role changes were saved."
        And I see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96",
            "friendlyName": "Regular user",
            "apiValue": "ROLE_USER",
            "description": "changed lorem ipsum dolor sit amet",
            "service": "ba47ebe7-7b17-4259-8867-929d5797ed0f",
            "isDefault": true
        }
        """

    Scenario: As a service manager I can withdraw from the form
        Given I am signed in as "albert.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 200
        When I click "Cancel"
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles"

    Scenario: As a regular user I cannot edit role
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot edit role
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/edit"
        Then I expect redirect to "/en/authorize"
        And I see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96",
            "friendlyName": "Regular user",
            "apiValue": "ROLE_USER",
            "description": null,
            "service": "ba47ebe7-7b17-4259-8867-929d5797ed0f"
        }
        """

