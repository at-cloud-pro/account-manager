Feature:
    As a user that is trying to sign in
    I will see error page with brief information what went wrong

    Scenario:
        When I go to "/error/no-callback-params"
        Then I want the response status code to be 200

    Scenario:
        When I go to "/error/service-not-recognized"
        Then I want the response status code to be 200

    Scenario:
        When I go to "/error/external-service-disabled"
        Then I want the response status code to be 200

    Scenario:
        When I go to "/error/some-undefined-error"
        Then I want the response status code to be 404

