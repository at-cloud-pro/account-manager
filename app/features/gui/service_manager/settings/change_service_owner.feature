Feature:
    As an admin user
    I want to change service owner

    Scenario: As a service owner I want to change my service owner to other person
        Given I am signed in as "susan.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/change-owner"
        Then I expect response status code to be 200
        When I submit the "change_service_owner" form with:
            | newOwner | 91641e56-f52e-47e9-b58d-e217815aac89 |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/managers"
        And I see entity "ServiceBoard" in the database:
        """
        {
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "user": "a127c443-f049-4c56-9935-035f755146a5",
            "boardMemberType": "owner"
        }
        """
        And I see entity "ServiceBoard" in the database:
        """
        {
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "user": "d18634c0-30ad-4f0a-904d-ba9347617b08",
            "boardMemberType": "manager"
        }
        """
        And I do not see entity "ServiceBoard" in the database:
        """
        {
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "user": "d18634c0-30ad-4f0a-904d-ba9347617b08",
            "boardMemberType": "owner"
        }
        """

    Scenario: As an admin I want to change service owner to other person
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/change-owner"
        Then I expect response status code to be 200
        When I submit the "change_service_owner" form with:
            | newOwner | 91641e56-f52e-47e9-b58d-e217815aac89 |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/settings/managers"
        And I see entity "ServiceBoard" in the database:
        """
        {
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "user": "a127c443-f049-4c56-9935-035f755146a5",
            "boardMemberType": "owner"
        }
        """
        And I see entity "ServiceBoard" in the database:
        """
        {
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "user": "d18634c0-30ad-4f0a-904d-ba9347617b08",
            "boardMemberType": "manager"
        }
        """
        And I do not see entity "ServiceBoard" in the database:
        """
        {
            "service": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "user": "d18634c0-30ad-4f0a-904d-ba9347617b08",
            "boardMemberType": "owner"
        }
        """

    Scenario: As a service manager I want to change service owner to other person
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/change-owner"
        Then I expect response status code to be 403

    Scenario: As a normal user I want to change service owner to other person
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/change-owner"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I want to change service owner to other person
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/change-owner"
        Then I expect redirect to "/en/authorize"

