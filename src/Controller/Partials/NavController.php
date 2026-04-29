<?php
namespace App\Controller\Partials;

use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NavController extends AbstractController {

    public function getCategories(CategoryRepository $categoryRepository ): Response{
        return $this->render('partials/_nav_categories.html.twig', [

            'categories' => $categoryRepository->findAll(),

        ]);
    }

    // #[Route('/{id}', name: 'app_posts_by_category', methods: ['GET'])]
    // public function get_posts_by_category(CategoryRepository $categoryRepository, PostRepository $postRepository, Post $post): Response{
    //     return $this->render('partials/_nav_posts_by_category.html.twig', [
    //         'posts_by_category' => $postRepository->findBy([], ['category' => ]),
    //         'categories' => $categoryRepository->findAll(),
    //     ]);
    // }





}