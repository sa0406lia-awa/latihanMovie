<?php

namespace App\Services;

use App\Repositories\Interfaces\MovieRepositoryInterface;

// Service layer for handling movie business logic
class MovieService
{
    protected $movieRepository;

    public function __construct(MovieRepositoryInterface $movieRepository)
    {
        $this->movieRepository = $movieRepository;
    }

    public function getAllMovies()
    {
        return $this->movieRepository->getAll();
    }

    public function getMovieById($id)
    {
        return $this->movieRepository->findById($id);
    }

    public function createMovie($request)
    {
        $movieData = $request->validated();

        if ($request->hasFile('foto_sampul')) {
            $movieData['foto_sampul'] = $request->file('foto_sampul')->store('movie_covers', 'public');
        }

        return $this->movieRepository->store($movieData);
    }

    public function updateMovie($request, $id)
    {
        $movieData = $request->all();

        return $this->movieRepository->update($id, $movieData);
    }

    public function deleteMovie($id)
    {
        return $this->movieRepository->delete($id);
    }
}
