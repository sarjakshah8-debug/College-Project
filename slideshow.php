
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Visitor Moments - Live Slideshow</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #080814;
            color: white;
            font-family: Arial, sans-serif;
            overflow: hidden;
        }

        .slideshow-container {
            height: 100vh;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .top-heading {
            position: absolute;
            top: 25px;
            z-index: 2;
            text-align: center;
        }

        .top-heading h1 {
            font-size: 32px;
            font-weight: bold;
        }

        .photo-area {
            width: 90%;
            height: 75vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #slideImage {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 12px;
            box-shadow: 0 0 35px rgba(120, 90, 255, 0.3);
            opacity: 1;
            transition: opacity 0.5s ease;
        }

        .bottom-bar {
            position: absolute;
            bottom: 25px;
            width: 90%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #emptyMessage {
            text-align: center;
            color: #c5c5d5;
        }

        .hidden {
            display: none;
        }

        @media (max-width: 600px) {
            .top-heading h1 {
                font-size: 23px;
            }

            .photo-area {
                width: 95%;
                height: 70vh;
            }

            .bottom-bar {
                width: 95%;
            }
        }
    </style>
</head>

<body>

<div class="slideshow-container">

    <div class="top-heading">
        <h1>📸 Visitor Moments</h1>
        <p>Memories Shared Together</p>
    </div>

    <div class="photo-area">

        <img id="slideImage"
             class="hidden"
             src=""
             alt="Visitor shared photo">

        <div id="emptyMessage">
            <h2>Welcome to Visitor Moments!</h2>
            <p>Waiting for visitors to share their photos...</p>
        </div>

    </div>

    <div class="bottom-bar">

        <span id="photoCounter">Loading photos...</span>

        <button id="fullscreenButton" class="btn btn-light">
            Full Screen
        </button>

    </div>

</div>

<script src="assets/js/slideshow.js"></script>

</body>
</html>
