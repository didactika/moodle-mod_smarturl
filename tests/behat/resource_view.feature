@mod @mod_smarturl @javascript
Feature: View a Smart URL document
  In order to inspect a document and its description
  As a course participant
  I can view both from the resource page

  Scenario: An embedded document keeps its description below the media
    Given the following "courses" exist:
      | fullname        | shortname |
      | Resource course | RESOURCE  |
    And the following "activities" exist:
      | activity | course   | idnumber  | name               | intro                    | externalurl                         | display_mode |
      | smarturl | RESOURCE | reference | Reference document | Document description.    | https://example.org/reference.pdf    | EMBED        |
    When I am on the "Reference document" "smarturl activity" page logged in as "admin"
    Then I should see "Document description."
    And ".mod-smarturl [data-region='player'] iframe" "css_element" should exist
    And ".mod-smarturl [data-region='description']" "css_element" should exist

  Scenario: A link shows as an activity of Moodle with its description only when the activity shows it
    Given the following "courses" exist:
      | fullname    | shortname |
      | Link course | LINKS     |
    And the following "activities" exist:
      | activity | course | idnumber | name        | intro              | externalurl                    | showdescription | presentation_json  |
      | smarturl | LINKS  | shown    | Shown link  | Shown description. | https://example.org/shown.pdf  | 1               | {"course":"LINK"}  |
      | smarturl | LINKS  | hidden   | Hidden link | Hidden text.       | https://example.org/hidden.pdf | 0               | {"course":"LINK"}  |
    When I am on the "Link course" "course" page logged in as "admin"
    Then I should see "Shown link"
    And I should see "Shown description."
    And I should not see "Hidden text."
    And "[data-region='launch']" "css_element" should not exist
    And "[data-region='course-title']" "css_element" should not exist
