<?php
require_once __DIR__ . '/../database/db.php';
$teacher_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM courses WHERE teacher_id = ?");
$stmt->execute([$teacher_id]);
$courses = $stmt->fetchAll();
?>

<div class="w-full max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">My Courses</h2>

    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <h3 class="text-xl font-bold mb-4">Add New Course</h3>
        <form action="/src/add_course.php" method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="title">
                    Title
                </label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="title" name="title" type="text" placeholder="Course Title" required>
            </div>
            <div class="flex items-center justify-between">
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                    Add Course
                </button>
            </div>
        </form>
    </div>

    <div class="mb-4">
        <a href="/add_user.php" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add User</a>
    </div>

    <div class="bg-white shadow-md rounded">
        <table class="min-w-full">
            <thead>
                <tr>
                    <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Title</th>
                    <th class="px-6 py-3 border-b-2 border-gray-300"></th>
                </tr>
            </thead>
            <tbody class="bg-white">
                <?php foreach ($courses as $course): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-500">
                            <div class="text-sm leading-5 text-gray-900"><?php echo htmlspecialchars($course['title']); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-no-wrap text-right border-b border-gray-500 text-sm leading-5 font-medium">
                            <a href="/lessons.php?course_id=<?php echo $course['id']; ?>" class="text-blue-600 hover:text-blue-900 mr-4">View Lessons</a>
                            <a href="/edit_course.php?id=<?php echo $course['id']; ?>" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            <a href="/src/delete_course.php?id=<?php echo $course['id']; ?>" class="text-red-600 hover:text-red-900 ml-4">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
