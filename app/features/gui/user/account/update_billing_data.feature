Feature:
    As a user
    I want to be able to update my billing data

    Scenario: I update my billing data
        Given I will follow redirects
        Given I am logged as "alice.doe@example.com"
        When I go to "/dashboard/account/update-billing-data"
        Then I want the response status code to be 200
        Then I want to submit the "update_billing_data_form" form with data:
            | address                 | My test Street \rMy test City |
            | companyName             | My test company               |
            | taxIdentifier           | 12345678901                   |
            | courtRegistryIdentifier | 1234567890                    |
        Then I should be on "/dashboard"
        Then I see entity "User" in the database:
        """
        {
            "email": "alice.doe@example.com",
            "billingAddress": "My test Street \\rMy test City",
            "billingCompanyName": "My test company",
            "billingTaxIdentifier": "12345678901",
            "billingCourtRegistryIdentifier": "1234567890"
        }
        """

    Scenario: I update my billing data while unauthorized
        When I go to "/dashboard/account/update-billing-data"
        Then I want to be redirected to "/authorize"
