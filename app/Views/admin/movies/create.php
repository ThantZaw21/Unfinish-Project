<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#0A0A0B] text-white flex items-center justify-center p-6">

    <div class="w-full max-w-xl bg-[#121215] border border-white/10 rounded-2xl p-8">

        <h1 class="text-2xl font-bold mb-6">
            Add New Movie
        </h1>

        <form method="POST" action="?page=movie-create">
            <?php if (isset($_SESSION['successUpload'])): ?>
                <div
                    class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-500/15">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <div>
                        <p class="font-semibold text-emerald-300">Movie Created Successfully</p>
                        <p class="text-xs text-emerald-400/70 mt-0.5">
                            The movie has been added to your movie collection.
                        </p>
                    </div>
                </div>
                <?php unset($_SESSION['successUpload']); ?> 
            <?php endif ?>
            <div class="mb-4">
                <label class="block text-sm text-slate-400 mb-2">
                    Movie Title
                </label>

                <input type="text" name="title" required
                    class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 outline-none focus:border-red-500">
            </div>

            <div class="mb-4">
                <label class="block text-sm text-slate-400 mb-2">
                    Description
                </label>

                <textarea name="description" required rows="4"
                    class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 outline-none focus:border-red-500"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm text-slate-400 mb-2">
                    Genre
                </label>

                <input type="text" name="genre" required placeholder="Action"
                    class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 outline-none focus:border-red-500">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">

                <div>
                    <label class="block text-sm text-slate-400 mb-2">
                        Release Year
                    </label>

                    <input type="number" name="release_year" required
                        class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 outline-none focus:border-red-500">
                </div>

                <div>
                    <label class="block text-sm text-slate-400 mb-2">
                        Rating
                    </label>

                    <input type="number" name="rating" step="0.1" min="0" max="10" required
                        class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 outline-none focus:border-red-500">
                </div>

            </div>

            <div class="mb-6">
                <label class="block text-sm text-slate-400 mb-2">
                    Image URL
                </label>

                <input type="text" name="image" placeholder="https://example.com/movie.jpg"
                    class="w-full px-4 py-3 rounded-lg bg-white/5 border border-white/10 outline-none focus:border-red-500">
            </div>

            <button type="submit" class="w-full py-3 rounded-lg bg-red-600 hover:bg-red-700 font-semibold transition">
                Add Movie
            </button>

        </form>

    </div>

</body>

</html>