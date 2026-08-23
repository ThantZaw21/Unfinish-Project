<?php
require_once __DIR__ . "/../Services/MovieService.php";

class MovieController
{
    private MovieService $movieService;

    public function __construct(MovieService $movieService)
    {
        $this->movieService = $movieService;
    }

    public function showMovies()
    {
        $movies = $this->movieService->getAllMovies();

        require_once __DIR__ . "/../Views/home/landing.php";
    }

    public function showCreate(): void
    {
        require_once __DIR__ . "/../Views/admin/movies/create.php";
    }

    public function create(): void
    {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $genre = $_POST['genre'];
        $releaseYear = (int) $_POST['release_year'];
        $rating = (float) $_POST['rating'];
        $image = $_POST['image'] ?? null;

        $success = $this->movieService->createMovie(
            $title,
            $description,
            $genre,
            $releaseYear,
            $rating,
            $image
        );

        if ($success) {
            $_SESSION['successUpload'] = "Uploaded Successfully";
            header("Location: ?page=movie-create");
            exit;
        }
    }
}

?>