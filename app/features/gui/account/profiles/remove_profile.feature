Feature:
    As a user
    I want to remove profile

    Scenario: As an admin I can remove my profile
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/profile/b1011732-1f34-4086-8f7e-84674004a490/remove"
        Then I expect response status code to be 302
        And I expect redirect to '/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/profile'
        And I do not see entity "Profile" in the database:
        """
        {
            "id": "b1011732-1f34-4086-8f7e-84674004a490"
        }
        """

    Scenario: As an admin I can remove profile of other account
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/profile/3b64d3db-b1f6-4745-9587-bffbb71a625d/remove"
        Then I expect response status code to be 302
        And I expect redirect to '/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/profile'
        And I do not see entity "Profile" in the database:
        """
        {
            "id": "3b64d3db-b1f6-4745-9587-bffbb71a625d"
        }
        """

    Scenario: As a normal user I can remove my profile
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/profile/3b64d3db-b1f6-4745-9587-bffbb71a625d/remove"
        Then I expect response status code to be 302
        And I expect redirect to '/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/profile'
        And I do not see entity "Profile" in the database:
        """
        {
            "id": "3b64d3db-b1f6-4745-9587-bffbb71a625d"
        }
        """

    Scenario: As a normal user I cannot remove other profile
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/profile/b1011732-1f34-4086-8f7e-84674004a490/remove"
        Then I expect response status code to be 403
        And I see entity "Profile" in the database:
        """
        {
            "id": "b1011732-1f34-4086-8f7e-84674004a490"
        }
        """

    Scenario: As an unlogged user I am redirected to sign in page
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/profile/3b64d3db-b1f6-4745-9587-bffbb71a625d/remove"
        Then I expect redirect to "/en/authorize"
