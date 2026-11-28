
# Manual Testing Plan – Visitor Moments

## Test Environment

- Operating System: Windows
- Server: XAMPP
- Backend: PHP
- Database: MySQL
- Browser: Google Chrome

## Test Cases

| Test ID | Test Scenario | Expected Result |
|---|---|---|
| TC01 | Open homepage | Homepage loads |
| TC02 | Register with valid name and consent | Visitor account created |
| TC03 | Register without consent | Registration rejected |
| TC04 | Register with empty name | Validation error |
| TC05 | Login with valid visitor code | Visitor dashboard opens |
| TC06 | Login with invalid visitor code | Error displayed |
| TC07 | Upload one valid JPG | Photo uploaded |
| TC08 | Upload multiple valid photos | All valid photos uploaded |
| TC09 | Upload PDF file | File rejected |
| TC10 | Upload file larger than 5 MB | File rejected |
| TC11 | Upload more than 10 photos | Request rejected |
| TC12 | Open slideshow with photos | Photos displayed |
| TC13 | Wait 5 seconds | Next photo displayed |
| TC14 | Upload photo during slideshow | New photo appears after refresh |
| TC15 | Login with correct admin credentials | Admin dashboard opens |
| TC16 | Login with incorrect password | Access rejected |
| TC17 | Reject a photo | Photo disappears from slideshow |
| TC18 | Approve a rejected photo | Photo becomes eligible for slideshow |
| TC19 | Delete a photo | Database record and file removed |
| TC20 | Open admin dashboard without login | Redirected to admin login |

## Additional Tests

- Two visitors upload photos at approximately the same time.
- Two visitors upload files with identical original filenames.
- A visitor's consent is revoked and their photos are checked against the slideshow.
- A missing image file is excluded from the photo API.
- The slideshow works in full-screen mode.

## Test Results

Record actual results during testing.

| Test ID | Actual Result | Status |
|---|---|---|
| TC01–TC20 | To be completed | Not yet verified |

Status values: PASS / FAIL / NOT TESTED.
