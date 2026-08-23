<?php
require_once __DIR__ . "/../Database/Database.php";
require_once __DIR__ . "/../Models/Movies.php";

class MovieRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(
        string $title,
        string $description,
        string $genre,
        int $releaseYear,
        float $rating,
        ?string $image
    ): bool {
        $sql = "INSERT INTO movies (title, description, genre, release_year, rating, image)
                VALUES(:title, :description, :genre, :release_year, :rating, :image)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':genre' => $genre,
            ':release_year' => $releaseYear,
            ':rating' => $rating,
            ':image' => $image
        ]);
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM movies ORDER BY id DESC";

        $stmt = $this->pdo->query($sql);

        $movies = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $movies[] = new Movie(
                (int) $row['id'],
                $row['title'],
                $row['description'],
                $row['genre'],
                (int) $row['release_year'],
                (float) $row['rating'],
                $row['image']
            );
        }
        return $movies;
    }
}

?>