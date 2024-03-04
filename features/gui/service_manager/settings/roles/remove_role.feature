Feature:
    As an user
    I want to remove role in a service

    Scenario: As an admin user I remove role in a service
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/remove"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        And I see a success flash message with message "Role was removed."
        And I do not see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96"
        }
        """

    Scenario: As a service owner I remove role in my service
        Given I am signed in as "susan.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/remove"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        And I see a success flash message with message "Role was removed."
        And I do not see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96"
        }
        """

    Scenario: As a service manager I remove role in my service
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/remove"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles"
        And I see a success flash message with message "Role was removed."
        And I do not see entity "ServiceRole" in the database:
        """
        {
            "id": "488b954b-880e-4b31-8a21-b7d61ddabc96"
        }
        """

    Scenario: As a regular user I cannot remove role
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/remove"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot remove role
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/roles/488b954b-880e-4b31-8a21-b7d61ddabc96/remove"
        Then I expect redirect to "/en/authorize"
