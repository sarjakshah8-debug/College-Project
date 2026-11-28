
# Assumptions – Visitor Moments

## 1. Visitor Identification

- Every new visitor registers using their name.
- The system generates a unique visitor code.
- Returning visitors use this code to access their previous account.
- Visitor codes are treated as private login credentials and should not be shared.

## 2. Photo Upload Rules

- Each upload request supports a maximum of 10 photos.
- Each photo must be no larger than 5 MB.
- Supported formats are JPG, PNG and WEBP.
- Files are checked using their actual MIME type and image data.
- The system generates random filenames to avoid filename conflicts.

## 3. Consent and Privacy

- Visitors must agree to photo sharing before registration is completed.
- Only visitors with active consent can have their photos displayed.
- Visitors should upload only photos they own or have permission to share.
- The administrator can reject or delete uploaded photos.
- If consent is revoked, the visitor's photos must no longer appear in the public slideshow.
- Visitors should be informed how to request removal of their photos.

## 4. Slideshow Behaviour

- Each photo is displayed for 5 seconds.
- The photo list refreshes every 10 seconds.
- Only approved photos with active owner consent are displayed.
- Photos from returning visitors are included.
- The slideshow is designed for a computer or smart TV browser.

## 5. Photo Approval

- Validated photos are automatically approved after upload.
- This decision supports the requirement that newly uploaded photos appear in the slideshow without waiting for manual approval.
- Administrators can reject or delete inappropriate photos at any time.

## 6. Simultaneous Uploads

- Each upload request is processed independently.
- Random filenames reduce the possibility of filename collisions.
- MySQL auto-increment IDs uniquely identify photo records.
- The database stores a separate record for every successfully uploaded photo.

## 7. Data Storage

- Visitor information is stored in MySQL.
- Photo files are stored in uploads/photos/.
- The database stores the photo's relative path and metadata.
- Deleting a visitor through the database cascades deletion of related database records. Physical photo files require separate cleanup.

## 8. Limitations

- Visitor login currently uses a unique visitor code rather than email or mobile verification.
- No password recovery system is provided for visitors.
- The project does not currently include cloud storage.
- The slideshow requires an internet connection to load Bootstrap from its CDN.
- The application is intended for academic demonstration and local hosting.
