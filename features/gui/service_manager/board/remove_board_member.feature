Feature:
    As a user
    I want to add other user from service board

    Scenario: As an admin user I can remove other user from service board
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/board/91641e56-f52e-47e9-b58d-e217815aac89/remove"
        Then I expect response status code to be 200
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/managers"
        And I do not see entity "ServiceBoard" in the database:
        """
        {
            "id": "91641e56-f52e-47e9-b58d-e217815aac89"
        }
        """

    Scenario: As a service owner I can remove other user from service board
        Given I am signed in as "susan.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/board/91641e56-f52e-47e9-b58d-e217815aac89/remove"
        Then I expect response status code to be 200
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/managers"
        And I do not see entity "ServiceBoard" in the database:
        """
        {
            "id": "91641e56-f52e-47e9-b58d-e217815aac89"
        }
        """

    Scenario: As an service manager I can remove other user from service board
        Given I am signed in as "albert.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/board/620b3cc4-d86f-43c8-8604-46dbae558b98/remove"
        Then I expect response status code to be 200
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/managers"
        And I do not see entity "ServiceBoard" in the database:
        """
        {
            "id": "620b3cc4-d86f-43c8-8604-46dbae558b98"
        }
        """

    Scenario: As a normal user I am not allowed to see the form
        Given I am signed in as "rick.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/board/91641e56-f52e-47e9-b58d-e217815aac89/remove"
        Then I expect response status code to be 403

    Scenario: As unauthorized user I am not allowed to see the form
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/board/91641e56-f52e-47e9-b58d-e217815aac89/remove"
        Then I expect redirect to "/en/authorize"
