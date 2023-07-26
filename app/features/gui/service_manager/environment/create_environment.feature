Feature:
    As an admin user
    I want to create new environment for my service

    Scenario: As an admin user I create new production environment
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/create"
        Then I expect response status code to be 200
        When I submit the "create_environment" form with:
            | host | http://www.test.example.com |
            | url  | /after_login_test           |
            | name | new_test_env                |
            | type | production                  |
        Then I expect to be on url starting with "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/"
        Then I see entity "ServiceEnvironment" in the database:
        """
        {
            "host": "http://www.test.example.com",
            "url": "/after_login_test",
            "name": "new_test_env",
            "type": "production"
        }
        """

    Scenario: As an admin user I create new development environment
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/create"
        Then I expect response status code to be 200
        When I submit the "create_environment" form with:
            | host | http://www.test.example.com |
            | url  | /after_login_test           |
            | name | new_test_env                |
            | type | development                 |
        Then I expect to be on url starting with "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/"
        Then I see entity "ServiceEnvironment" in the database:
        """
        {
            "host": "http://www.test.example.com",
            "url": "/after_login_test",
            "name": "new_test_env",
            "type": "development"
        }
        """

    Scenario: As user I can easily withdraw from the form
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/create"
        Then I expect response status code to be 200
        Then I click "Cancel"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment"

    Scenario: As a service owner I create new environment
        Given I am signed in as "susan.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/create"
        Then I expect response status code to be 200
        When I submit the "create_environment" form with:
            | host | http://www.test.example.com |
            | url  | /after_login_test           |
            | name | new_test_env                |
            | type | production                  |
        Then I expect to be on url starting with "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/"
        Then I see entity "ServiceEnvironment" in the database:
        """
        {
            "host": "http://www.test.example.com",
            "url": "/after_login_test",
            "name": "new_test_env",
            "type": "production"
        }
        """

    Scenario: As a service manager I create new environment
        Given I am signed in as "susan.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/create"
        Then I expect response status code to be 200
        When I submit the "create_environment" form with:
            | host | http://www.test.example.com |
            | url  | /after_login_test           |
            | name | new_test_env                |
            | type | production                  |
        Then I expect to be on url starting with "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/"
        Then I see entity "ServiceEnvironment" in the database:
        """
        {
            "host": "http://www.test.example.com",
            "url": "/after_login_test",
            "name": "new_test_env",
            "type": "production"
        }
        """

    Scenario: As a normal user I cannot create new environment
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/create"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot create new environment
        Given I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/create"
        Then I expect redirect to "/en/authorize"
