Feature:
    As an admin user
    I want to edit environment for my service

    Scenario: As an admin user I can edit environment for existing service
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/edit"
        Then I expect response status code to be 200
        When I submit the "edit_environment" form with:
            | host | http://www.changed-for-test.example.com |
            | url  | /after_login_test_changed               |
            | name | new_test_env_changed                    |
            | type | development                             |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33"
        Then I see entity "ServiceEnvironment" in the database:
        """
        {
            "id": "4958ec02-a358-415a-b423-8ec6bc13fa33",
            "host": "http://www.changed-for-test.example.com",
            "url": "/after_login_test_changed",
            "name": "new_test_env_changed",
            "type": "development"
        }
        """

    Scenario: As an admin user I can easily withdraw from the form
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/edit"
        Then I expect response status code to be 200
        Then I click "Cancel"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33"

    Scenario: As a service owner I can edit environment for existing service
        Given I am signed in as "susan.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/edit"
        Then I expect response status code to be 200
        When I submit the "edit_environment" form with:
            | host | http://www.changed-for-test.example.com |
            | url  | /after_login_test_changed               |
            | name | new_test_env_changed                    |
            | type | development                             |

        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33"
        Then I see entity "ServiceEnvironment" in the database:
        """
        {
            "id": "4958ec02-a358-415a-b423-8ec6bc13fa33",
            "host": "http://www.changed-for-test.example.com",
            "url": "/after_login_test_changed",
            "name": "new_test_env_changed",
            "type": "development"
        }
        """

    Scenario: As a service manager user I can edit environment for existing service
        Given I am signed in as "albert.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/edit"
        Then I expect response status code to be 200
        When I submit the "edit_environment" form with:
            | host | http://www.changed-for-test.example.com |
            | url  | /after_login_test_changed               |
            | name | new_test_env_changed                    |
            | type | development                             |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33"
        Then I see entity "ServiceEnvironment" in the database:
        """
        {
            "id": "4958ec02-a358-415a-b423-8ec6bc13fa33",
            "host": "http://www.changed-for-test.example.com",
            "url": "/after_login_test_changed",
            "name": "new_test_env_changed",
            "type": "development"
        }
        """

    Scenario: As a normal user I cannot edit environment
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/edit"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot edit environment
        Given I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/edit"
        Then I expect redirect to "/en/authorize"
