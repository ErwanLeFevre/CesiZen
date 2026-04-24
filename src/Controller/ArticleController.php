<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\ArticlesFavoris;
use App\Entity\Favoris;
use App\Repository\ArticleRepository;
use App\Repository\ArticlesFavorisRepository;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/articles')]
class ArticleController extends AbstractController
{
    #[Route('', name: 'app_articles')]
    public function index(Request $request, ArticleRepository $articleRepository, CategoryRepository $categoryRepository): Response
    {
        $categoryId = $request->query->get('categorie');
$category = $categoryId ? $categoryRepository->find($categoryId) : null;
        $articles = $category
            ? $articleRepository->findByCategory($category)
            : $articleRepository->findAllPublished();

        $categories = $categoryRepository->findAll();

        return $this->render('article/index.html.twig', [
            'articles' => $articles,
            'categories' => $categories,
            'currentCategory' => $category,
        ]);
    }

    #[Route('/{slug}', name: 'app_article_show')]
    public function show(Article $article, ArticleRepository $articleRepository): Response
    {
        if (!$article->isPublished() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createNotFoundException('Article non trouvé.');
        }

        $relatedArticles = $articleRepository->findRelated($article, 3);

        return $this->render('article/show.html.twig', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
        ]);
    }

    #[Route('/{slug}/favori', name: 'app_article_toggle_favorite', methods: ['POST'])]
    public function toggleFavorite(
        Article $article,
        ArticlesFavorisRepository $articlesFavorisRepo,
        EntityManagerInterface $em,
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $user = $this->getUser();

        // Cherche un favori article existant pour cet utilisateur + article
        $existing = $articlesFavorisRepo->createQueryBuilder('af')
            ->join('af.favoris', 'f')
            ->where('f.user = :user')
            ->andWhere('af.article = :article')
            ->setParameter('user', $user)
            ->setParameter('article', $article)
            ->getQuery()
            ->getOneOrNullResult();

        if ($existing) {
            $em->remove($existing->getFavoris());
            $em->flush();
            $this->addFlash('success', 'Article retiré de vos favoris.');
        } else {
            $favoris = new Favoris('article');
            $favoris->setUser($user);

            $af = new ArticlesFavoris();
            $af->setFavoris($favoris);
            $af->setArticle($article);

            $em->persist($favoris);
            $em->persist($af);
            $em->flush();
            $this->addFlash('success', 'Article ajouté à vos favoris !');
        }

        return $this->redirectToRoute('app_article_show', ['slug' => $article->getSlug()]);
    }
}
