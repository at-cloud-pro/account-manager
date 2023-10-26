Feature:
    As a user
    I want to see the service access management page

    Scenario: As an admin user I see the service access management page
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        Then I expect response status code to be 200

    Scenario: As an admin user I see 404 when the service does not exist
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/20bfd18a-c211-4956-aec1-d06a4ec336eb/access-management"
        Then I expect response status code to be 404

    Scenario: As a service owner I see the service access management page
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        Then I expect response status code to be 200

    Scenario: As a service manager I see the service access management page
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        Then I expect response status code to be 200

    Scenario: As a service owner I see the my service access management page
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        Then I expect response status code to be 200

    Scenario: As a normal user I cannot see the service access management page
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot see the service access management page
        Given I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        Then I expect redirect to "/en/authorize"
