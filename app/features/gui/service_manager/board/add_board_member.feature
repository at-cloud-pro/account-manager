Feature:
    As a user
    I want to add other user to service board

    Scenario: As an admin user I can add other user to service board
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/board/add-member"
        Then I expect response status code to be 200
        When I submit the "add_board_member" form with:
            | email   | rick.doe@example.com |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/managers"
        And I see entity "ServiceBoard" in the database:
        """
        {
            "user": "44a556d0-64fb-45dd-b320-082fc02ab8af",
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "boardMemberType": "manager"
        }
        """

    Scenario: As a service owner I can add other user to service board
        Given I am signed in as "susan.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/board/add-member"
        Then I expect response status code to be 200
        When I submit the "add_board_member" form with:
            | email   | rick.doe@example.com |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/managers"
        And I see entity "ServiceBoard" in the database:
        """
        {
            "user": "44a556d0-64fb-45dd-b320-082fc02ab8af",
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "boardMemberType": "manager"
        }
        """

    Scenario: As a service manager I can add other user to service board
        Given I am signed in as "albert.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/board/add-member"
        Then I expect response status code to be 200
        When I submit the "add_board_member" form with:
            | email   | rick.doe@example.com |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/managers"
        And I see entity "ServiceBoard" in the database:
        """
        {
            "user": "44a556d0-64fb-45dd-b320-082fc02ab8af",
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "boardMemberType": "manager"
        }
        """

    Scenario: As a user I see an error when I try to add user that is already a board member
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/board/add-member"
        Then I expect response status code to be 200
        When I submit the "add_board_member" form with:
            | email   | albert.doe@example.com |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/managers?error=board_member_already_exist"

    Scenario: As a normal user I am not allowed to see the form
        Given I am signed in as "rick.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/board/add-member"
        Then I expect response status code to be 403

    Scenario: As unauthorized user I am not allowed to see the form
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/board/add-member"
        Then I expect redirect to "/en/authorize"
