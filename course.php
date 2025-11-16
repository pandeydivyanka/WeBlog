<?php
session_start();
require_once 'config/database.php';
require_once 'auth/auth.php';
require_once 'courses/course_manager.php';

$auth = new Auth();
$isLoggedIn = $auth->isLoggedIn();
$currentUser = $auth->getCurrentUser();

$course_id = $_GET['id'] ?? null;
if (!$course_id) {
    header('Location: dashboard.php');
    exit;
}

$courseManager = new CourseManager();
$course = $courseManager->getCourse($course_id);

if (!$course) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['title']); ?> - EduPlatform</title>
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
            max-width: 1400px;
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

        /* Course Layout */
        .course-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
        }

        .sidebar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            height: fit-content;
        }

        .main-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        /* Course Info */
        .course-info {
            margin-bottom: 30px;
        }

        .course-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .course-description {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .course-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6b7280;
        }

        .difficulty-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .difficulty-beginner { background: #dcfce7; color: #166534; }
        .difficulty-intermediate { background: #fef3c7; color: #92400e; }
        .difficulty-advanced { background: #fee2e2; color: #991b1b; }

        /* Lessons List */
        .lessons-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 20px;
        }

        .lessons-list {
            list-style: none;
        }

        .lesson-item {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            margin-bottom: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .lesson-item:hover {
            border-color: #4f46e5;
            box-shadow: 0 2px 10px rgba(79, 70, 229, 0.1);
        }

        .lesson-item.active {
            border-color: #4f46e5;
            background: #f8fafc;
        }

        .lesson-button {
            width: 100%;
            padding: 15px 20px;
            background: none;
            border: none;
            text-align: left;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }

        .lesson-button:hover {
            background: #f8fafc;
        }

        .lesson-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
        }

        .lesson-icon.completed {
            background: #10b981;
        }

        .lesson-icon.current {
            background: #4f46e5;
        }

        .lesson-icon.pending {
            background: #9ca3af;
        }

        .lesson-info {
            flex: 1;
        }

        .lesson-title {
            font-weight: 500;
            color: #1f2937;
            margin-bottom: 5px;
        }

        .lesson-duration {
            font-size: 0.9rem;
            color: #6b7280;
        }

        /* Lesson Content */
        .lesson-content {
            min-height: 400px;
        }

        .lesson-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
        }

        .lesson-title-large {
            font-size: 1.8rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .lesson-actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .content-area {
            line-height: 1.8;
            color: #374151;
        }

        .content-area h2 {
            color: #1f2937;
            margin: 30px 0 15px 0;
            font-size: 1.5rem;
        }

        .content-area h3 {
            color: #1f2937;
            margin: 25px 0 12px 0;
            font-size: 1.3rem;
        }

        .content-area p {
            margin-bottom: 15px;
        }

        .content-area ul, .content-area ol {
            margin: 15px 0;
            padding-left: 30px;
        }

        .content-area li {
            margin-bottom: 8px;
        }

        .content-area code {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }

        .content-area pre {
            background: #1f2937;
            color: #f9fafb;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
            margin: 20px 0;
        }

        .content-area pre code {
            background: none;
            padding: 0;
            color: inherit;
        }

        /* Progress Bar */
        .progress-section {
            margin-bottom: 30px;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .progress-text {
            font-weight: 500;
            color: #1f2937;
        }

        .progress-percentage {
            color: #4f46e5;
            font-weight: 600;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4f46e5, #667eea);
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        /* Navigation */
        .lesson-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
        }

        .nav-button {
            padding: 12px 25px;
            border: 2px solid #4f46e5;
            background: none;
            color: #4f46e5;
            border-radius: 10px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .nav-button:hover {
            background: #4f46e5;
            color: white;
        }

        .nav-button:disabled {
            border-color: #9ca3af;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .nav-button:disabled:hover {
            background: none;
            color: #9ca3af;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .course-layout {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                gap: 20px;
            }
            
            .nav {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .course-meta {
                flex-direction: column;
                gap: 10px;
            }
        }

        /* Loading State */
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
                <a href="courses.php">Courses</a>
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
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                <?php else: ?>
                    <a href="dashboard.php" class="btn btn-primary">Login to Continue</a>
                <?php endif; ?>
            </div>
        </header>

        <!-- Course Layout -->
        <div class="course-layout">
            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Course Info -->
                <div class="course-info">
                    <h2 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h2>
                    <p class="course-description"><?php echo htmlspecialchars($course['description']); ?></p>
                    
                    <div class="course-meta">
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span><?php echo $course['duration']; ?> hours</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-layer-group"></i>
                            <span><?php echo count($course['lessons']); ?> lessons</span>
                        </div>
                    </div>
                    
                    <span class="difficulty-badge difficulty-<?php echo $course['difficulty_level']; ?>">
                        <?php echo ucfirst($course['difficulty_level']); ?>
                    </span>
                </div>

                <?php if ($isLoggedIn): ?>
                    <!-- Progress Section -->
                    <div class="progress-section">
                        <div class="progress-header">
                            <span class="progress-text">Course Progress</span>
                            <span class="progress-percentage" id="progressPercentage">0%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" id="progressFill" style="width: 0%"></div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Lessons List -->
                <div class="lessons-section">
                    <h3 class="section-title">Lessons</h3>
                    <ul class="lessons-list" id="lessonsList">
                        <?php foreach ($course['lessons'] as $index => $lesson): ?>
                            <li class="lesson-item" data-lesson-id="<?php echo $lesson['id']; ?>">
                                <button class="lesson-button" onclick="loadLesson(<?php echo $lesson['id']; ?>)">
                                    <div class="lesson-icon pending" id="icon-<?php echo $lesson['id']; ?>">
                                        <i class="fas fa-play"></i>
                                    </div>
                                    <div class="lesson-info">
                                        <div class="lesson-title"><?php echo htmlspecialchars($lesson['title']); ?></div>
                                        <div class="lesson-duration">Lesson <?php echo $index + 1; ?></div>
                                    </div>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <div class="lesson-content" id="lessonContent">
                    <div class="loading">
                        <div class="spinner"></div>
                        <span>Select a lesson to begin learning</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentLessonId = null;
        let currentLessonIndex = 0;
        const lessons = <?php echo json_encode($course['lessons']); ?>;
        const courseId = <?php echo $course_id; ?>;

        // Load lesson content
        function loadLesson(lessonId) {
            currentLessonId = lessonId;
            currentLessonIndex = lessons.findIndex(lesson => lesson.id == lessonId);
            
            // Update active state
            document.querySelectorAll('.lesson-item').forEach(item => {
                item.classList.remove('active');
            });
            document.querySelector(`[data-lesson-id="${lessonId}"]`).classList.add('active');

            // Show loading
            document.getElementById('lessonContent').innerHTML = `
                <div class="loading">
                    <div class="spinner"></div>
                    <span>Loading lesson...</span>
                </div>
            `;

            // Fetch lesson content
            fetch('courses/course_manager.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=get_lesson&lesson_id=${lessonId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayLesson(data.lesson);
                    updateLessonStatus(lessonId);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('lessonContent').innerHTML = `
                    <div class="loading">
                        <span>Error loading lesson</span>
                    </div>
                `;
            });
        }

        function displayLesson(lesson) {
            const content = document.getElementById('lessonContent');
            content.innerHTML = `
                <div class="lesson-header">
                    <h1 class="lesson-title-large">${lesson.title}</h1>
                    <div class="lesson-actions">
                        <button class="btn btn-primary" onclick="markAsCompleted()">
                            <i class="fas fa-check"></i> Mark as Completed
                        </button>
                    </div>
                </div>
                <div class="content-area">
                    ${lesson.content}
                </div>
                <div class="lesson-navigation">
                    <button class="nav-button" onclick="previousLesson()" ${currentLessonIndex === 0 ? 'disabled' : ''}>
                        <i class="fas fa-arrow-left"></i> Previous Lesson
                    </button>
                    <button class="nav-button" onclick="nextLesson()" ${currentLessonIndex === lessons.length - 1 ? 'disabled' : ''}>
                        Next Lesson <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            `;
        }

        function previousLesson() {
            if (currentLessonIndex > 0) {
                loadLesson(lessons[currentLessonIndex - 1].id);
            }
        }

        function nextLesson() {
            if (currentLessonIndex < lessons.length - 1) {
                loadLesson(lessons[currentLessonIndex + 1].id);
            }
        }

        function markAsCompleted() {
            if (!currentLessonId) return;

            fetch('courses/course_manager.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=mark_completed&course_id=${courseId}&lesson_id=${currentLessonId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateLessonStatus(currentLessonId);
                    updateProgress();
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function updateLessonStatus(lessonId) {
            const icon = document.getElementById(`icon-${lessonId}`);
            if (icon) {
                icon.className = 'lesson-icon completed';
                icon.innerHTML = '<i class="fas fa-check"></i>';
            }
        }

        function updateProgress() {
            fetch('courses/course_manager.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=get_progress&course_id=${courseId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const completedLessons = data.progress.filter(p => p.completed).length;
                    const totalLessons = lessons.length;
                    const percentage = Math.round((completedLessons / totalLessons) * 100);
                    
                    document.getElementById('progressPercentage').textContent = `${percentage}%`;
                    document.getElementById('progressFill').style.width = `${percentage}%`;
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            <?php if ($isLoggedIn): ?>
            updateProgress();
            <?php endif; ?>
            
            // Load first lesson if available
            if (lessons.length > 0) {
                loadLesson(lessons[0].id);
            }
        });
    </script>
</body>
</html> 