Feature:
    As a user
    I want to use service authorization wizard to setup service access rules

    Scenario: As an admin user I create access rules
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 200
        Then I submit the "choose_service_authorization_type" form with:
            | type | allow_all |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/fill-context"
        And I expect response status code to be 200
        Then I submit the "authorization_context" form with:
            | emails       | test@example.com |
            | emailDomains | example.com      |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/submit"
        And I expect response status code to be 200
        Then I click "Save and apply changes"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        And I expect response status code to be 200
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "authorizationType": "allow_all"
        }
        """

    Scenario: As an service owner I create access rules
        Given I am signed in as "susan.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 200
        Then I submit the "choose_service_authorization_type" form with:
            | type | deny_all |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/fill-context"
        And I expect response status code to be 200
        Then I submit the "authorization_context" form with:
            | emails       | test@example.com |
            | emailDomains | example.com      |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/submit"
        And I expect response status code to be 200
        Then I click "Save and apply changes"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        And I expect response status code to be 200
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "authorizationType": "deny_all"
        }
        """

    Scenario: As an service manager I create access rules
        Given I am signed in as "albert.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 200
        Then I submit the "choose_service_authorization_type" form with:
            | type | deny_all |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/fill-context"
        And I expect response status code to be 200
        Then I submit the "authorization_context" form with:
            | emails       | test@example.com |
            | emailDomains | example.com      |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/submit"
        And I expect response status code to be 200
        Then I click "Save and apply changes"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        And I expect response status code to be 200
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "authorizationType": "deny_all"
        }
        """

    Scenario: As an service owner I create access rules
        Given I am signed in as "susan.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 200
        Then I submit the "choose_service_authorization_type" form with:
            | type | deny_all |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/fill-context"
        And I expect response status code to be 200
        Then I submit the "authorization_context" form with:
            | emails       | test@example.com |
            | emailDomains | example.com      |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/submit"
        And I expect response status code to be 200
        Then I click "Save and apply changes"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        And I expect response status code to be 200
        And I see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "authorizationType": "deny_all"
        }
        """

    Scenario: As an admin I can abandon wizard on first step and settings are not saved
        Given I am signed in as "susan.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 200
        And I click "Abandon changes"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        And I expect response status code to be 200
        And I do not see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "authorizationType": "deny_all"
        }
        """

    Scenario: As an admin I can abandon wizard on second step and settings are not saved
        Given I am signed in as "susan.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 200
        Then I submit the "choose_service_authorization_type" form with:
            | type | deny_all |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/fill-context"
        And I expect response status code to be 200
        And I click "Abandon changes"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        And I expect response status code to be 200
        And I do not see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "authorizationType": "deny_all"
        }
        """

    Scenario: As an admin I can abandon wizard on third step and settings are not saved
        Given I am signed in as "susan.doe@example.com"
        And I follow redirects
        When I go to "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/choose-authorization-type"
        Then I expect response status code to be 200
        Then I submit the "choose_service_authorization_type" form with:
            | type | deny_all |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/fill-context"
        And I expect response status code to be 200
        Then I submit the "authorization_context" form with:
            | emails       | test@example.com |
            | emailDomains | example.com      |
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/authorization-wizard/submit"
        And I expect response status code to be 200
        And I click "Abandon changes"
        Then I expect to be on "/en/service/942374d2-57d5-4deb-80c6-68713b3dbcd9/access-management"
        And I expect response status code to be 200
        And I do not see entity "Service" in the database:
        """
        {
            "id": "942374d2-57d5-4deb-80c6-68713b3dbcd9",
            "authorizationType": "deny_all"
        }
        """

