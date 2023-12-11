Feature:
    As a user
    I want to update service metadata

    Scenario: As an admin user I update service metadata
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/update-metadata"
        Then I expect response status code to be 200
        When I submit the "update_service_metadata" form with:
            | description   | changed lorem ipsum        |
            | tags          | test-tag, another-test-tag |
            | url           | https://changed-test.com   |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "description": "changed lorem ipsum",
            "url": "https://changed-test.com"
        }
        """

    Scenario: As a user I can easily withdraw from the update service metadata form
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/update-metadata"
        Then I expect response status code to be 200
        When I click "Cancel"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9"

    Scenario: As an admin user I see 404 when the service does not exist
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/update-metadata"
        Then I expect response status code to be 404

    Scenario: As a service owner I update service metadata
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/update-metadata"
        Then I expect response status code to be 200
        When I submit the "update_service_metadata" form with:
            | description   | changed lorem ipsum        |
            | tags          | test-tag, another-test-tag |
            | url           | https://changed-test.com   |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "description": "changed lorem ipsum",
            "url": "https://changed-test.com"
        }
        """

    Scenario: As a service manager I update service metadata
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/update-metadata"
        Then I expect response status code to be 200
        When I submit the "update_service_metadata" form with:
            | description   | changed lorem ipsum        |
            | tags          | test-tag, another-test-tag |
            | url           | https://changed-test.com   |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "description": "changed lorem ipsum",
            "url": "https://changed-test.com"
        }
        """

    Scenario: As a normal user I cannot update service metadata
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/update-metadata"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot update service metadata
        Given I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/update-metadata"
        Then I expect redirect to "/en/authorize"
