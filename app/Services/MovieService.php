<?php 
require_once __DIR__. "/../Repositories/MovieRepository.php";

class MovieService{
    private MovieRepository $movieRepository;

    public function __construct(MovieRepository $movieRepository){
        $this->movieRepository = $movieRepository;
    }

    public function createMovie(
        string $title,
        string $description,
        string $genre,
        int $releaseYear,
        float $rating,
        ?string $image
    ):bool{
        return $this->movieRepository->create(
            $title,
            $description,
            $genre,
            $releaseYear,
            $rating,
            $image
        );
    }

    public function getAllMovies(){
        return $this->movieRepository->getAll();
    }
}

?>