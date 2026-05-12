<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Slider</title>
    <style>
        body {
            margin: 0; /* Remove default margin */
        }

        nav {
            margin: 0; /* Remove any margin from the navbar */
            padding: 0; /* Remove any padding from the navbar */
        }

        .slider {
            position: relative;
            width: 100%;
            height: 400px; /* Ensure a fixed height for the slider */
            overflow: hidden;
        }

        .slide {
            display: none;
            position: absolute;
            width: 100%;
            height: 100%; /* Ensure the slide fills the slider */
        }

        .slide img {
            width: 100%;
            height: 100%; /* Ensure the image fills the slide */
            object-fit: cover; /* Maintain aspect ratio and cover the area */
            object-position: top; /* Adjust the image to align from the top */
            overflow: hidden; /* Add overflow-hidden behavior */
            transform: scale(1.1); /* Add scale-110 behavior */
        }

        .slide.active {
            display: block;
        }

        button {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            z-index: 10;
            background-color: rgba(0, 0, 0, 0.5); /* Add a semi-transparent background */
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
        }

        button:hover {
            background-color: rgba(0, 0, 0, 0.7); /* Darken on hover */
        }
    </style>
</head>
<body>

<div class="slider">
    <div class="slide active">
        <img class="w-full scale-110" src="images/lpurank.png" alt="LPU Alumni Association">
    </div>
    <div class="slide">
        <img class="w-full scale-110" src="images/placement.jpg" alt="LPU Alumni Association">
    </div>
    <div class="slide">
        <img class="w-full scale-110" src="images/worldrank.jpg" alt="LPU Alumni Association">
    </div>
</div>
<button id="next">Next</button>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let currentIndex = 0;
        const slides = document.querySelectorAll('.slide');
        const totalSlides = slides.length;
        const nextButton = document.getElementById('next');

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                if (i === index) {
                    slide.classList.add('active');
                }
            });
        }

        function nextSlide() {
            currentIndex = (currentIndex + 1) % totalSlides;
            showSlide(currentIndex);
        }

        // Ensure the button click works
        nextButton.addEventListener('click', function() {
            nextSlide();
        });

        // Automatically change slides every 15 seconds
        setInterval(function() {
            nextSlide();
        }, 15000);
    });
</script>

</body>
</html>