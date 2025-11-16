<?php
require_once __DIR__ . '/../database/db.php';
$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM courses");
$stmt->execute();
$courses = $stmt->fetchAll();

$stmt = $db->prepare("SELECT lesson_id FROM watched_lessons WHERE user_id = ?");
$stmt->execute([$user_id]);
$watched_lessons = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="w-full max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">My Courses</h2>

    <div class="bg-white shadow-md rounded">
        <table class="min-w-full">
            <thead>
                <tr>
                    <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Title</th>
                    <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Progress</th>
                    <th class="px-6 py-3 border-b-2 border-gray-300"></th>
                </tr>
            </thead>
            <tbody class="bg-white">
                <?php foreach ($courses as $course):
                    $stmt = $db->prepare("SELECT id FROM lessons WHERE course_id = ?");
                    $stmt->execute([$course['id']]);
                    $lessons = $stmt->fetchAll(PDO::FETCH_COLUMN);
                    $total_lessons = count($lessons);
                    $watched_count = count(array_intersect($lessons, $watched_lessons));
                    $progress = $total_lessons > 0 ? ($watched_count / $total_lessons) * 100 : 0;
                ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-500">
                            <div class="text-sm leading-5 text-gray-900"><?php echo htmlspecialchars($course['title']); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-500">
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-blue-600 h-2.5 rounded-full" style="width: <?php echo $progress; ?>%"></div>
                            </div>
                            <span class="text-sm text-gray-600"><?php echo round($progress, 2); ?>%</span>
                        </td>
                        <td class="px-6 py-4 whitespace-no-wrap text-right border-b border-gray-500 text-sm leading-5 font-medium">
                            <a href="/lessons.php?course_id=<?php echo $course['id']; ?>" class="text-blue-600 hover:text-blue-900">View Lessons</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        <a href="/change_password.php" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Change Password</a>
    </div>
</div>
