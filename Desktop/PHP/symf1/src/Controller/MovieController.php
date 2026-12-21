<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovieController extends AbstractController
{
    /**
     * Тестовый список фильмов.
     */
    private const MOVIES = [
        [
            'id' => 1,
            'title' => 'Inception',
            'year' => 2010,
            'description' => 'Вор, который крадёт идеи из снов, получает задание внедрить идею в чужое подсознание.',
        ],
        [
            'id' => 2,
            'title' => 'The Matrix',
            'year' => 1999,
            'description' => 'Хакер узнаёт, что реальность — это симуляция, и присоединяется к борьбе против машин.',
        ],
        [
            'id' => 3,
            'title' => 'Interstellar',
            'year' => 2014,
            'description' => 'Группа исследователей отправляется через червоточину в поисках нового дома для человечества.',
        ],
    ];

    #[Route('/movies', name: 'movie_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => self::MOVIES,
        ]);
    }

    #[Route('/movies/{id}', name: 'movie_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): Response
    {
        $movie = null;

        foreach (self::MOVIES as $item) {
            if ($item['id'] === $id) {
                $movie = $item;
                break;
            }
        }

        if ($movie === null) {
            throw $this->createNotFoundException(sprintf('Фильм с id %d не найден.', $id));
        }

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }
}