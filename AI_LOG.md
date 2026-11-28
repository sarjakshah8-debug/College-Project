
# AI Usage Log – Visitor Moments

## 1. AI Tools Used

ChatGPT was used as a development assistant for project planning, PHP code generation, database design, debugging guidance and documentation.

## 2. Key Prompts Used

1. Help me understand the Visitor Moments Smart Photo Slideshow assignment.
2. Suggest a suitable technology stack using PHP.
3. Create a project folder structure for the PHP application.
4. Design the MySQL database schema for visitors, photos, consent and administrators.
5. Create a PDO database connection using PHP.
6. Implement new visitor registration and returning visitor login using unique visitor codes.
7. Create a secure multiple-photo upload system in PHP.
8. Implement a live photo slideshow using PHP, JavaScript and Fetch API.
9. Create an administrator dashboard to manage visitors and photos.
10. Prepare project documentation and a manual testing plan.

## 3. AI Mistakes Identified

### Mistake 1: Slideshow error handling

- **Problem:** The initial slideshow JavaScript called showPhoto() again whenever an image failed to load.
- **How identified:** Code review showed that if every image failed, the function could repeatedly call itself.
- **Correction:** Failed images are removed from the current in-memory list before trying the next image. This prevents endless recursion when all images fail.

### Mistake 2: Missing-file handling in the photo API

- **Problem:** The initial photo API checked the photo path format but did not confirm that the physical image file still existed.
- **How identified:** Reviewing the database and filesystem behaviour showed that a deleted or missing file could still be returned by the API.
- **Correction:** The API now checks that the image file exists before returning its path.

## 4. Human Verification

The developer manually tested:
- MySQL database connection.
- Visitor registration.
- Returning visitor login.
- Photo uploads.
- Slideshow display.
- Admin login and photo management.

Only mark a test as completed after personally verifying it.

## 5. Responsible AI Usage

- AI-generated code was reviewed before use.
- Database and upload behaviour was tested locally.
- Sensitive credentials should not be committed to GitHub.
- AI output was treated as a starting point rather than guaranteed error-free code.
