Feature:
    As a user
    I want to remove other user a role

    Scenario: As an admin I want to revoke other user an admin privileges
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/ca4eec95-1816-48a6-8714-805e289240cf/remove-role/admin"
        Then I expect redirect to "/en/account/ca4eec95-1816-48a6-8714-805e289240cf/settings/privileges"
        Given I am signed in as "thomas.doe@example.com"
        Then I expect user to not have role "ROLE_ADMIN"

    Scenario: As an admin I want to revoke other user service creation privileges
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/b2f9fde9-4628-44de-aad1-de5bbd906107/remove-role/create_service_once"
        Then I expect redirect to "/en/account/b2f9fde9-4628-44de-aad1-de5bbd906107/settings/privileges"
        Given I am signed in as "carl.doe@example.com"
        Then I expect user to not have role "ROLE_SERVICE_CREATOR"

    Scenario: As an admin I want to revoke other user limitless service creation privileges
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/21fc8b47-30b3-4671-b979-5905247ca199/remove-role/create_service_unlimited"
        Then I expect redirect to "/en/account/21fc8b47-30b3-4671-b979-5905247ca199/settings/privileges"
        Given I am signed in as "lisa.doe@example.com"
        Then I expect user to not have role "ROLE_LIMITLESS_SERVICE_CREATOR"

    Scenario: As an admin I want to revoke other user a role that does not exist
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/remove-role/not_existing_role"
        #TODO: handle it better
        Then I expect response status code to be 500

    Scenario: As a user I want to revoke other user an admin privileges
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/remove-role/admin"
        Then I expect response status code to be 403

    Scenario: As a user I want to revoke other user a role that does not exist
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/remove-role/not_existing_role"
        Then I expect response status code to be 403

    Scenario: As an unlogged user I want to revoke other user an admin privileges
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/remove-role/admin"
        Then I expect redirect to "/en/authorize"

    Scenario: As an unlogged user I want to revoke other user a role that does not exist
        When I go to "/en/account/d18634c0-30ad-4f0a-904d-ba9347617b08/remove-role/not_existing_role"
        Then I expect redirect to "/en/authorize"
