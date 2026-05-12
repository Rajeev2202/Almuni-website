<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fundraising</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <header>
        <!-- ...existing code for header/navigation... -->
    </header>

    <main class="container mx-auto p-6">
        <section class="fundraising">
            <h1 class="text-4xl font-bold text-center mb-4">Fundraising</h1>
            <p class="text-center text-lg mb-8">Contribute back to your University/Institute through various initiatives</p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php
                // Example campaigns data (replace with dynamic data from your database)
                $campaigns = [
                    [
                        "title" => "Support Alumnus Nilesh Mandal",
                        "description" => "Support Alumnus Nilesh Mandal for Cancer Treatment of his Mother...",
                        "days_left" => 3,
                        "image" => "/path/to/image1.jpg"
                    ],
                    [
                        "title" => "Support Alumnus Adarsh Kumar Jha",
                        "description" => "Community Service Activity | Support Alumnus Adarsh Kumar Jha for his Cancer Treatment...",
                        "days_left" => 3,
                        "image" => "/path/to/image2.jpg"
                    ],
                    [
                        "title" => "School of Polytechnic | Alumni Support",
                        "description" => "School of Polytechnic- Alumni Student Support Funds 2024-25...",
                        "days_left" => null,
                        "image" => "/path/to/image3.jpg"
                    ],
                    // ...add more campaigns as needed...
                ];

                foreach ($campaigns as $campaign) {
                    echo '<div class="bg-white shadow-md rounded-lg overflow-hidden">';
                    echo '<img class="w-full h-48 object-cover" src="' . $campaign["image"] . '" alt="' . $campaign["title"] . '">';
                    echo '<div class="p-4">';
                    echo '<h3 class="text-xl font-semibold mb-2">' . $campaign["title"] . '</h3>';
                    echo '<p class="text-gray-600 mb-4">' . $campaign["description"] . '</p>';
                    if ($campaign["days_left"] !== null) {
                        echo '<p class="text-sm text-gray-500"><strong>' . $campaign["days_left"] . '</strong> Days to go</p>';
                    }
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
        </section>
    </main>

    <footer class="bg-gray-800 text-white text-center py-4">
        <!-- ...existing code for footer... -->
    </footer>
</body>
</html>
