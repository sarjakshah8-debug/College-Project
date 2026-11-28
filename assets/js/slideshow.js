
const slideImage = document.getElementById("slideImage");
const emptyMessage = document.getElementById("emptyMessage");
const photoCounter = document.getElementById("photoCounter");
const fullscreenButton = document.getElementById("fullscreenButton");

let photos = [];
let currentIndex = 0;
let currentPhotoId = null;

// Display the selected photo
function showPhoto() {
    if (photos.length === 0) {
        slideImage.classList.add("hidden");
        emptyMessage.classList.remove("hidden");
        photoCounter.textContent = "No photos available";
        currentPhotoId = null;
        return;
    }

    if (currentIndex >= photos.length) {
        currentIndex = 0;
    }

    const photo = photos[currentIndex];

    slideImage.style.opacity = "0";

    const newImage = new Image();

    newImage.onload = function () {
        slideImage.src = newImage.src;
        slideImage.alt = "Visitor shared photo";
        slideImage.classList.remove("hidden");
        emptyMessage.classList.add("hidden");

        slideImage.style.opacity = "1";

        currentPhotoId = photo.id;

        photoCounter.textContent =
            `Photo ${currentIndex + 1} of ${photos.length}`;
    };

<<<<<<< HEAD
    
newImage.onerror = function () {
    console.error("Unable to load photo:", photo.id);

    // Remove the failed photo from the current list
    photos = photos.filter(item => item.id !== photo.id);

    if (currentIndex >= photos.length) {
        currentIndex = 0;
    }

    // showPhoto() displays the empty message if no photos remain
    showPhoto();
};

=======
    newImage.onerror = function () {
        slideImage.style.opacity = "1";
        currentIndex = (currentIndex + 1) % photos.length;
        showPhoto();
    };

    newImage.src = photo.photo_path;
}
>>>>>>> fd62840e7a47012fd66c0bb11bbc307b0b6b56eb

// Move to the next photo
function showNextPhoto() {
    if (photos.length === 0) return;

    currentIndex = (currentIndex + 1) % photos.length;
    showPhoto();
}

// Load photos from the PHP API
async function loadPhotos() {
    try {
        const response = await fetch("api/get-photos.php", {
            cache: "no-store"
        });

        if (!response.ok) {
            throw new Error("Unable to load photos");
        }

        const data = await response.json();

        if (!data.success) {
            throw new Error("Photo API returned an error");
        }

        const oldPhotoId = currentPhotoId;

        photos = data.photos;

        if (photos.length === 0) {
            currentIndex = 0;
            showPhoto();
            return;
        }

        // Keep showing the same photo if it still exists
        const existingIndex = photos.findIndex(
            photo => photo.id === oldPhotoId
        );

        if (existingIndex !== -1) {
            currentIndex = existingIndex;
        } else {
            currentIndex = 0;
        }

        showPhoto();

    } catch (error) {
        console.error(error);
        photoCounter.textContent = "Unable to load photos";
    }
}

// Full-screen button
fullscreenButton.addEventListener("click", async function () {
    try {
        if (!document.fullscreenElement) {
            await document.documentElement.requestFullscreen();
            fullscreenButton.textContent = "Exit Full Screen";
        } else {
            await document.exitFullscreen();
            fullscreenButton.textContent = "Full Screen";
        }
    } catch (error) {
        console.error("Fullscreen error:", error);
    }
});

// Keep button text correct when fullscreen is exited using Escape
document.addEventListener("fullscreenchange", function () {
    fullscreenButton.textContent =
        document.fullscreenElement ? "Exit Full Screen" : "Full Screen";
});

const slideImage = document.getElementById("slideImage");
const emptyMessage = document.getElementById("emptyMessage");
const photoCounter = document.getElementById("photoCounter");
const fullscreenButton = document.getElementById("fullscreenButton");

let photos = [];
let currentIndex = 0;
let currentPhotoId = null;

// Display the selected photo
function showPhoto() {
    if (photos.length === 0) {
        slideImage.classList.add("hidden");
        emptyMessage.classList.remove("hidden");
        photoCounter.textContent = "No photos available";
        currentPhotoId = null;
        return;
    }

    if (currentIndex >= photos.length) {
        currentIndex = 0;
    }

    const photo = photos[currentIndex];

    slideImage.style.opacity = "0";

    const newImage = new Image();

    newImage.onload = function () {
        slideImage.src = newImage.src;
        slideImage.alt = "Visitor shared photo";
        slideImage.classList.remove("hidden");
        emptyMessage.classList.add("hidden");

        slideImage.style.opacity = "1";

        currentPhotoId = photo.id;

        photoCounter.textContent =
            `Photo ${currentIndex + 1} of ${photos.length}`;
    };

    // Handle broken or unavailable images
    newImage.onerror = function () {
        console.error("Unable to load photo:", photo.id);

        photos = photos.filter(item => item.id !== photo.id);

        if (currentIndex >= photos.length) {
            currentIndex = 0;
        }

        showPhoto();
    };

    newImage.src = photo.photo_path;
}

// Move to the next photo
function showNextPhoto() {
    if (photos.length === 0) return;

    currentIndex = (currentIndex + 1) % photos.length;
    showPhoto();
}

// Load photos from PHP API
async function loadPhotos() {
    try {
        const response = await fetch("api/get-photos.php", {
            cache: "no-store"
        });

        if (!response.ok) {
            throw new Error("Unable to load photos");
        }

        const data = await response.json();

        if (!data.success) {
            throw new Error("Photo API returned an error");
        }

        const oldPhotoId = currentPhotoId;

        photos = data.photos;

        if (photos.length === 0) {
            currentIndex = 0;
            showPhoto();
            return;
        }

        // Keep displaying the same photo if it still exists
        const existingIndex = photos.findIndex(
            photo => String(photo.id) === String(oldPhotoId)
        );

        currentIndex = existingIndex !== -1 ? existingIndex : 0;

        showPhoto();

    } catch (error) {
        console.error(error);
        photoCounter.textContent = "Unable to load photos";
    }
}

// Fullscreen button
fullscreenButton.addEventListener("click", async function () {
    try {
        if (!document.fullscreenElement) {
            await document.documentElement.requestFullscreen();
        } else {
            await document.exitFullscreen();
        }
    } catch (error) {
        console.error("Fullscreen error:", error);
    }
});

// Update fullscreen button text
document.addEventListener("fullscreenchange", function () {
    fullscreenButton.textContent =
        document.fullscreenElement ? "Exit Full Screen" : "Full Screen";
});

// Initial loading
loadPhotos();

// Change photo every 5 seconds
setInterval(showNextPhoto, 5000);

// Check for new uploads every 10 seconds
setInterval(loadPhotos, 10000);

// Initial loading
loadPhotos();

// Change photo every 5 seconds
setInterval(showNextPhoto, 5000);

// Check for new uploads every 10 seconds
setInterval(loadPhotos, 10000);
