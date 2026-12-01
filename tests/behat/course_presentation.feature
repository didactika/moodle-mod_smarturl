@mod @mod_smarturl @javascript
Feature: Show a Smart URL resource on the course page by its layout
  In order to recognise and open a resource from the course page
  As a course participant
  I see each layout as Moodle draws an activity, with its metadata and its cover

  Background:
    Given the following "courses" exist:
      | fullname            | shortname |
      | Presentation course | PRESENT   |
    And the following "activities" exist:
      | activity | course  | idnumber | name           | intro              | showdescription | externalurl                   | thumbnail_url                 | presentation_json                 |
      | smarturl | PRESENT | link     | Link resource  | Link description.  | 1               | https://example.org/link.pdf  |                               | {"course":"LINK"}                 |
      | smarturl | PRESENT | card     | Card resource  | Card description.  | 0               | https://example.org/card.pdf  | https://example.org/cover.png | {"course":"CARD","poster":"URL"}  |
      | smarturl | PRESENT | image    | Image resource | Image description. | 0               | https://example.org/image.pdf | https://example.org/cover.png | {"course":"IMAGE","poster":"URL"} |
    And the following "mod_smarturl > metadata" exist:
      | activity      | key      | value   |
      | Link resource | language | Spanish |
      | Card resource | language | Spanish |

  @accessibility
  Scenario: A link shows its description and its metadata as badges, with no button of its own
    When I am on the "Presentation course" "course" page logged in as "admin"
    Then I should see "Link description." in the "Link resource" "activity"
    And I should see "Spanish" in the "Link resource" "activity"
    And "[data-region='launch']" "css_element" should not exist in the "Link resource" "activity"
    And the page should meet accessibility standards with "wcag2a, wcag2aa" extra tests

  Scenario: A card shows its cover, and its information opens in a dialog titled with the resource
    When I am on the "Presentation course" "course" page logged in as "admin"
    Then "[data-region='cover-image']" "css_element" should exist in the "Card resource" "activity"
    And I should not see "Spanish" in the "Card resource" "activity"
    When I click on "Resource information" "button" in the "Card resource" "activity"
    Then I should see "Spanish" in the "Card resource" "dialogue"
    And I should see "Language" in the "Card resource" "dialogue"

  Scenario: An image hides the name of the activity and its cover is the link, named for assistive technology
    When I am on the "Presentation course" "course" page logged in as "admin"
    Then "a[data-action='launch'][aria-label*='Image resource']" "css_element" should exist
    And "[data-region='cover-image']" "css_element" should exist in the "Image resource" "activity"
