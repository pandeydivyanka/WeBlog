<?php
require_once 'config/database.php';
require_once 'courses/course_manager.php';

// Initialize database
initializeDatabase();

$courseManager = new CourseManager();
$conn = getConnection();

echo "<h2>Setting up sample data for EduPlatform...</h2>";

// Sample courses data
$courses = [
    [
        'title' => 'JavaScript Fundamentals',
        'description' => 'Learn the basics of JavaScript programming language. This course covers variables, functions, objects, and modern ES6+ features.',
        'category' => 'Programming',
        'difficulty_level' => 'beginner',
        'duration' => 8,
        'image_url' => 'js-fundamentals.jpg'
    ],
    [
        'title' => 'Python for Beginners',
        'description' => 'Start your programming journey with Python. Learn syntax, data structures, and basic programming concepts.',
        'category' => 'Programming',
        'difficulty_level' => 'beginner',
        'duration' => 10,
        'image_url' => 'python-beginners.jpg'
    ],
    [
        'title' => 'Web Development with HTML & CSS',
        'description' => 'Build beautiful websites from scratch. Learn HTML structure and CSS styling techniques.',
        'category' => 'Web Development',
        'difficulty_level' => 'beginner',
        'duration' => 6,
        'image_url' => 'web-dev.jpg'
    ]
];

// Insert courses
foreach ($courses as $course) {
    $courseId = $courseManager->createCourse(
        $course['title'],
        $course['description'],
        $course['category'],
        $course['difficulty_level'],
        $course['duration'],
        $course['image_url']
    );
    
    if ($courseId) {
        echo "<p>✓ Created course: {$course['title']}</p>";
        
        // Add sample lessons
        $lessons = [
            [
                'title' => 'Introduction',
                'content' => '<h2>Welcome to ' . $course['title'] . '</h2><p>This is an introduction lesson to get you started.</p>'
            ],
            [
                'title' => 'Getting Started',
                'content' => '<h2>Getting Started</h2><p>Learn the basics and set up your development environment.</p>'
            ],
            [
                'title' => 'First Project',
                'content' => '<h2>Your First Project</h2><p>Create your first project and apply what you\'ve learned.</p>'
            ]
        ];
        
        foreach ($lessons as $index => $lesson) {
            $success = $courseManager->addLesson(
                $courseId,
                $lesson['title'],
                $lesson['content'],
                $index + 1
            );
            
            if ($success) {
                echo "<p style='margin-left: 20px;'>✓ Added lesson: {$lesson['title']}</p>";
            }
        }
    }
}

echo "<h3>Sample data setup completed!</h3>";
echo "<p><a href='dashboard.php'>Go to Dashboard</a></p>";
?> 