<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Association</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }
        .logo img {
            margin-left: 90px;
            margin-top: 15px;
            margin-bottom: 15px;
            height: 50px;
        }
        .contact {
            margin-right: 90px;
            margin-top: 15px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .contact span {
            margin-right: 10px;
            color: #999;
        }
        .contact a {
            margin-left: 10px;
        }
        .contact a img {
            height: 30px;
            width: 30px;
        }
        .main-nav ul {
            display: flex;
            list-style: none;
            justify-content: flex-end;
            padding: 0;
            margin: 0;
            background-color: black;
            position: relative;
        }
        .main-nav ul li {
            margin: 0;
            position: relative;
        }
        .main-nav ul li ul {
            list-style: none;
            padding: 0;
            margin: 0;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #ff6600;
            display: none;
            width: 300px;
        }
        .main-nav ul li ul li a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            width: 100%; /* Ensure hover spans the full width */
        }
        .main-nav ul li ul li a:hover {
            background-color: black; /* Hover color for dropdown items */
        }
        .main-nav ul li a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }
        .main-nav ul li a:hover,
        .main-nav ul li:hover > a {
            background-color: #ff6600; /* Hover color for main menu items */
        }
        .main-nav ul li:hover ul {
            display: block; /* Show dropdown on hover */
        }
    </style>
</head>
<body>
    <header>
        <div class="top-bar">
            <div class="logo">
                <img src="images/LPU_Logo.png" alt="LPU Alumni Association">
            </div>
            <div class="contact">
                <span>Contact us on</span>
                <a href="https://www.facebook.com/LPUUniversity"><img src="https://img.icons8.com/ios-filled/50/ff6600/facebook.png" alt="Facebook"></a>
                <a href="https://x.com/lpuuniversity"><img src="https://img.icons8.com/ios-filled/50/ff6600/twitter.png" alt="Twitter"></a>
                <a href="https://www.linkedin.com/school/lovely-professional-university/posts/?feedView=all"><img src="https://img.icons8.com/ios-filled/50/ff6600/linkedin.png" alt="LinkedIn"></a>
                <a href="https://www.youtube.com/user/LPUuniversity"><img src="https://img.icons8.com/ios-filled/50/ff6600/youtube.png" alt="YouTube"></a>
                <a href="mailto:alumnicentral@lpu.co.in"><img src="https://img.icons8.com/ios-filled/50/ff6600/email.png" alt="Email"></a>
                <a href="tel:7508183819"><img src="https://img.icons8.com/ios-filled/50/ff6600/phone.png" alt="Phone"></a>
            </div>
        </div>
    <nav class="main-nav">
    <ul style="display: flex; list-style: none; justify-content: flex-end; padding: 0; margin: 0; background-color: #333; position: relative;">
        <li style="margin: 0; position: relative;">
            <a href="#" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Contribute &#9662;</a>
            <ul style="list-style: none; padding: 0; margin: 0; position: absolute; top: 100%; left: 0; background-color: #ff6600; display: none; width: 300px;">
                <li><a href="DonationPortal.php" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Alumni Student Support Funds 2024-25</a></li>
                <li><a href="https://alumni.lpu.in/fundraising" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Other Alumni Fund Raising Campaigns</a></li>
            </ul>
        </li>
        <li style="margin: 0 15px; position: relative;">
            <a href="#" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Directory &#9662;</a>
            <ul style="list-style: none; padding: 0; margin: 0; position: absolute; top: 100%; left: 0; background-color: #ff6600; display: none; width: 300px;">
                <li><a href="#" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Search Alumni</a></li>
                <li><a href="#" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Search Faculty</a></li>
                <li><a href="https://alumni.lpu.in/page/sig" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Alumni SIG Directory</a></li>
                <li><a href="https://alumni.lpu.in/page/business-directory" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Business Directory</a></li>
                <li><a href="https://alumni.lpu.in/page/find-your-alumni-co-ordinator" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Find Your School Coordinator</a></li>
                <li><a href="https://alumni.lpu.in/page/student-alumni-relationship-cell" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Student Co ordinators (SARC)</a></li>
            </ul>
        </li>
        <li style="margin: 0 15px; position: relative;">
            <a href="#" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Careers &#9662;</a>
            <ul style="list-style: none; padding: 0; margin: 0; position: absolute; top: 100%; left: 0; background-color: #ff6600; display: none; width: 300px;">
                <li><a href="JobPortal.php" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Jobs</a></li>
                <li><a href="JobPortal.php" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Internships</a></li>
                <li><a href="NetworkingHub.php#mentorSection" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Mentorship</a></li>
                <li><a href="NetworkingHub.php#mentorSection" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Find a Mentor</a></li>
            </ul>
        </li>
        <li style="margin: 0 15px; position: relative;">
            <a href="#" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Events &#9662;</a>
            <ul style="list-style: none; padding: 0; margin: 0; position: absolute; top: 100%; left: 0; background-color: #ff6600; display: none; width: 300px;">
                <li><a href="#" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Chapter Core Committee Members</a></li>
                <li><a href="EventsReunions.php" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Event Registrations</a></li>
                <li><a href="https://alumni.lpu.in/chapters" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Chapters</a></li>
                <li><a href="EventsReunions.php" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Alumni Event Calendar</a></li>
                <li><a href="https://alumni.lpu.in/page/nominations-for-alumni-award-2025" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Nominations - Alumni Awards 2025 - Regular</a></li>
                <li><a href="https://alumni.lpu.in/page/nominations-for-alumni-award-2025-lpu-distance-or-online-mode" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Nomination Alumni Awards 2025 (Distance Education)</a></li>
            </ul>
        </li>
        <li style="margin: 0 15px; position: relative;">
            <a href="#" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Benefits &#9662;</a>
            <ul style="list-style: none; padding: 0; margin: 0; position: absolute; top: 100%; left: 0; background-color: #ff6600; display: none; width: 300px;">
                <li><a href="https://alumni.lpu.in/page/certification-by-automation-anywhere" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Online Courses</a></li>
                <li><a href="https://alumni.lpu.in/page/alumni-services1" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Alumni Services</a></li>
                <li><a href="change_password.php" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">UMS Password Reset</a></li>
            </ul>
        </li>
        <li style="margin: 0 15px; position: relative;">
            <a href="#" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">More &#9662;</a>
            <ul style="list-style: none; padding: 0; margin: 0; position: absolute; top: 100%; left: 0; background-color: #ff6600; display: none; width: 300px;">
                <li><a href="https://alumni.lpu.in/page/elite-alumni-clubs" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Elite Alumni</a></li>
                <li><a href="https://happenings.lpu.in" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Happenings at LPU</a></li>
                <li><a href="https://alumni.lpu.in/page/alumni-award-details1" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Alumni Awards</a></li>
                <li><a href="https://alumni.lpu.in/page/notable-alumni" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Notable Alumni</a></li>
                <li><a href="SuccessStories.php" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Alumni Stories</a></li>
                <li><a href="https://alumni.lpu.in/page/annual-alumni-magazine" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Alumni Magazine</a></li>
                <li><a href="https://alumni.lpu.in/news?tag=" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">News & Updates</a></li>
                <li><a href="https://alumni.lpu.in/page/volunteer-opportunities-2020-21" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Volunteer Opportunities</a></li>
                <li><a href="https://alumni.lpu.in/faq" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">FAQ</a></li>
            </ul>
        </li>
        <li style="margin: 0 15px;"><a href="index.php" style="color: white; text-decoration: none; padding: 10px 15px; display: block;">Login</a></li>
    </ul>
</nav>
<script>
    // JavaScript to handle dropdown menu visibility
    document.querySelectorAll('.main-nav > ul > li').forEach(item => {
        item.addEventListener('mouseenter', () => {
            const dropdown = item.querySelector('ul');
            if (dropdown) dropdown.style.display = 'block';
        });
        item.addEventListener('mouseleave', () => {
            const dropdown = item.querySelector('ul');
            if (dropdown) dropdown.style.display = 'none';
        });
    });
</script>
    </header>
</body>
</html>