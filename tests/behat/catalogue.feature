@mod @mod_smarturl @javascript
Feature: Manage the catalogue of Smart URL
  In order to describe the resources of the site
  As an administrator
  I add, find, filter and delete the categories and fields of the catalogue

  Background:
    Given I log in as "admin"

  Scenario: A new category is listed and can be deleted after a confirmation
    When I visit "/mod/smarturl/admin.php?tab=categories"
    And I click on "Add category" "button"
    And I set the field "Name" to "Behat category"
    And I click on "Save changes" "button" in the "Add category" "dialogue"
    Then I should see "Behat category" in the "[data-region='tablewrap']" "css_element"
    When I click on "Delete Behat category" "button"
    Then I should see "Delete Behat category?"
    When I click on "Delete" "button" in the "Delete Behat category?" "dialogue"
    Then I should not see "Behat category" in the "[data-region='tablewrap']" "css_element"

  @accessibility
  Scenario: The search and the status chips narrow the list of fields
    When I visit "/mod/smarturl/admin.php?tab=fields"
    Then I should see "Publisher" in the "[data-region='tablewrap']" "css_element"
    And the page should meet accessibility standards with "wcag2a, wcag2aa" extra tests
    When I set the field "Search" in the "[data-region='filters']" "css_element" to "Language"
    And I wait "1" seconds
    Then I should see "Language" in the "[data-region='tablewrap']" "css_element"
    And I should not see "Publisher" in the "[data-region='tablewrap']" "css_element"
    When I click on "Clear filters" "button" in the "[data-region='filters']" "css_element"
    And I click on "Disabled" "button" in the "[data-region='chips']" "css_element"
    Then I should see "No results"

  Scenario: The dialog of a new field lists the General category once and starts on it
    When I visit "/mod/smarturl/admin.php?tab=fields"
    And I click on "Add field" "button"
    Then the field "Category" matches value "General"
    And "//select[@name='categoryid']/option[normalize-space(.)='General'][2]" "xpath_element" should not exist
