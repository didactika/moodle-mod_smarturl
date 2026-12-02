@mod @mod_smarturl @javascript
Feature: Open a Smart URL resource in each layout of its viewer
  In order to read a resource where its teacher chose
  As a course participant
  I open it inline, in a dialog or on its site from the page of the resource

  Background:
    Given the following "courses" exist:
      | fullname      | shortname |
      | Viewer course | VIEWER    |
    And the following "activities" exist:
      | activity | course | idnumber | name            | externalurl                   | presentation_json                      |
      | smarturl | VIEWER | poster   | Poster resource | https://example.org/poster.pdf | {"launch":"ACTIVITY","viewer":"POSTER"} |
      | smarturl | VIEWER | modal    | Modal resource  | https://example.org/modal.pdf  | {"launch":"ACTIVITY","viewer":"MODAL"}  |
      | smarturl | VIEWER | direct   | Direct resource | https://example.org/direct.pdf | {"launch":"ACTIVITY","viewer":"LINK"}   |

  @accessibility
  Scenario: A poster loads the resource in its place when it is launched
    When I am on the "Poster resource" "smarturl activity" page logged in as "admin"
    Then "[data-region='player']" "css_element" should not exist
    And the page should meet accessibility standards with "wcag2a, wcag2aa" extra tests
    When I click on "Preview resource" "button"
    Then "[data-region='stage'] [data-region='player'] iframe" "css_element" should exist

  Scenario: A dialog shows the resource over the page when it is launched
    When I am on the "Modal resource" "smarturl activity" page logged in as "admin"
    And I click on "Open preview" "button"
    Then "[data-region='player'] iframe" "css_element" should exist in the "Modal resource" "dialogue"

  Scenario: A resource that opens on its site offers only the link to it
    When I am on the "Direct resource" "smarturl activity" page logged in as "admin"
    Then "a[data-action='launch'][href*='/mod/smarturl/go.php']" "css_element" should exist
    And "[data-region='player']" "css_element" should not exist
