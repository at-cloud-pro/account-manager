Feature:
    As a user that is trying to sign in
    I will see error page with brief information what went wrong

    Scenario:
        When I go to "/en/error/no-callback-params"
        Then I expect response status code to be 200

    Scenario:
        When I go to "/en/error/service-not-recognized"
        Then I expect response status code to be 200

    Scenario:
        When I go to "/en/error/service-disabled"
        Then I expect response status code to be 200

    Scenario:
        When I go to "/en/error/not-authorized"
        Then I expect response status code to be 200

    Scenario:
        When I go to "/en/error/some-undefined-error"
        Then I expect response status code to be 404

