Feature:
    As an admin user
    I want to change service owner

    Scenario: As a service owner I want to change my service owner to other person
        Given I am signed in as "susan.doe@example.com"
        And I follow redirects
        When I go to "/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/change-owner"
        Then I expect response status code to be 200
        When I submit the "change_service_owner" form with:
            | newUserEmailAddress | alice.doe@example.com |
        Then I expect to be on "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        And I see entity "ExternalServiceBoard" in the database:
        """
        {
            "externalService": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "user": "c8200823-04a2-4bb7-b0e1-563e02bb9dda",
            "boardMemberType": "owner"
        }
        """
        And I do not see entity "ExternalServiceBoard" in the database:
        """
        {
            "externalService": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "user": "d18634c0-30ad-4f0a-904d-ba9347617b08",
            "boardMemberType": "owner"
        }
        """

    Scenario: As an admin I want to change service owner to other person
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/change-owner"
        Then I expect response status code to be 200
        When I submit the "change_service_owner" form with:
            | newUserEmailAddress | alice.doe@example.com |
        Then I expect to be on "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        And I see entity "ExternalServiceBoard" in the database:
        """
        {
            "externalService": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "user": "c8200823-04a2-4bb7-b0e1-563e02bb9dda",
            "boardMemberType": "owner"
        }
        """
        And I do not see entity "ExternalServiceBoard" in the database:
        """
        {
            "externalService": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "user": "d18634c0-30ad-4f0a-904d-ba9347617b08",
            "boardMemberType": "owner"
        }
        """

    Scenario: As a normal user I want to change service owner to other person
        Given I am signed in as "alice.doe@example.com"
        When I go to "/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/change-owner"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I want to change service owner to other person
        When I go to "/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/change-owner"
        Then I expect redirect to "/authorize"

