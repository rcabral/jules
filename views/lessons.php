<div class="w-full max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">Lessons for <?php echo htmlspecialchars($course['title']); ?></h2>

    <?php if ($_SESSION['user_role'] === 'teacher'): ?>
    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <h3 class="text-xl font-bold mb-4">Add New Lesson</h3>
        <form action="/src/add_lesson.php" method="POST">
            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="title">
                    Title
                </label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="title" name="title" type="text" placeholder="Lesson Title" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="youtube_link">
                    YouTube Link
                </label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline" id="youtube_link" name="youtube_link" type="text" placeholder="https://www.youtube.com/watch?v=..." required>
            </div>
            <div class="flex items-center justify-between">
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                    Add Lesson
                </button>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <div class="bg-white shadow-md rounded">
        <table class="min-w-full">
            <thead>
                <tr>
                    <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Title</th>
                    <th class="px-6 py-3 border-b-2 border-gray-300"></th>
                </tr>
            </thead>
            <tbody class="bg-white">
                <?php foreach ($lessons as $lesson): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-500">
                            <a href="<?php echo htmlspecialchars($lesson['youtube_link']); ?>" target="_blank" class="text-blue-600 hover:text-blue-900"><?php echo htmlspecialchars($lesson['title']); ?></a>
                        </td>
                        <td class="px-6 py-4 whitespace-no-wrap text-right border-b border-gray-500 text-sm leading-5 font-medium">
                            <?php if ($_SESSION['user_role'] === 'teacher'): ?>
                                <a href="/edit_lesson.php?id=<?php echo $lesson['id']; ?>" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                <a href="/src/delete_lesson.php?id=<?php echo $lesson['id']; ?>" class="text-red-600 hover:text-red-900 ml-4">Delete</a>
                            <?php else: ?>
                                <a href="/src/mark_as_watched.php?id=<?php echo $lesson['id']; ?>" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Mark as Watched</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
