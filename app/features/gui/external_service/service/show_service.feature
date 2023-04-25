Feature:
    As a user
    I want to see the service details page

    Scenario: As an admin user I see the service details page
        Given I am signed in as "john.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        Then I expect response status code to be 200

    Scenario: As an admin user I see the non-existing service details page
        Given I am signed in as "john.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb"
        Then I expect redirect to "/service"

    Scenario: As a service owner I see the my service details page
        Given I am signed in as "susan.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        Then I expect response status code to be 200

    Scenario: As a service owner I see the non-existing service details page
        Given I am signed in as "susan.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb"
        Then I expect redirect to "/service"

    Scenario: As a normal user I see the service details page
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        Then I expect response status code to be 403

    Scenario: As a normal user I see the non-existing service details page
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb"
        Then I expect redirect to "/service"

    Scenario: As an unauthorized user I see the service details page
        Given I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        Then I expect redirect to "/authorize"

    Scenario: As an unauthorized user I see the non-existing service details page
        Given I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb"
        Then I expect redirect to "/authorize"
