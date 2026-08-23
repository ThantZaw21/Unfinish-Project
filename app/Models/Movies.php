<?php
class Movie
{
    private int $id;
    private string $title;
    private string $description;
    private string $genre;
    private int $releaseYear;
    private float $rating;
    private ?string $image;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $genre,
        int $releaseYear,
        float $rating,
        ?string $image
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->genre = $genre;
        $this->releaseYear = $releaseYear;
        $this->rating = $rating;
        $this->image = $image;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getDescription(): string
    {
        return $this->description;
    }
    public function getGenre(): string
    {
        return $this->genre;
    }
    public function getReleaseYear(): int
    {
        return $this->releaseYear;
    }
    public function getRating(): float
    {
        return $this->rating;
    }
    public function getImage(): ?string
    {
        return $this->image;
    }
}

?>