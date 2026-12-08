
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header class="header" id="home">
        <div class="logo">Learn<span>Hub</span></div>
        <p>Your journey to knowledge starts here.</p>
    </header>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
        <a href="#contact">Contact</a>
    </nav>

    <!-- Main Layout -->
    <div class="layout">

        <main class="main-content">

            <!-- Welcome Section -->
            <section class="hero">
                <h1>Welcome to LearnHub</h1>
                <p>Learn new skills, explore educational resources,
                   and achieve your academic goals.</p>
                <a href="#courses" class="btn">Explore Courses</a>
            </section>

            <!-- Courses Section -->
            <section id="courses">
                <h2>Popular Courses</h2>

                <div class="course-grid">

                    <article class="course-card">
                        <img
                            src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=600&q=80"
                            alt="Laptop used for programming and web development">
                        <h3>Web Development</h3>
                        <p>Learn HTML, CSS and the basics of creating websites.</p>
                        <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development"
                           target="_blank" rel="noopener">Learn More</a>
                    </article>

                    <article class="course-card">
                        <img
                            src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=600&q=80"
                            alt="Computer screen displaying programming code">
                        <h3>Programming</h3>
                        <p>Develop problem-solving skills and learn programming.</p>
                        <a href="https://www.w3schools.com/python/"
                           target="_blank" rel="noopener">Learn More</a>
                    </article>

                    <article class="course-card">
                        <img
                            src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=600&q=80"
                            alt="Books and study materials on a desk">
                        <h3>Study Skills</h3>
                        <p>Improve your learning habits and study techniques.</p>
                        <a href="https://www.open.edu/openlearn/"
                           target="_blank" rel="noopener">Learn More</a>
                    </article>

                </div>
            </section>

            <!-- Resources Section -->
            <section id="resources">
                <h2>Learning Resources</h2>

                <div class="resource-box">
                    <h3>Useful Study Materials</h3>
                    <ul>
                        <li>
                            <a href="https://developer.mozilla.org/"
                               target="_blank" rel="noopener">
                                HTML and CSS Tutorials
                            </a>
                        </li>
                        <li>
                            <a href="https://www.w3schools.com/"
                               target="_blank" rel="noopener">
                                Programming Tutorials
                            </a>
                        </li>
                        <li>
                            <a href="https://www.khanacademy.org/"
                               target="_blank" rel="noopener">
                                Free Educational Lessons
                            </a>
                        </li>
                        <li>
                            <a href="https://openstax.org/"
                               target="_blank" rel="noopener">
                                Free Textbooks
                            </a>
                        </li>
                    </ul>
                </div>

                <figure class="study-figure">
                    <img
                        src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1000&q=80"
                        alt="Books arranged on library shelves">
                    <figcaption>
                        Reading and practising every day helps you learn.
                    </figcaption>
                </figure>
            </section>

            <!-- Multimedia Section -->
            <section id="media">
                <h2>Educational Multimedia</h2>

                <div class="media-box">
                    <h3>Watch a Learning Video</h3>
                    <video controls width="100%">
                        <source
                            src="https://www.w3schools.com/html/mov_bbb.mp4"
                            type="video/mp4">
                        Your browser does not support video playback.
                    </video>
                    <p>Example HTML5 video player.</p>
                </div>

                <div class="media-box">
                    <h3>Listen to Audio</h3>
                    <audio controls>
                        <source
                            src="https://www.w3schools.com/html/horse.mp3"
                            type="audio/mpeg">
                        Your browser does not support audio playback.
                    </audio>
                    <p>Example HTML5 audio player.</p>
                </div>
            </section>

        </main>

        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Study Corner</h2>

            <h3>Study Tips</h3>
            <ul>
                <li>Set daily learning goals.</li>
                <li>Take short breaks.</li>
                <li>Practise what you learn.</li>
                <li>Review your notes regularly.</li>
            </ul>

            <div class="announcement">
                <h3>Announcement</h3>
                <p>Explore the resources and start learning something new today!</p>
            </div>

            <h3>Quick Links</h3>
            <p><a href="https://www.bbc.co.uk/bitesize"
                  target="_blank" rel="noopener">Study Guides</a></p>
            <p><a href="https://www.coursera.org/"
                  target="_blank" rel="noopener">Online Courses</a></p>
        </aside>

    </div>

    <!-- Footer -->
    <footer id="contact">
        <h3>LearnHub</h3>
        <p>Supporting students through knowledge and technology.</p>
        <p>Email: learnhub@example.com</p>
        <p>&copy; 2026 LearnHub. All rights reserved.</p>
    </footer>

</body>
</html>
