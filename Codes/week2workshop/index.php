
<?php

$courses = [

    [
        "title" => "Programming Fundamentals",
        "description" => "Learn programming concepts, problem-solving, variables, loops and functions.",
        "image" => "images/programming.jpg",
        "alt" => "Computer programming on a laptop",
        "category" => "Programming",
        "link" => "https://www.w3schools.com/python/"
    ],

    [
        "title" => "Web Development",
        "description" => "Understand HTML, CSS and website development to create modern websites.",
        "image" => "images/webdesign.jpg",
        "alt" => "Web design workspace with computer",
        "category" => "Web Design",
        "link" => "https://www.w3schools.com/html/"
    ],

    [
        "title" => "Study Skills",
        "description" => "Improve time management, concentration, note-taking and exam preparation.",
        "image" => "images/study.jpg",
        "alt" => "Books and study materials on a desk",
        "category" => "Study",
        "link" => "https://www.khanacademy.org/"
    ],

    [
        "title" => "Flexbox Practice",
        "description" => "Learn CSS Flexbox properties through interactive puzzles and activities.",
        "image" => "images/froggy.png",
        "alt" => "A frog sitting on a lily pad",
        "category" => "Practice",
        "link" => "https://flexboxfroggy.com/"
    ]

];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="LearnHub - Student Learning Resource Platform">

    <title>LearnHub | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>


    <header class="header">

        <div class="logo">

            <h1>Learn<span>Hub.</span></h1>

            <p>Your Gateway to Knowledge</p>

        </div>

        <nav class="navbar">

            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>

        </nav>

    </header>


    <main id="home" class="container">

        <div class="main-content">



            <section class="hero">

                <div class="hero-text">

                    <p class="tagline">LEARN • GROW • SUCCEED</p>

                    <h2>Unlock Your Potential With LearnHub</h2>

                    <p>
                        Explore educational resources, improve your skills,
                        and discover new opportunities for academic success.
                    </p>

                    <a href="#courses" class="btn">Explore Courses</a>

                </div>

                <figure>

                    <img src="images/hero.png" alt="Student studying">

                    <figcaption>
                        Start your learning journey today.
                    </figcaption>

                </figure>

            </section>




            <section id="courses" class="section">

                <h2>Explore Popular Courses</h2>

                <p class="section-description">
                    Discover useful courses to develop your knowledge and skills.
                </p>

                <div class="course-grid">

                    <?php foreach ($courses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?php echo htmlspecialchars($course['image']); ?>"
                                alt="<?php echo htmlspecialchars($course['alt']); ?>"
                            >

                            <div class="card-content">

                                <h3>
                                    <?php echo htmlspecialchars($course['title']); ?>
                                </h3>

                                <p>
                                    <?php echo htmlspecialchars($course['description']); ?>
                                </p>

                                <p>
                                    <strong>Category:</strong>
                                    <?php echo htmlspecialchars($course['category']); ?>
                                </p>

                                <a
                                    href="<?php echo htmlspecialchars($course['link']); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Learn More →
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>



            
            <section id="resources" class="section">

                <h2>Learning Resources</h2>

                <p class="section-description">
                    Useful websites and materials to support your studies.
                </p>

                <div class="resource-list">

                    <article class="resource-item">

                        <h3>📘 Programming Tutorials</h3>

                        <p>
                            Learn programming through practical examples.
                        </p>

                        <a href="https://www.w3schools.com/" target="_blank">
                            Visit W3Schools
                        </a>

                    </article>


                    <article class="resource-item">

                        <h3>📗 Online Learning</h3>

                        <p>
                            Access free educational courses and lessons.
                        </p>

                        <a href="https://www.khanacademy.org/" target="_blank">
                            Visit Khan Academy
                        </a>

                    </article>


                    <article class="resource-item">

                        <h3>📙 Research Materials</h3>

                        <p>
                            Find academic research papers and publications.
                        </p>

                        <a href="https://scholar.google.com/" target="_blank">
                            Google Scholar
                        </a>

                    </article>

                </div>

            </section>




            <section id="media" class="section">

                <h2>Multimedia Learning</h2>

                <p class="section-description">
                    Learn through videos and audio materials.
                </p>

                <div class="media-box">

                    <article>

                        <h3>🎬 Educational Video</h3>

                        <video controls width="100%">

                            <source src="images/programming.mp4" type="video/mp4">

                            Your browser does not support video.

                        </video>

                        <p>
                            Watch an educational multimedia demonstration.
                        </p>

                    </article>


                    <article>

                        <h3>🎧 Audio Learning</h3>

                        <audio controls>

                            <source src="images/audio.mp3" type="audio/mpeg">

                            Your browser does not support audio.

                        </audio>

                        <p>
                            Listen to an audio sample while studying.
                        </p>

                    </article>

                </div>

            </section>




            <section id="about" class="section about">

                <h2>About LearnHub</h2>

                <p>
                    LearnHub is a student-focused learning resource platform
                    designed to make educational materials accessible.

                    Our goal is to encourage independent learning,
                    creativity and academic development.
                </p>

            </section>


        </div>




        <aside class="sidebar">



            <section class="sidebar-box">

                <h2>📢 Announcements</h2>

                <ul>

                    <li>New programming tutorials available.</li>

                    <li>Web development resources updated.</li>

                    <li>Prepare for upcoming assessments.</li>

                </ul>

            </section>




            <section class="sidebar-box">

                <h2>📅 Study Tips</h2>

                <ul>

                    <li>Create a daily study schedule.</li>

                    <li>Take regular short breaks.</li>

                    <li>Practice what you learn.</li>

                    <li>Review your notes regularly.</li>

                </ul>

            </section>




            <section class="sidebar-box">

                <h2>🌐 Useful Links</h2>

                <ul>

                    <li>
                        <a href="https://www.w3schools.com/">
                            W3Schools
                        </a>
                    </li>

                    <li>
                        <a href="https://www.coursera.org/">
                            Coursera
                        </a>
                    </li>

                    <li>
                        <a href="https://www.edx.org/">
                            edX
                        </a>
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org/">
                            Khan Academy
                        </a>
                    </li>

                </ul>

            </section>




            <section class="sidebar-box quote">

                <h3>💡 Motivation</h3>

                <p>
                    "The beautiful thing about learning is that nobody
                    can take it away from you."
                </p>

            </section>


        </aside>


    </main>




    <footer class="footer">

        <h2>LearnHub.</h2>

        <p>Empowering students through knowledge and education.</p>

        <p>© 2026 LearnHub. All Rights Reserved.</p>

        <p>Designed for Week 2 PHP Workshop.</p>

    </footer>


</body>

</html>
