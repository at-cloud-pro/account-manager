Feature:
    As a user
    I want to add other user a role

    Scenario: As an admin I want to add other user platform admin privileges
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/add-role/admin"
        Then I expect redirect to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/settings/privileges"
        Given I am signed in as "susan.doe@example.com"
        Then I expect user to have role "ROLE_ADMIN"

    Scenario: As an admin I want to add other user service creator privileges
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/add-role/create_service_once"
        Then I expect redirect to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/settings/privileges"
        Given I am signed in as "susan.doe@example.com"
        Then I expect user to have role "ROLE_SERVICE_CREATOR"

    Scenario: As an admin I want to add other user permanent service creator privileges
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/add-role/create_service_unlimited"
        Then I expect redirect to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/settings/privileges"
        Given I am signed in as "susan.doe@example.com"
        Then I expect user to have role "ROLE_LIMITLESS_SERVICE_CREATOR"

    Scenario: As an admin I want to add other user a role that does not exist
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/add-role/not_existing_role"
        #TODO: handle it better
        Then I expect response status code to be 500

    Scenario: As a user I want to add other user an admin privileges
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/add-role/admin"
        Then I expect response status code to be 403
        When I am signed in as "susan.doe@example.com"
        Then I expect user to not have role "ROLE_ADMIN"

    Scenario: As a user I want to add other user a role that does not exist
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/add-role/not_existing_role"
        Then I expect response status code to be 403

    Scenario: As an unlogged user I want to add other user an admin privileges
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/add-role/admin"
        Then I expect redirect to "/en/authorize"
        Given I am signed in as "susan.doe@example.com"
        Then I expect user to not have role "ROLE_ADMIN"

    Scenario: As an unlogged user I want to add other user a role that does not exist
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/add-role/not_existing_role"
        Then I expect redirect to "/en/authorize"
        Given I am signed in as "susan.doe@example.com"
