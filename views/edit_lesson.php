<div class="w-full max-w-xs mx-auto">
    <form class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4" action="/src/update_lesson.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $lesson['id']; ?>">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="title">
                Title
            </label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="title" name="title" type="text" placeholder="Lesson Title" value="<?php echo htmlspecialchars($lesson['title']); ?>" required>
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="youtube_link">
                YouTube Link
            </label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline" id="youtube_link" name="youtube_link" type="text" placeholder="https://www.youtube.com/watch?v=..." value="<?php echo htmlspecialchars($lesson['youtube_link']); ?>" required>
        </div>
        <div class="flex items-center justify-between">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                Update Lesson
            </button>
        </div>
    </form>
</div>
