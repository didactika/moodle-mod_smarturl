@mod @mod_smarturl @javascript
Feature: Build the URL variables of a Smart URL in its form
  In order to send course and user data to the site of a resource
  As a teacher
  I add and remove the variables of its address and see the address they make

  Scenario: Rows are added and removed, and the preview shows the address
    Given the following "courses" exist:
      | fullname    | shortname |
      | Form course | FORM      |
    And the following "activities" exist:
      | activity | course | idnumber | name          | externalurl                  |
      | smarturl | FORM   | form     | Form resource | https://example.org/form.pdf |
    When I am on the "Form resource" "smarturl activity editing" page logged in as "admin"
    And I expand all fieldsets
    Then "(//div[starts-with(@id, 'smu-builder-params')]//div[@data-region='row'])[1]" "xpath_element" should exist
    When I click on "Add parameter" "button"
    Then "(//div[starts-with(@id, 'smu-builder-params')]//div[@data-region='row'])[2]" "xpath_element" should exist
    When I click on "Remove row" "button"
    Then "(//div[starts-with(@id, 'smu-builder-params')]//div[@data-region='row'])[2]" "xpath_element" should not exist
    And I should see "https://example.org/form.pdf" in the "[data-region='preview']" "css_element"
