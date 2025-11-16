<?php
session_start();
require_once 'config/database.php';
require_once 'auth/auth.php';
require_once 'courses/course_manager.php';

$auth = new Auth();
$isLoggedIn = $auth->isLoggedIn();
$currentUser = $auth->getCurrentUser();

$courseManager = new CourseManager();
$courses = $courseManager->getAllCourses();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - EduPlatform</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 28px;
            font-weight: 700;
            color: #4f46e5;
            text-decoration: none;
        }

        .nav {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav a {
            text-decoration: none;
            color: #374151;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .nav a:hover {
            background: #f3f4f6;
            color: #4f46e5;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-primary:hover {
            background: #3730a3;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        /* Main Content */
        .main-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: #6b7280;
            font-size: 1.1rem;
        }

        /* Filters */
        .filters {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-label {
            font-weight: 500;
            color: #374151;
        }

        .filter-select {
            padding: 8px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            background: white;
            cursor: pointer;
        }

        .filter-select:focus {
            outline: none;
            border-color: #4f46e5;
        }

        .search-box {
            padding: 8px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            width: 250px;
        }

        .search-box:focus {
            outline: none;
            border-color: #4f46e5;
        }

        /* Course Grid */
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        .course-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .course-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            position: relative;
        }

        .course-category {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255, 255, 255, 0.9);
            color: #4f46e5;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .course-content {
            padding: 25px;
        }

        .course-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .course-description {
            color: #6b7280;
            margin-bottom: 20px;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .course-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .course-difficulty {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .difficulty-beginner { background: #dcfce7; color: #166534; }
        .difficulty-intermediate { background: #fef3c7; color: #92400e; }
        .difficulty-advanced { background: #fee2e2; color: #991b1b; }

        .course-duration {
            color: #6b7280;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .course-stats {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: #6b7280;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .course-actions {
            display: flex;
            gap: 10px;
        }

        .btn-outline {
            background: none;
            border: 2px solid #4f46e5;
            color: #4f46e5;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: #4f46e5;
            color: white;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #d1d5db;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #374151;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 20px;
            }
            
            .nav {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .filters {
                flex-direction: column;
                align-items: center;
            }
            
            .courses-grid {
                grid-template-columns: 1fr;
            }
            
            .course-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        /* Loading Animation */
        .loading {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 200px;
            color: #6b7280;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #4f46e5;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <a href="dashboard.php" class="logo">
                <i class="fas fa-graduation-cap"></i> EduPlatform
            </a>
            
            <nav class="nav">
                <a href="dashboard.php">Dashboard</a>
                <a href="courses.php" style="background: #f3f4f6; color: #4f46e5;">Courses</a>
                <a href="profile.php">Profile</a>
                <?php if ($isLoggedIn): ?>
                    <a href="progress.php">My Progress</a>
                <?php endif; ?>
            </nav>
            
            <div>
                <?php if ($isLoggedIn): ?>
                    <span style="color: #4f46e5; font-weight: 500; margin-right: 15px;">
                        Welcome, <?php echo htmlspecialchars($currentUser['full_name']); ?>
                    </span>
                    <button class="btn btn-secondary" onclick="logout()">Logout</button>
                <?php else: ?>
                    <a href="dashboard.php" class="btn btn-primary">Login to Continue</a>
                <?php endif; ?>
            </div>
        </header>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Explore Our Courses</h1>
                <p class="page-subtitle">Discover a world of knowledge with our comprehensive course catalog</p>
            </div>

            <!-- Filters -->
            <div class="filters">
                <div class="filter-group">
                    <label class="filter-label">Category:</label>
                    <select class="filter-select" id="categoryFilter">
                        <option value="">All Categories</option>
                        <option value="Programming">Programming</option>
                        <option value="Web Development">Web Development</option>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Data Science">Data Science</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label class="filter-label">Difficulty:</label>
                    <select class="filter-select" id="difficultyFilter">
                        <option value="">All Levels</option>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label class="filter-label">Search:</label>
                    <input type="text" class="search-box" id="searchBox" placeholder="Search courses...">
                </div>
            </div>

            <!-- Course Grid -->
            <div class="courses-grid" id="coursesGrid">
                <?php if (empty($courses)): ?>
                    <div class="empty-state">
                        <i class="fas fa-book-open"></i>
                        <h3>No courses available</h3>
                        <p>Check back later for new courses or run the setup script to add sample data.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($courses as $course): ?>
                        <div class="course-card" onclick="viewCourse(<?php echo $course['id']; ?>)">
                            <div class="course-image">
                                <div class="course-category"><?php echo htmlspecialchars($course['category']); ?></div>
                                <i class="fas fa-code"></i>
                            </div>
                            <div class="course-content">
                                <h3 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                                <p class="course-description"><?php echo htmlspecialchars($course['description']); ?></p>
                                
                                <div class="course-meta">
                                    <span class="course-difficulty difficulty-<?php echo $course['difficulty_level']; ?>">
                                        <?php echo ucfirst($course['difficulty_level']); ?>
                                    </span>
                                    <span class="course-duration">
                                        <i class="fas fa-clock"></i>
                                        <?php echo $course['duration']; ?> hours
                                    </span>
                                </div>
                                
                                <div class="course-stats">
                                    <div class="stat-item">
                                        <i class="fas fa-users"></i>
                                        <span>Enrolled: 0</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-star"></i>
                                        <span>Rating: 4.5</span>
                                    </div>
                                </div>
                                
                                <div class="course-actions">
                                    <button class="btn btn-primary">Start Learning</button>
                                    <button class="btn btn-outline">Preview</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Filter functionality
        document.getElementById('categoryFilter').addEventListener('change', filterCourses);
        document.getElementById('difficultyFilter').addEventListener('change', filterCourses);
        document.getElementById('searchBox').addEventListener('input', filterCourses);

        function filterCourses() {
            const category = document.getElementById('categoryFilter').value;
            const difficulty = document.getElementById('difficultyFilter').value;
            const search = document.getElementById('searchBox').value.toLowerCase();
            
            const courseCards = document.querySelectorAll('.course-card');
            
            courseCards.forEach(card => {
                const title = card.querySelector('.course-title').textContent.toLowerCase();
                const description = card.querySelector('.course-description').textContent.toLowerCase();
                const courseCategory = card.querySelector('.course-category').textContent;
                const courseDifficulty = card.querySelector('.course-difficulty').textContent.toLowerCase();
                
                const matchesCategory = !category || courseCategory === category;
                const matchesDifficulty = !difficulty || courseDifficulty === difficulty;
                const matchesSearch = !search || title.includes(search) || description.includes(search);
                
                if (matchesCategory && matchesDifficulty && matchesSearch) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function viewCourse(courseId) {
            window.location.href = `course.php?id=${courseId}`;
        }

        function logout() {
            fetch('auth/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=logout'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.href = 'dashboard.php';
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html> 