<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\BlogCategory;
use App\Entity\BlogPost;
use App\Entity\BlogTag;
use App\Repository\BlogCategoryRepository;
use App\Repository\BlogPostRepository;
use App\Repository\BlogTagRepository;
use Doctrine\ORM\EntityManagerInterface;

final readonly class BlogContentFactory
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private BlogPostRepository $blogPostRepository,
        private BlogCategoryRepository $blogCategoryRepository,
        private BlogTagRepository $blogTagRepository,
    ) {
    }

    public function createFirstArticleIfNeeded(): bool
    {
        return $this->createPresentationArticleIfMissing();
    }

    public function synchronizeEditorialArticles(): int
    {
        $createdArticles = 0;

        if ($this->synchronizeLegacyPresentationArticle()) {
            ++$createdArticles;
        }

        if ($this->createPresentationArticleIfMissing()) {
            ++$createdArticles;
        }

        if ($this->createPhpStormArticleIfMissing()) {
            ++$createdArticles;
        }

        $createdArticles += $this->synchronizeSymfonyTwigLearningSeries();

        if ($this->upsertSymfonyTwigSeriesFinalArticle()) {
            ++$createdArticles;
        }

        if ($this->upsertNotionAutomationEditorialArticle()) {
            ++$createdArticles;
        }

        return $createdArticles;
    }

    private function synchronizeLegacyPresentationArticle(): bool
    {
        $post = $this->blogPostRepository->findOneBy(['slug' => 'moncif-aissaoui-developpeur-php-freelance']);

        if (!$post instanceof BlogPost || !$this->shouldRefreshLegacyPresentationArticle($post)) {
            return false;
        }

        $presentationCategory = $this->findOrCreateCategory(
            'Présentation',
            'presentation',
            'Articles pour présenter le parcours, la méthode de travail et le positionnement du site.',
            1,
        );

        $requiredTags = [
            $this->findOrCreateTag('Présentation', 'presentation'),
            $this->findOrCreateTag('PHP', 'php'),
            $this->findOrCreateTag('Symfony', 'symfony'),
            $this->findOrCreateTag('Freelance', 'freelance'),
            $this->findOrCreateTag('Parcours', 'parcours'),
        ];

        $post
            ->setTitle('Moncif Aissaoui, développeur PHP freelance en France')
            ->setExcerpt('Développeur PHP freelance en France, je conçois et reprends des backends, APIs et back-offices avec Symfony, Laravel, API Platform et WordPress, dans une logique simple, maintenable et utile.')
            ->setContent($this->firstArticleContent())
            ->setSeoTitle('Moncif Aissaoui, développeur PHP freelance en France')
            ->setMetaDescription('Présentation de Moncif Aissaoui, développeur PHP freelance basé en France : parcours, carrière, Symfony, Laravel, API Platform, WordPress, méthodes de travail et centres d’intérêt.')
            ->setOgTitle('Moncif Aissaoui, développeur PHP freelance en France')
            ->setOgDescription('Présentation de Moncif Aissaoui, développeur PHP freelance en France : backend, Symfony, Laravel, API Platform, WordPress, reprise d’existant et outils métier.')
            ->setPrimaryCategory($presentationCategory)
            ->setReadingTime(8);

        foreach ($requiredTags as $tag) {
            $post->addTag($tag);
        }

        return true;
    }

    private function createPresentationArticleIfMissing(): bool
    {
        if ($this->blogPostRepository->findOneBy(['slug' => 'moncif-aissaoui-developpeur-php-freelance']) instanceof BlogPost) {
            return false;
        }

        $presentationCategory = $this->findOrCreateCategory(
            'Présentation',
            'presentation',
            'Articles pour présenter le parcours, la méthode de travail et le positionnement du site.',
            1,
        );

        $tags = [
            $this->findOrCreateTag('Présentation', 'presentation'),
            $this->findOrCreateTag('PHP', 'php'),
            $this->findOrCreateTag('Symfony', 'symfony'),
            $this->findOrCreateTag('Freelance', 'freelance'),
            $this->findOrCreateTag('Parcours', 'parcours'),
        ];

        $post = (new BlogPost())
            ->setTitle('Qui je suis, ce que je fais et pourquoi ce site existe')
            ->setSlug('moncif-aissaoui-developpeur-php-freelance')
            ->setExcerpt('Une présentation claire de mon parcours, de ma façon de travailler, des technologies sur lesquelles j’interviens et de ce que je cherche à construire avec lemoncef.fr.')
            ->setContent($this->firstArticleContent())
            ->setFeaturedImagePath(null)
            ->setSeoTitle('Moncif Aissaoui, développeur PHP freelance en France')
            ->setMetaDescription('Présentation de Moncif Aissaoui, développeur PHP freelance basé en France : parcours, carrière, Symfony, Laravel, API Platform, WordPress, méthodes de travail et centres d’intérêt.')
            ->setOgTitle('Moncif Aissaoui, développeur PHP freelance en France')
            ->setOgDescription('Parcours, expertise backend, carrière, centres d’intérêt et positionnement de Moncif Aissaoui sur lemoncef.fr.')
            ->setStatus(BlogPost::STATUS_PUBLISHED)
            ->setPublishedAt(new \DateTimeImmutable('2026-04-04 10:00:00'))
            ->setReadingTime(8)
            ->setFeatured(true)
            ->setAuthorName('Moncif Aissaoui')
            ->setPrimaryCategory($presentationCategory);

        foreach ($tags as $tag) {
            $post->addTag($tag);
        }

        $this->entityManager->persist($post);

        return true;
    }

    private function shouldRefreshLegacyPresentationArticle(BlogPost $post): bool
    {
        $content = $post->getContent();

        return str_contains($content, '<p><a href="/contact">Parler d’un besoin</a></p>')
            || substr_count($content, '<h2>Pourquoi ce blog existe</h2>') > 1
            || substr_count($content, '<h2>Comment j’aborde un projet</h2>') > 1
            || substr_count($content, '<h2>Les projets sur lesquels je suis le plus à l’aise</h2>') > 1
            || substr_count($content, '<h2>Les problèmes que j’aide à résoudre</h2>') > 1
            || substr_count($content, '<h2>Besoin d’un développeur PHP freelance') > 1;
    }

    private function createPhpStormArticleIfMissing(): bool
    {
        $existingPost = $this->blogPostRepository->findOneBy(['slug' => 'comment-profiter-de-phpstorm-pour-mieux-coder-en-symfony']);

        if ($existingPost instanceof BlogPost) {
            if (null === $existingPost->getFeaturedImagePath()) {
                $existingPost->setFeaturedImagePath('phpstorm-symfony-workspace.jpg');
            }

            return false;
        }

        $symfonyCategory = $this->findOrCreateCategory(
            'Symfony',
            'symfony',
            'Articles autour de Symfony, du tooling, du code propre et des pratiques backend utiles en production.',
            2,
        );

        $tags = [
            $this->findOrCreateTag('Symfony', 'symfony'),
            $this->findOrCreateTag('PhpStorm', 'phpstorm'),
            $this->findOrCreateTag('PHP', 'php'),
            $this->findOrCreateTag('IDE', 'ide'),
            $this->findOrCreateTag('Productivité', 'productivite'),
        ];

        $post = (new BlogPost())
            ->setTitle('Comment profiter de PhpStorm pour mieux coder en Symfony')
            ->setSlug('comment-profiter-de-phpstorm-pour-mieux-coder-en-symfony')
            ->setExcerpt('Un tutoriel concret pour mieux utiliser PhpStorm avec Symfony : plugin Symfony, navigation, autocomplétion, routes, services, .env, console, inspections, refactorings et exemples de code à copier.')
            ->setContent($this->phpStormArticleContent())
            ->setFeaturedImagePath('phpstorm-symfony-workspace.jpg')
            ->setSeoTitle('PhpStorm et Symfony : le vrai tuto pour mieux coder')
            ->setMetaDescription('Apprenez à mieux coder en Symfony avec PhpStorm : configuration, plugin Symfony, navigation, inspections, console, .env, tests, refactorings et exemples concrets.')
            ->setOgTitle('PhpStorm et Symfony : le vrai tuto pour mieux coder')
            ->setOgDescription('Un guide concret pour exploiter PhpStorm dans un projet Symfony avec les bons réglages, les bons réflexes et des exemples utiles à copier.')
            ->setCanonicalUrl(null)
            ->setNoIndex(false)
            ->setStatus(BlogPost::STATUS_PUBLISHED)
            ->setPublishedAt(new \DateTimeImmutable('2026-04-06 11:30:00'))
            ->setReadingTime(13)
            ->setFeatured(true)
            ->setAuthorName('Moncif Aissaoui')
            ->setPrimaryCategory($symfonyCategory);

        foreach ($tags as $tag) {
            $post->addTag($tag);
        }

        $this->entityManager->persist($post);

        return true;
    }

    private function synchronizeSymfonyTwigLearningSeries(): int
    {
        $category = $this->findOrCreateCategory(
            'Tutoriels Symfony + Twig',
            'tutoriels-symfony-twig',
            'Série quotidienne pour apprendre à construire un blog Symfony + Twig étape par étape, du socle local à la production.',
            3,
        );
        $definitions = $this->symfonyTwigLearningSeriesDefinitions();
        $tagRegistry = $this->collectLearningSeriesTags($definitions);

        $createdArticles = 0;

        foreach ($definitions as $definition) {
            $post = $this->blogPostRepository->findOneBy(['slug' => $definition['slug']]);
            $isNewPost = !$post instanceof BlogPost;

            if ($isNewPost) {
                $post = new BlogPost();
                $this->entityManager->persist($post);
                ++$createdArticles;
            }

            $post
                ->setTitle($definition['title'])
                ->setSlug($definition['slug'])
                ->setExcerpt($definition['excerpt'])
                ->setContent($this->renderLearningArticleContent($definition))
                ->setFeaturedImagePath($this->buildLearningSeriesCoverUrl($definition['dayLabel'], $definition['coverTitle']))
                ->setSeoTitle($definition['seoTitle'])
                ->setMetaDescription($definition['metaDescription'])
                ->setOgTitle($definition['ogTitle'])
                ->setOgDescription($definition['ogDescription'])
                ->setCanonicalUrl(null)
                ->setNoIndex(false)
                ->setStatus(BlogPost::STATUS_PUBLISHED)
                ->setPublishedAt(new \DateTimeImmutable($definition['publishedAt']))
                ->setReadingTime($definition['readingTime'])
                ->setFeatured(false)
                ->setAuthorName('Moncif Aissaoui')
                ->setPrimaryCategory($category);

            foreach ($definition['tags'] as $tagDefinition) {
                $tag = $tagRegistry[$tagDefinition['slug']] ?? null;
                if ($tag instanceof BlogTag) {
                    $post->addTag($tag);
                }
            }
        }

        return $createdArticles;
    }

    private function upsertNotionAutomationEditorialArticle(): bool
    {
        $slug = 'organiser-tous-les-articles-du-blog-notion-automatisation';
        $post = $this->blogPostRepository->findOneBy(['slug' => $slug]);
        $isNewPost = !$post instanceof BlogPost;

        if ($isNewPost) {
            $post = new BlogPost();
            $this->entityManager->persist($post);
        }

        $category = $this->findOrCreateCategory(
            'Productivité',
            'productivite',
            'Méthodes concrètes de productivité, organisation Notion et automatisation éditoriale.',
            4,
        );

        $tags = [
            $this->findOrCreateTag('Notion', 'notion'),
            $this->findOrCreateTag('Productivité', 'productivite'),
            $this->findOrCreateTag('Automatisation', 'automatisation'),
            $this->findOrCreateTag('IA', 'ia'),
            $this->findOrCreateTag('Workflow', 'workflow'),
        ];

        $post
            ->setTitle('Comment organiser tous les articles du blog avec Notion et l’automatisation')
            ->setSlug($slug)
            ->setExcerpt('Une méthode simple pour centraliser tous les articles du blog, planifier le calendrier éditorial et automatiser le suivi dans Notion.')
            ->setContent($this->notionAutomationArticleContent())
            ->setFeaturedImagePath('https://placehold.co/1600x900/0f172a/e0f2fe/png?font=montserrat&text=Notion%20%2B%20Automatisation%20%7C%20Tous%20les%20articles%20du%20blog')
            ->setSeoTitle('Organiser tous les articles du blog avec Notion et l’automatisation')
            ->setMetaDescription('Méthode simple pour centraliser tous les articles du blog dans Notion et automatiser le suivi éditorial avec IA, sans complexité.')
            ->setOgTitle('Organiser tous les articles du blog avec Notion')
            ->setOgDescription('Workflow direct pour piloter un blog avec Notion, automatisation et IA, sans usine à gaz.')
            ->setCanonicalUrl(null)
            ->setNoIndex(false)
            ->setStatus(BlogPost::STATUS_PUBLISHED)
            ->setPublishedAt(new \DateTimeImmutable('2026-05-06 16:30:00'))
            ->setReadingTime(12)
            ->setFeatured(true)
            ->setAuthorName('Moncif Aissaoui')
            ->setPrimaryCategory($category);

        foreach ($tags as $tag) {
            $post->addTag($tag);
        }

        return $isNewPost;
    }

    private function upsertSymfonyTwigSeriesFinalArticle(): bool
    {
        $slug = 'serie-blog-symfony-twig-article-final-code-complet';
        $post = $this->blogPostRepository->findOneBy(['slug' => $slug]);
        $isNewPost = !$post instanceof BlogPost;

        if ($isNewPost) {
            $post = new BlogPost();
            $this->entityManager->persist($post);
        }

        $category = $this->findOrCreateCategory(
            'Tutoriels Symfony + Twig',
            'tutoriels-symfony-twig',
            'Série quotidienne pour apprendre à construire un blog Symfony + Twig étape par étape, du socle local à la production.',
            3,
        );

        $tags = [
            $this->findOrCreateTag('Symfony', 'symfony'),
            $this->findOrCreateTag('Twig', 'twig'),
            $this->findOrCreateTag('Composer', 'composer'),
            $this->findOrCreateTag('Déploiement', 'deploiement'),
            $this->findOrCreateTag('GitHub', 'github'),
            $this->findOrCreateTag('Tutoriel', 'tutoriel'),
        ];

        $post
            ->setTitle('Article final - Code complet du blog Symfony + Twig (de Composer à la prod)')
            ->setSlug($slug)
            ->setExcerpt('Le guide final de la série: tout le code de l’application pas à pas, de l’installation Composer au déploiement production, avec lien GitHub public et téléchargement ZIP.')
            ->setContent($this->symfonyTwigSeriesFinalArticleContent())
            ->setFeaturedImagePath('https://placehold.co/1600x900/0f172a/e0f2fe/png?font=montserrat&text=Article%20final%20%7C%20Code%20complet%20Symfony%20%2B%20Twig')
            ->setSeoTitle('Code complet Symfony + Twig : guide final de Composer au déploiement')
            ->setMetaDescription('Article final de la série Symfony + Twig : code complet étape par étape, installation Composer, architecture, blog, admin, SEO et déploiement production.')
            ->setOgTitle('Article final : code complet Symfony + Twig')
            ->setOgDescription('Le guide complet de l’application Symfony + Twig avec GitHub public et téléchargement ZIP.')
            ->setCanonicalUrl(null)
            ->setNoIndex(false)
            ->setStatus(BlogPost::STATUS_PUBLISHED)
            ->setPublishedAt(new \DateTimeImmutable('2026-05-06 19:00:00'))
            ->setReadingTime(15)
            ->setFeatured(true)
            ->setAuthorName('Moncif Aissaoui')
            ->setPrimaryCategory($category);

        foreach ($tags as $tag) {
            $post->addTag($tag);
        }

        return $isNewPost;
    }

    /**
     * @param list<array{tags: list<array{name: string, slug: string}>}> $definitions
     *
     * @return array<string, BlogTag>
     */
    private function collectLearningSeriesTags(array $definitions): array
    {
        $tags = [];

        foreach ($definitions as $definition) {
            foreach ($definition['tags'] as $tagDefinition) {
                if (!isset($tags[$tagDefinition['slug']])) {
                    $tags[$tagDefinition['slug']] = $this->findOrCreateTag(
                        $tagDefinition['name'],
                        $tagDefinition['slug'],
                    );
                }
            }
        }

        return $tags;
    }

    /**
     * @return list<array{
     *     dayLabel: string,
     *     coverTitle: string,
     *     title: string,
     *     slug: string,
     *     excerpt: string,
     *     seoTitle: string,
     *     metaDescription: string,
     *     ogTitle: string,
     *     ogDescription: string,
     *     publishedAt: string,
     *     readingTime: int,
     *     objective: string,
     *     introduction: list<string>,
     *     focus: list<string>,
     *     steps: list<array{
     *         title: string,
     *         paragraphs: list<string>,
     *         codeLanguage: string,
     *         code: string
     *     }>,
     *     checklist: list<string>,
     *     exercise: string,
     *     close: string,
     *     tags: list<array{name: string, slug: string}>
     * }>
     */
    private function symfonyTwigLearningSeriesDefinitions(): array
    {
        return [
            [
                'dayLabel' => 'Jour 01',
                'coverTitle' => 'Socle Symfony + Twig',
                'title' => 'Jour 1 - Poser le socle d’un blog Symfony + Twig propre',
                'slug' => 'serie-blog-symfony-twig-jour-01-socle-propre',
                'excerpt' => 'On démarre la série en créant un vrai socle Symfony propre : structure de projet, Twig, configuration locale et premiers tests de base.',
                'seoTitle' => 'Jour 1 : poser un socle Symfony + Twig propre pour un blog',
                'metaDescription' => 'Tutoriel jour 1 : créer la base d’un blog Symfony + Twig avec une structure saine, Twig configuré et des commandes prêtes à utiliser.',
                'ogTitle' => 'Série Symfony + Twig - Jour 1',
                'ogDescription' => 'Créer un socle propre pour un blog Symfony + Twig avant de développer les features.',
                'publishedAt' => '2026-04-25 09:00:00',
                'readingTime' => 11,
                'objective' => 'Installer un projet Symfony stable, brancher Twig proprement, et comprendre la structure minimale avant d’ajouter la moindre fonctionnalité métier.',
                'introduction' => [
                    'Avant de parler <code>entity</code>, <code>routing</code> ou <code>CRUD</code>, on pose une base solide. C’est ce qui évite de courir après des bugs de structure plus tard.',
                    'Dans ce premier article, on installe le socle, on active Twig et on prépare un environnement local propre pour travailler chaque jour sans friction.',
                ],
                'focus' => [
                    'Installer Symfony avec <code>composer</code> et vérifier les prérequis locaux.',
                    'Activer Twig pour le rendu serveur avec des templates lisibles.',
                    'Poser les premières conventions: dossier, nommage, variables d’environnement.',
                    'Valider que le projet démarre bien avant d’aller plus loin.',
                ],
                'steps' => [
                    [
                        'title' => 'Créer le projet et installer les packages de base',
                        'paragraphs' => [
                            'On démarre avec <code>symfony/skeleton</code> pour garder un projet léger et lisible. Ensuite on ajoute uniquement les briques utiles pour un blog.',
                            'L’idée est simple: installer peu, mais installer juste.',
                        ],
                        'codeLanguage' => 'bash',
                        'code' => <<<'CODE'
composer create-project symfony/skeleton blog-symfony-twig
cd blog-symfony-twig
composer require webapp
composer require symfony/asset symfony/validator symfony/string
CODE,
                    ],
                    [
                        'title' => 'Configurer l’environnement local',
                        'paragraphs' => [
                            'Le fichier <code>.env</code> centralise la config par défaut. On garde les secrets sensibles dans <code>.env.local</code> pour ne pas les versionner.',
                            'Prends l’habitude de vérifier la connexion base de données dès maintenant.',
                        ],
                        'codeLanguage' => 'dotenv',
                        'code' => <<<'CODE'
APP_ENV=dev
APP_SECRET=change-me-please
DATABASE_URL="mysql://blog:blog@127.0.0.1:3306/blog?serverVersion=8.0"
CODE,
                    ],
                    [
                        'title' => 'Lancer le serveur et valider le socle',
                        'paragraphs' => [
                            'Avant toute logique métier, valide que le serveur répond, que le cache est sain et que la configuration Symfony est cohérente.',
                            'Ce réflexe te fait gagner beaucoup de temps sur la suite de la série.',
                        ],
                        'codeLanguage' => 'bash',
                        'code' => <<<'CODE'
symfony serve -d
php bin/console about
php bin/console debug:container twig
CODE,
                    ],
                ],
                'checklist' => [
                    'Le projet démarre en local sans erreur.',
                    'Twig est disponible dans le container Symfony.',
                    'La base de données est déclarée correctement.',
                    'Tu connais le rôle de .env, .env.local et config/.',
                ],
                'exercise' => 'Crée une page /healthz minimale qui retourne "OK", puis vérifie-la dans ton navigateur. Ce sera utile pour la prod à la fin.',
                'close' => 'Demain, on crée la structure de données du blog avec une vraie <code>entity</code> et une migration propre.',
                'tags' => [
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                    ['name' => 'Twig', 'slug' => 'twig'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                    ['name' => 'Setup', 'slug' => 'setup'],
                ],
            ],
            [
                'dayLabel' => 'Jour 02',
                'coverTitle' => 'Entity BlogPost',
                'title' => 'Jour 2 - Modéliser les articles avec une entity BlogPost propre',
                'slug' => 'serie-blog-symfony-twig-jour-02-entity-blogpost',
                'excerpt' => 'On structure les données du blog avec une entity BlogPost propre, ses contraintes de validation et une migration SQL maintenable.',
                'seoTitle' => 'Jour 2 : créer une entity BlogPost propre en Symfony',
                'metaDescription' => 'Tutoriel jour 2 : création de l’entity BlogPost, validations, migration Doctrine et conventions de données utiles pour un blog.',
                'ogTitle' => 'Série Symfony + Twig - Jour 2',
                'ogDescription' => 'Créer une entity BlogPost propre avec Doctrine et des validations solides.',
                'publishedAt' => '2026-04-26 09:00:00',
                'readingTime' => 12,
                'objective' => 'Créer une entity claire pour les articles, avec des champs utiles en production et des règles de validation qui protègent la donnée.',
                'introduction' => [
                    'Un blog crédible commence par une donnée propre. Si le modèle est flou, le front et l’admin deviennent vite instables.',
                    'Aujourd’hui on crée un <code>BlogPost</code> orienté usage réel: titre, slug, extrait, contenu, statut et date de publication.',
                ],
                'focus' => [
                    'Choisir les bons champs métier dès le début.',
                    'Ajouter des contraintes de validation Symfony.',
                    'Produire une migration Doctrine lisible et vérifiable.',
                    'Préparer un modèle qui peut évoluer sans casse.',
                ],
                'steps' => [
                    [
                        'title' => 'Générer l’entity avec les champs essentiels',
                        'paragraphs' => [
                            'Commence simple, mais complet. Un article a besoin d’un <code>title</code>, d’un <code>slug</code>, d’un <code>excerpt</code>, d’un <code>content</code> et d’un statut.',
                            'Garde les types stricts et des longueurs réalistes.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
#[ORM\Entity]
class BlogPost
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank]
    private string $title = '';

    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank]
    private string $slug = '';

    #[ORM\Column(type: 'text')]
    private string $content = '';
}
CODE,
                    ],
                    [
                        'title' => 'Ajouter les règles de validation utiles',
                        'paragraphs' => [
                            'La validation évite d’enregistrer des contenus cassés depuis l’admin ou les formulaires publics.',
                            'C’est un garde-fou simple qui améliore la qualité fonctionnelle immédiatement.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
#[Assert\Length(max: 180)]
private string $title = '';

#[Assert\Regex(
    pattern: '/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
    message: 'Le slug doit être en minuscules avec des tirets.'
)]
private string $slug = '';

#[Assert\Length(min: 120, minMessage: 'Le contenu doit être assez détaillé.')]
private string $content = '';
CODE,
                    ],
                    [
                        'title' => 'Créer et exécuter la migration',
                        'paragraphs' => [
                            'Lis toujours le SQL généré. Une migration ne doit pas être appliquée "les yeux fermés".',
                            'Ce contrôle simple évite des erreurs coûteuses en staging ou prod.',
                        ],
                        'codeLanguage' => 'bash',
                        'code' => <<<'CODE'
php bin/console make:migration
php bin/console doctrine:migrations:migrate
php bin/console doctrine:schema:validate
CODE,
                    ],
                ],
                'checklist' => [
                    'Entity BlogPost créée avec des champs utiles.',
                    'Contraintes de validation ajoutées.',
                    'Migration exécutée sans erreur.',
                    'Schéma Doctrine validé.',
                ],
                'exercise' => 'Ajoute un champ booléen <code>featured</code> et teste une migration de modification propre.',
                'close' => 'Demain, on prépare le <code>Repository</code> et les requêtes pour afficher les articles publiés proprement.',
                'tags' => [
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                    ['name' => 'Doctrine', 'slug' => 'doctrine'],
                    ['name' => 'Entity', 'slug' => 'entity'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                ],
            ],
            [
                'dayLabel' => 'Jour 03',
                'coverTitle' => 'Repository + Slug',
                'title' => 'Jour 3 - Créer un repository lisible et gérer les slugs proprement',
                'slug' => 'serie-blog-symfony-twig-jour-03-repository-slug',
                'excerpt' => 'On crée les requêtes métier du blog avec Doctrine, et on fiabilise la génération de slugs pour éviter les collisions.',
                'seoTitle' => 'Jour 3 : repository Doctrine et gestion des slugs',
                'metaDescription' => 'Tutoriel jour 3 : requêtes publiées, tri, pagination future et génération de slugs uniques dans un blog Symfony.',
                'ogTitle' => 'Série Symfony + Twig - Jour 3',
                'ogDescription' => 'Structurer les requêtes du blog et fiabiliser la stratégie de slug.',
                'publishedAt' => '2026-04-27 09:00:00',
                'readingTime' => 11,
                'objective' => 'Séparer proprement la logique de récupération de contenu, et garantir des URLs stables avec des slugs uniques.',
                'introduction' => [
                    'Un bon <code>repository</code> évite de mettre des requêtes partout dans les controllers.',
                    'Un slug fiable protège ton SEO et empêche les liens cassés quand le contenu évolue.',
                ],
                'focus' => [
                    'Créer des méthodes métier explicites dans le repository.',
                    'Trier par date de publication de manière stable.',
                    'Gérer les collisions de slug proprement.',
                    'Préparer le terrain pour la pagination des prochains jours.',
                ],
                'steps' => [
                    [
                        'title' => 'Écrire une méthode findPublished() claire',
                        'paragraphs' => [
                            'Ta méthode doit retourner uniquement les articles publiés, triés du plus récent au plus ancien.',
                            'Ne mélange pas cette règle dans le controller.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
public function findPublished(int $limit = 10): array
{
    return $this->createQueryBuilder('post')
        ->andWhere('post.status = :status')
        ->setParameter('status', BlogPost::STATUS_PUBLISHED)
        ->orderBy('post.publishedAt', 'DESC')
        ->addOrderBy('post.id', 'DESC')
        ->setMaxResults($limit)
        ->getQuery()
        ->getResult();
}
CODE,
                    ],
                    [
                        'title' => 'Générer un slug depuis le titre',
                        'paragraphs' => [
                            'La classe <code>SluggerInterface</code> donne une base fiable pour transformer un titre en URL lisible.',
                            'On applique la règle au moment de la création et lors des updates éditoriaux.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
$slug = (string) $slugger->slug($title)->lower();

if ($this->blogPostRepository->findOneBy(['slug' => $slug])) {
    $slug = sprintf('%s-%s', $slug, date('His'));
}

$post->setSlug($slug);
CODE,
                    ],
                    [
                        'title' => 'Tester la stabilité des URLs',
                        'paragraphs' => [
                            'Crée deux articles avec un titre identique pour vérifier la stratégie de collision.',
                            'Ce test manuel évite des surprises après publication.',
                        ],
                        'codeLanguage' => 'bash',
                        'code' => <<<'CODE'
php bin/console doctrine:query:sql "SELECT slug, title FROM blog_post ORDER BY id DESC LIMIT 10"
CODE,
                    ],
                ],
                'checklist' => [
                    'Repository métier en place.',
                    'Tri par date cohérent.',
                    'Slug généré automatiquement.',
                    'Collision de slug gérée sans erreur SQL.',
                ],
                'exercise' => 'Ajoute une méthode <code>findPublishedBySlug()</code> qui ignore les brouillons.',
                'close' => 'Demain, on branchera les routes et controllers pour afficher la liste et le détail des articles.',
                'tags' => [
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                    ['name' => 'Doctrine', 'slug' => 'doctrine'],
                    ['name' => 'Slug', 'slug' => 'slug'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                ],
            ],
            [
                'dayLabel' => 'Jour 04',
                'coverTitle' => 'Routing + Controller',
                'title' => 'Jour 4 - Construire le routing et les controllers du blog',
                'slug' => 'serie-blog-symfony-twig-jour-04-routing-controllers',
                'excerpt' => 'On met en place les routes du blog et des controllers simples, propres, lisibles et prêts pour Twig.',
                'seoTitle' => 'Jour 4 : routing et controllers pour un blog Symfony',
                'metaDescription' => 'Tutoriel jour 4 : créer les routes /blog et /blog/{slug}, brancher les controllers et envoyer les données au template Twig.',
                'ogTitle' => 'Série Symfony + Twig - Jour 4',
                'ogDescription' => 'Mettre en place un routing propre et des controllers lisibles.',
                'publishedAt' => '2026-04-28 09:00:00',
                'readingTime' => 10,
                'objective' => 'Mettre en place des routes claires et un flux controller → repository → template sans logique métier parasite.',
                'introduction' => [
                    'Le <code>routing</code> est la colonne vertébrale de ton blog. Des routes simples et stables facilitent tout: SEO, partage, maintenance.',
                    'On va créer deux points d’entrée: la liste des articles et la page détail.',
                ],
                'focus' => [
                    'Déclarer des routes propres et explicites.',
                    'Injecter le repository dans le controller.',
                    'Renvoyer uniquement les articles publiés.',
                    'Préparer des réponses HTTP cohérentes (200 / 404).',
                ],
                'steps' => [
                    [
                        'title' => 'Créer la route de listing',
                        'paragraphs' => [
                            'La route /blog doit afficher un listing simple, propre et trié.',
                            'Le controller reste court: il orchestre seulement.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
#[Route('/blog', name: 'app_blog_index', methods: ['GET'])]
public function index(BlogPostRepository $blogPostRepository): Response
{
    return $this->render('blog/index.html.twig', [
        'posts' => $blogPostRepository->findPublished(12),
    ]);
}
CODE,
                    ],
                    [
                        'title' => 'Créer la route de détail',
                        'paragraphs' => [
                            'La route par slug doit retourner une 404 propre si l’article n’existe pas.',
                            'On évite les redirections bancales et les erreurs silencieuses.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
#[Route('/blog/{slug}', name: 'app_blog_show', methods: ['GET'])]
public function show(string $slug, BlogPostRepository $blogPostRepository): Response
{
    $post = $blogPostRepository->findPublishedBySlug($slug);
    if (!$post) {
        throw $this->createNotFoundException('Article introuvable.');
    }

    return $this->render('blog/show.html.twig', ['post' => $post]);
}
CODE,
                    ],
                    [
                        'title' => 'Valider les routes disponibles',
                        'paragraphs' => [
                            'Toujours vérifier les routes générées pour éviter les collisions de noms ou de chemins.',
                            'Ce check prend 5 secondes et évite beaucoup d’erreurs.',
                        ],
                        'codeLanguage' => 'bash',
                        'code' => <<<'CODE'
php bin/console debug:router | grep blog
CODE,
                    ],
                ],
                'checklist' => [
                    '/blog retourne une liste.',
                    '/blog/{slug} retourne l’article attendu.',
                    '404 propre si le slug n’existe pas.',
                    'Aucune logique SQL dans le controller.',
                ],
                'exercise' => 'Ajoute un paramètre <code>?preview=1</code> côté admin pour afficher un brouillon sans le publier.',
                'close' => 'Demain, on travaille le front Twig: layout, cartes d’articles et page détail lisible.',
                'tags' => [
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                    ['name' => 'Routing', 'slug' => 'routing'],
                    ['name' => 'Controller', 'slug' => 'controller'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                ],
            ],
            [
                'dayLabel' => 'Jour 05',
                'coverTitle' => 'Twig Layout Blog',
                'title' => 'Jour 5 - Structurer le layout Twig du blog pour une lecture confortable',
                'slug' => 'serie-blog-symfony-twig-jour-05-layout-lecture',
                'excerpt' => 'On construit un vrai layout Twig de blog: templates réutilisables, cartes cohérentes et page article lisible sur desktop et mobile.',
                'seoTitle' => 'Jour 5 : layout Twig lisible pour un blog Symfony',
                'metaDescription' => 'Tutoriel jour 5 : organisation des templates Twig, composants réutilisables et hiérarchie visuelle pour un blog technique.',
                'ogTitle' => 'Série Symfony + Twig - Jour 5',
                'ogDescription' => 'Créer un layout Twig propre et confortable pour la lecture d’articles.',
                'publishedAt' => '2026-04-29 09:00:00',
                'readingTime' => 12,
                'objective' => 'Transformer des templates bruts en une vraie expérience de lecture: hiérarchie visuelle, composants réutilisables et cohérence éditoriale.',
                'introduction' => [
                    'Un blog technique doit être agréable à lire. Si ton template est désordonné, même un bon contenu perd en impact.',
                    'On va garder Twig simple, mais propre: blocs clairs, composants et classes CSS stables.',
                ],
                'focus' => [
                    'Créer une base Twig commune au blog.',
                    'Construire une carte article réutilisable.',
                    'Améliorer la lisibilité sur mobile.',
                    'Préparer les zones pour SEO et partage social.',
                ],
                'steps' => [
                    [
                        'title' => 'Créer un layout dédié au blog',
                        'paragraphs' => [
                            'Sépare le layout du blog du reste du site quand les besoins UX sont différents.',
                            'Tu gardes ainsi une base claire pour les évolutions futures.',
                        ],
                        'codeLanguage' => 'twig',
                        'code' => <<<'CODE'
{# templates/blog/layout.html.twig #}
{% extends 'base.html.twig' %}

{% block body %}
    <section class="resume-blog">
        <div class="container resume-container">
            {% block blog_content %}{% endblock %}
        </div>
    </section>
{% endblock %}
CODE,
                    ],
                    [
                        'title' => 'Créer un composant de carte article',
                        'paragraphs' => [
                            'Un composant unique évite les incohérences entre la homepage, la page blog et les listes filtrées.',
                            'C’est aussi plus facile à maintenir quand le design évolue.',
                        ],
                        'codeLanguage' => 'twig',
                        'code' => <<<'CODE'
{# templates/blog/_post_card.html.twig #}
<article class="resume-blog-card">
    <a href="{{ path('app_blog_show', {slug: post.slug}) }}">
        <h2>{{ post.title }}</h2>
    </a>
    <p>{{ post.excerpt }}</p>
    <small>{{ post.readingTime }} min · {{ post.publishedAt|date('d/m/Y') }}</small>
</article>
CODE,
                    ],
                    [
                        'title' => 'Adapter l’espacement pour la lecture',
                        'paragraphs' => [
                            'Le confort de lecture dépend énormément de la largeur de colonne, du line-height et des marges verticales.',
                            'Un simple réglage CSS peut changer totalement la perception qualité.',
                        ],
                        'codeLanguage' => 'css',
                        'code' => <<<'CODE'
.resume-blog-article {
    max-width: 820px;
    margin-inline: auto;
    line-height: 1.75;
}

.resume-blog-article h2 {
    margin-top: 2rem;
}
CODE,
                    ],
                ],
                'checklist' => [
                    'Layout blog séparé et lisible.',
                    'Composant carte réutilisable.',
                    'Page article confortable en desktop et mobile.',
                    'Structure Twig claire pour la suite.',
                ],
                'exercise' => 'Ajoute un bloc auteur en bas d’article avec nom, rôle et lien vers la page contact.',
                'close' => 'Demain, on ajoute les formulaires de création/édition avec validation et messages utilisateur propres.',
                'tags' => [
                    ['name' => 'Twig', 'slug' => 'twig'],
                    ['name' => 'UX', 'slug' => 'ux'],
                    ['name' => 'Frontend', 'slug' => 'frontend'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                ],
            ],
            [
                'dayLabel' => 'Jour 06',
                'coverTitle' => 'Form + Validation',
                'title' => 'Jour 6 - Créer des formulaires Symfony propres pour publier les articles',
                'slug' => 'serie-blog-symfony-twig-jour-06-formulaire-validation',
                'excerpt' => 'On construit un formulaire Symfony clair avec validation, messages d’erreur propres et UX simple pour publier des articles.',
                'seoTitle' => 'Jour 6 : formulaire Symfony et validation pour un blog',
                'metaDescription' => 'Tutoriel jour 6 : créer un FormType Symfony, valider les champs, afficher les erreurs et gérer la soumission proprement.',
                'ogTitle' => 'Série Symfony + Twig - Jour 6',
                'ogDescription' => 'Construire des formulaires Symfony solides et agréables à utiliser.',
                'publishedAt' => '2026-04-30 09:00:00',
                'readingTime' => 12,
                'objective' => 'Mettre en place un formulaire maintenable pour créer/éditer des articles, avec des validations utiles et une UX claire.',
                'introduction' => [
                    'Un formulaire mal pensé ruine l’expérience admin. On veut un formulaire simple à remplir, difficile à casser, facile à maintenir.',
                    'Aujourd’hui on travaille le couple <code>FormType</code> + validation Symfony.',
                ],
                'focus' => [
                    'Créer un FormType propre et lisible.',
                    'Brancher les validations côté entity.',
                    'Afficher les erreurs proprement en Twig.',
                    'Gérer les messages succès/erreur en <code>flash messages</code>.',
                ],
                'steps' => [
                    [
                        'title' => 'Créer un FormType dédié',
                        'paragraphs' => [
                            'Le FormType évite d’écrire le HTML à la main et sécurise le mapping des champs.',
                            'On garde un nommage clair et des placeholders utiles.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
final class BlogPostType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title')
            ->add('slug')
            ->add('excerpt', TextareaType::class)
            ->add('content', TextareaType::class)
            ->add('status', ChoiceType::class, [
                'choices' => ['Brouillon' => 'draft', 'Publié' => 'published'],
            ]);
    }
}
CODE,
                    ],
                    [
                        'title' => 'Gérer la soumission dans le controller',
                        'paragraphs' => [
                            'Le contrôleur doit rester simple: créer le formulaire, traiter la requête, persister si valide.',
                            'Ajoute un message clair pour confirmer la publication.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
$form = $this->createForm(BlogPostType::class, $post);
$form->handleRequest($request);

if ($form->isSubmitted() && $form->isValid()) {
    $entityManager->persist($post);
    $entityManager->flush();
    $this->addFlash('success', 'Article enregistré.');

    return $this->redirectToRoute('admin_blog_post_index');
}
CODE,
                    ],
                    [
                        'title' => 'Rendre le formulaire en Twig',
                        'paragraphs' => [
                            'Utilise les helpers Twig de formulaire pour un rendu cohérent et accessible.',
                            'N’oublie pas d’afficher explicitement les erreurs globales.',
                        ],
                        'codeLanguage' => 'twig',
                        'code' => <<<'CODE'
{{ form_start(form) }}
    {{ form_errors(form) }}
    {{ form_row(form.title) }}
    {{ form_row(form.slug) }}
    {{ form_row(form.excerpt) }}
    {{ form_row(form.content) }}
    <button class="resume-btn resume-btn-primary">Enregistrer</button>
{{ form_end(form) }}
CODE,
                    ],
                ],
                'checklist' => [
                    'FormType opérationnel.',
                    'Validation active.',
                    'Erreurs visibles côté UI.',
                    'Message succès après soumission valide.',
                ],
                'exercise' => 'Rends le champ téléphone optionnel dans un formulaire de contact et valide le format uniquement si rempli.',
                'close' => 'Demain, on passe à EasyAdmin pour publier les articles plus vite avec un back-office propre.',
                'tags' => [
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                    ['name' => 'Form', 'slug' => 'form'],
                    ['name' => 'Validation', 'slug' => 'validation'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                ],
            ],
            [
                'dayLabel' => 'Jour 07',
                'coverTitle' => 'EasyAdmin Blog',
                'title' => 'Jour 7 - Mettre en place un back-office EasyAdmin propre pour le blog',
                'slug' => 'serie-blog-symfony-twig-jour-07-easyadmin-blog',
                'excerpt' => 'On configure EasyAdmin pour gérer les articles rapidement : champs utiles, filtres, aperçu et workflow éditorial simple.',
                'seoTitle' => 'Jour 7 : configurer EasyAdmin pour un blog Symfony',
                'metaDescription' => 'Tutoriel jour 7 : dashboard EasyAdmin, CRUD des articles, filtres, statut et ergonomie admin pour un blog professionnel.',
                'ogTitle' => 'Série Symfony + Twig - Jour 7',
                'ogDescription' => 'Créer un back-office EasyAdmin clair pour publier plus vite.',
                'publishedAt' => '2026-05-01 09:00:00',
                'readingTime' => 13,
                'objective' => 'Construire un back-office éditorial efficace, lisible et sécurisé pour publier des articles sans friction.',
                'introduction' => [
                    'EasyAdmin permet d’aller vite, mais seulement si on le configure avec un vrai flux éditorial.',
                    'Aujourd’hui on met l’accent sur la clarté des champs, les filtres et la productivité quotidienne.',
                ],
                'focus' => [
                    'Créer un Dashboard clair.',
                    'Configurer un CRUD article orienté édition.',
                    'Ajouter des filtres utiles (statut, date, catégorie).',
                    'Limiter les erreurs humaines avec des choix simples.',
                ],
                'steps' => [
                    [
                        'title' => 'Créer le dashboard admin',
                        'paragraphs' => [
                            'Le dashboard doit être minimal et orienté action: gérer les articles, catégories et tags.',
                            'Évite le bruit dans la navigation.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
#[Route('/admin', name: 'admin')]
final class DashboardController extends AbstractDashboardController
{
    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToCrud('Articles', 'fa fa-newspaper', BlogPost::class);
        yield MenuItem::linkToCrud('Catégories', 'fa fa-folder', BlogCategory::class);
        yield MenuItem::linkToCrud('Tags', 'fa fa-tags', BlogTag::class);
    }
}
CODE,
                    ],
                    [
                        'title' => 'Configurer le CRUD des articles',
                        'paragraphs' => [
                            'Expose uniquement les champs utiles et garde un ordre logique pour la saisie.',
                            'Le but est d’éditer vite, sans ambiguïté.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
yield TextField::new('title');
yield TextField::new('slug');
yield TextareaField::new('excerpt');
yield TextareaField::new('content')->hideOnIndex();
yield ChoiceField::new('status')->setChoices([
    'Brouillon' => BlogPost::STATUS_DRAFT,
    'Publié' => BlogPost::STATUS_PUBLISHED,
]);
yield DateTimeField::new('publishedAt');
yield IntegerField::new('readingTime');
CODE,
                    ],
                    [
                        'title' => 'Ajouter des filtres concrets',
                        'paragraphs' => [
                            'Les filtres donnent une vraie valeur quand le volume de contenu augmente.',
                            'Ajoute les filtres indispensables dès le départ.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
public function configureFilters(Filters $filters): Filters
{
    return $filters
        ->add('status')
        ->add('publishedAt')
        ->add('primaryCategory')
        ->add('featured');
}
CODE,
                    ],
                ],
                'checklist' => [
                    'Accès admin fonctionnel.',
                    'CRUD article lisible.',
                    'Filtres utiles activés.',
                    'Workflow brouillon/publié clair.',
                ],
                'exercise' => 'Ajoute une action “Prévisualiser” pour ouvrir un article en mode preview avant publication.',
                'close' => 'Demain, on gère les images d’articles avec upload propre, fallback et sécurité basique.',
                'tags' => [
                    ['name' => 'EasyAdmin', 'slug' => 'easyadmin'],
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                    ['name' => 'Backoffice', 'slug' => 'backoffice'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                ],
            ],
            [
                'dayLabel' => 'Jour 08',
                'coverTitle' => 'Upload Images',
                'title' => 'Jour 8 - Gérer les images du blog sans casser la prod',
                'slug' => 'serie-blog-symfony-twig-jour-08-upload-images',
                'excerpt' => 'On met en place un upload d’images fiable pour les articles: validation, stockage et fallback quand le fichier manque.',
                'seoTitle' => 'Jour 8 : upload d’images fiable pour un blog Symfony',
                'metaDescription' => 'Tutoriel jour 8 : upload sécurisé d’images, validation MIME, stockage public/uploads et fallback visuel.',
                'ogTitle' => 'Série Symfony + Twig - Jour 8',
                'ogDescription' => 'Uploader et afficher des images d’articles proprement en Symfony.',
                'publishedAt' => '2026-05-02 09:00:00',
                'readingTime' => 12,
                'objective' => 'Permettre à l’éditeur de gérer les images d’articles sans erreur de chemin, sans type de fichier dangereux et sans casser le front.',
                'introduction' => [
                    'Les images cassées détruisent la crédibilité d’un blog. Le sujet n’est pas “juste upload un fichier”, c’est garantir un flux fiable.',
                    'On va sécuriser l’upload et afficher un fallback quand l’image n’existe pas.',
                ],
                'focus' => [
                    'Valider les types de fichiers et le poids.',
                    'Stocker proprement dans <code>public/uploads/blog</code>.',
                    'Générer des noms stables et uniques.',
                    'Afficher une image de secours en front.',
                ],
                'steps' => [
                    [
                        'title' => 'Ajouter le champ image dans le FormType',
                        'paragraphs' => [
                            'Le champ upload ne doit pas mapper directement un chemin brut sans contrôle.',
                            'On valide MIME et taille avant de déplacer le fichier.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
$builder->add('featuredImageFile', FileType::class, [
    'mapped' => false,
    'required' => false,
    'constraints' => [
        new File(
            maxSize: '4M',
            mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
        ),
    ],
]);
CODE,
                    ],
                    [
                        'title' => 'Déplacer le fichier avec un nom propre',
                        'paragraphs' => [
                            'On crée un nom unique pour éviter l’écrasement de fichiers et les collisions.',
                            'Conserve une extension contrôlée.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
if ($file instanceof UploadedFile) {
    $filename = sprintf(
        '%s-%s.%s',
        $slugger->slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))->lower(),
        time(),
        $file->guessExtension() ?: 'jpg'
    );

    $file->move($this->getParameter('blog_upload_dir'), $filename);
    $post->setFeaturedImagePath($filename);
}
CODE,
                    ],
                    [
                        'title' => 'Prévoir un fallback en Twig',
                        'paragraphs' => [
                            'Même avec un bon upload, un fichier peut disparaître après un mauvais déploiement ou une erreur serveur.',
                            'Le fallback protège l’expérience utilisateur.',
                        ],
                        'codeLanguage' => 'twig',
                        'code' => <<<'CODE'
{% set imageUrl = post.featuredImagePath
    ? asset('uploads/blog/' ~ post.featuredImagePath)
    : asset('uploads/blog/default-cover.png') %}

<img src="{{ imageUrl }}" alt="{{ post.title }}" loading="lazy">
CODE,
                    ],
                ],
                'checklist' => [
                    'Upload image contrôlé.',
                    'Nommage de fichier stable.',
                    'Fallback visuel en place.',
                    'Aucune erreur front si image manquante.',
                ],
                'exercise' => 'Ajoute une commande pour lister les images référencées en BDD mais absentes du disque.',
                'close' => 'Demain, on ajoute recherche, filtres et pagination pour rendre le blog utilisable avec plus de contenu.',
                'tags' => [
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                    ['name' => 'Upload', 'slug' => 'upload'],
                    ['name' => 'Twig', 'slug' => 'twig'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                ],
            ],
            [
                'dayLabel' => 'Jour 09',
                'coverTitle' => 'Recherche + Pagination',
                'title' => 'Jour 9 - Ajouter recherche, filtres et pagination sans complexité',
                'slug' => 'serie-blog-symfony-twig-jour-09-recherche-pagination',
                'excerpt' => 'On rend le blog pratique avec recherche textuelle, filtres catégorie/tag et pagination propre côté Symfony.',
                'seoTitle' => 'Jour 9 : recherche et pagination dans un blog Symfony',
                'metaDescription' => 'Tutoriel jour 9 : implémenter recherche, filtres et pagination avec Doctrine, Twig et un code maintenable.',
                'ogTitle' => 'Série Symfony + Twig - Jour 9',
                'ogDescription' => 'Ajouter recherche et pagination propres dans un blog Symfony.',
                'publishedAt' => '2026-05-03 09:00:00',
                'readingTime' => 13,
                'objective' => 'Permettre aux lecteurs de trouver rapidement un article via recherche et filtres, avec une pagination claire et SEO-friendly.',
                'introduction' => [
                    'Dès que tu dépasses dix articles, un listing simple ne suffit plus. Il faut un vrai parcours de navigation.',
                    'On met en place une recherche simple mais utile, et une pagination propre.',
                ],
                'focus' => [
                    'Ajouter un champ de recherche GET.',
                    'Filtrer par catégorie ou tag.',
                    'Paginer proprement côté repository.',
                    'Conserver des URLs propres et partageables.',
                ],
                'steps' => [
                    [
                        'title' => 'Créer la requête paginée côté repository',
                        'paragraphs' => [
                            'Évite de charger toute la table en mémoire. La pagination doit être gérée dans la requête SQL.',
                            'Garde une méthode dédiée au listing filtré.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
public function findPublishedPaginated(?string $search, int $limit, int $offset): array
{
    $qb = $this->createQueryBuilder('post')
        ->andWhere('post.status = :status')
        ->setParameter('status', BlogPost::STATUS_PUBLISHED)
        ->orderBy('post.publishedAt', 'DESC');

    if ($search) {
        $qb->andWhere('post.title LIKE :q OR post.excerpt LIKE :q')
           ->setParameter('q', '%' . $search . '%');
    }

    return $qb->setMaxResults($limit)->setFirstResult($offset)->getQuery()->getResult();
}
CODE,
                    ],
                    [
                        'title' => 'Lire les filtres dans le controller',
                        'paragraphs' => [
                            'On lit la query string en <code>GET</code> pour garder des URLs indexables et partageables.',
                            'La logique reste simple: parser, compter, récupérer.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
$q = trim((string) $request->query->get('q', ''));
$page = max(1, $request->query->getInt('page', 1));
$perPage = 9;
$offset = ($page - 1) * $perPage;

$posts = $blogPostRepository->findPublishedPaginated($q !== '' ? $q : null, $perPage, $offset);
CODE,
                    ],
                    [
                        'title' => 'Afficher la pagination en Twig',
                        'paragraphs' => [
                            'Génère les liens de pagination avec les filtres actifs pour ne pas perdre le contexte utilisateur.',
                            'Évite les liens cassés ou les pages vides.',
                        ],
                        'codeLanguage' => 'twig',
                        'code' => <<<'CODE'
{% for i in 1..pagination.totalPages %}
    <a href="{{ path('app_blog_index', queryFilters|merge({page: i})) }}"
       class="{{ i == pagination.currentPage ? 'is-active' : '' }}">
        {{ i }}
    </a>
{% endfor %}
CODE,
                    ],
                ],
                'checklist' => [
                    'Recherche GET fonctionnelle.',
                    'Pagination côté SQL en place.',
                    'Liens de pages corrects.',
                    'Filtres conservés lors de la navigation.',
                ],
                'exercise' => 'Ajoute un filtre “temps de lecture max” pour les lecteurs qui veulent des formats courts.',
                'close' => 'Demain, on traite le SEO on-page: metas dynamiques, canonical et JSON-LD minimal.',
                'tags' => [
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                    ['name' => 'Pagination', 'slug' => 'pagination'],
                    ['name' => 'SEO', 'slug' => 'seo'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                ],
            ],
            [
                'dayLabel' => 'Jour 10',
                'coverTitle' => 'SEO Blog',
                'title' => 'Jour 10 - Mettre en place un SEO propre pour le blog Symfony',
                'slug' => 'serie-blog-symfony-twig-jour-10-seo-blog',
                'excerpt' => 'On implémente un SEO technique propre: title, meta description, canonical, Open Graph et données structurées JSON-LD.',
                'seoTitle' => 'Jour 10 : SEO technique propre pour un blog Symfony',
                'metaDescription' => 'Tutoriel jour 10 : balises meta dynamiques, Open Graph, canonical et JSON-LD Article pour un blog Symfony/Twig.',
                'ogTitle' => 'Série Symfony + Twig - Jour 10',
                'ogDescription' => 'Construire un socle SEO solide pour des articles Symfony.',
                'publishedAt' => '2026-05-04 09:00:00',
                'readingTime' => 14,
                'objective' => 'Mettre en place un SEO technique robuste article par article, sans sur-optimisation marketing.',
                'introduction' => [
                    'Le SEO d’un blog technique repose d’abord sur la structure: balises propres, contenus utiles et URLs stables.',
                    'On va implémenter un socle SEO qui tient en production sans complexité inutile.',
                ],
                'focus' => [
                    'Meta <code>title</code> et <code>description</code> dynamiques.',
                    'Balise <code>canonical</code> propre.',
                    'Open Graph et Twitter Cards.',
                    'JSON-LD <code>Article</code> côté Twig.',
                ],
                'steps' => [
                    [
                        'title' => 'Préparer les données SEO dans le controller',
                        'paragraphs' => [
                            'Construis un petit tableau SEO plutôt que de disperser la logique dans plusieurs templates.',
                            'Cela rend la maintenance plus simple.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
$seo = [
    'title' => $post->getSeoTitle() ?: $post->getTitle(),
    'description' => $post->getMetaDescription() ?: $post->getExcerpt(),
    'canonical' => $request->getUri(),
    'ogTitle' => $post->getOgTitle() ?: $post->getTitle(),
    'ogDescription' => $post->getOgDescription() ?: $post->getExcerpt(),
];
CODE,
                    ],
                    [
                        'title' => 'Rendre les balises meta dans Twig',
                        'paragraphs' => [
                            'Centralise les balises dans le layout pour éviter les oublis.',
                            'Évite les titres dupliqués ou vides.',
                        ],
                        'codeLanguage' => 'twig',
                        'code' => <<<'CODE'
<title>{{ seo.title }}</title>
<meta name="description" content="{{ seo.description }}">
<link rel="canonical" href="{{ seo.canonical }}">
<meta property="og:title" content="{{ seo.ogTitle }}">
<meta property="og:description" content="{{ seo.ogDescription }}">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
CODE,
                    ],
                    [
                        'title' => 'Ajouter un JSON-LD Article minimal',
                        'paragraphs' => [
                            'Le JSON-LD aide les moteurs à comprendre le contexte de l’article.',
                            'Garde un schéma simple, propre et valide.',
                        ],
                        'codeLanguage' => 'twig',
                        'code' => <<<'CODE'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ post.title|e('js') }}",
  "datePublished": "{{ post.publishedAt ? post.publishedAt|date('c') : '' }}",
  "author": {"@type": "Person", "name": "{{ post.authorName|e('js') }}"}
}
</script>
CODE,
                    ],
                ],
                'checklist' => [
                    'Title et description dynamiques.',
                    'Canonical présent.',
                    'Open Graph présent.',
                    'JSON-LD article valide.',
                ],
                'exercise' => 'Ajoute une meta robots conditionnelle noindex pour les brouillons preview.',
                'close' => 'Demain, on accélère le blog avec cache, images optimisées et bonnes pratiques Core Web Vitals.',
                'tags' => [
                    ['name' => 'SEO', 'slug' => 'seo'],
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                    ['name' => 'JSON-LD', 'slug' => 'json-ld'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                ],
            ],
            [
                'dayLabel' => 'Jour 11',
                'coverTitle' => 'Performance Web',
                'title' => 'Jour 11 - Optimiser les performances du blog sans casser le thème',
                'slug' => 'serie-blog-symfony-twig-jour-11-performance-blog',
                'excerpt' => 'On améliore les performances du blog: cache HTTP, lazy loading, optimisation images et suppression du JS inutile.',
                'seoTitle' => 'Jour 11 : optimiser les performances d’un blog Symfony',
                'metaDescription' => 'Tutoriel jour 11 : cache, lazy loading, optimisation des assets et bonnes pratiques Core Web Vitals pour un blog Symfony/Twig.',
                'ogTitle' => 'Série Symfony + Twig - Jour 11',
                'ogDescription' => 'Rendre un blog Symfony plus rapide et stable côté UX.',
                'publishedAt' => '2026-05-05 09:00:00',
                'readingTime' => 12,
                'objective' => 'Améliorer le temps de chargement réel du blog, sans refonte front, avec des optimisations pragmatiques.',
                'introduction' => [
                    'Un blog lent perd des lecteurs, même avec un excellent contenu. L’objectif n’est pas le score parfait, mais une navigation fluide.',
                    'On applique des optimisations simples et solides qui tiennent dans le temps.',
                ],
                'focus' => [
                    'Configurer le cache HTTP pour les pages publiques.',
                    'Optimiser le chargement des images.',
                    'Limiter le JavaScript non essentiel.',
                    'Mesurer avant/après avec une base claire.',
                ],
                'steps' => [
                    [
                        'title' => 'Activer des headers de cache adaptés',
                        'paragraphs' => [
                            'Les pages blog publiques changent peu à la minute. Un cache HTTP raisonnable améliore immédiatement la vitesse perçue.',
                            'Pense à invalider proprement lors des publications.',
                        ],
                        'codeLanguage' => 'php',
                        'code' => <<<'CODE'
$response = $this->render('blog/index.html.twig', [...]);
$response->setPublic();
$response->setMaxAge(300);
$response->setSharedMaxAge(600);

return $response;
CODE,
                    ],
                    [
                        'title' => 'Optimiser les images côté template',
                        'paragraphs' => [
                            'Ajoute <code>loading="lazy"</code>, <code>decoding="async"</code> et des dimensions explicites quand possible.',
                            'Ce trio réduit le layout shift et accélère le rendu initial.',
                        ],
                        'codeLanguage' => 'twig',
                        'code' => <<<'CODE'
<img
    src="{{ imageUrl }}"
    alt="{{ imageAlt }}"
    loading="lazy"
    decoding="async"
    width="960"
    height="540"
>
CODE,
                    ],
                    [
                        'title' => 'Nettoyer le JS non critique',
                        'paragraphs' => [
                            'Supprime les scripts non utilisés sur les pages blog. Chaque script inutile coûte du CPU et du réseau.',
                            'Commence par auditer les dépendances chargées globalement.',
                        ],
                        'codeLanguage' => 'bash',
                        'code' => <<<'CODE'
php bin/console debug:container --env=prod | grep -i stimulus
npm run build
CODE,
                    ],
                ],
                'checklist' => [
                    'Cache HTTP activé sur les pages publiques.',
                    'Images non critiques en lazy loading.',
                    'Largeur/hauteur définies sur les médias.',
                    'JS inutile retiré ou différé.',
                ],
                'exercise' => 'Mesure la différence avant/après avec PageSpeed et note 3 améliorations concrètes observées.',
                'close' => 'Demain, on termine la série par un plan de déploiement production propre, logs et supervision.',
                'tags' => [
                    ['name' => 'Performance', 'slug' => 'performance'],
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                    ['name' => 'Core Web Vitals', 'slug' => 'core-web-vitals'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                ],
            ],
            [
                'dayLabel' => 'Jour 12',
                'coverTitle' => 'Déploiement Production',
                'title' => 'Jour 12 - Déployer ton blog Symfony en production proprement',
                'slug' => 'serie-blog-symfony-twig-jour-12-deploiement-production',
                'excerpt' => 'Dernier épisode: pipeline de déploiement, migrations, cache, supervision et checklist finale pour exploiter ton blog en production.',
                'seoTitle' => 'Jour 12 : déployer un blog Symfony en production',
                'metaDescription' => 'Tutoriel jour 12 : déploiement production Symfony, migrations, cache, rollback, logs et monitoring simple pour un blog fiable.',
                'ogTitle' => 'Série Symfony + Twig - Jour 12',
                'ogDescription' => 'Checklist finale pour déployer et superviser un blog Symfony en production.',
                'publishedAt' => '2026-05-06 09:00:00',
                'readingTime' => 15,
                'objective' => 'Livrer un déploiement production fiable avec des commandes claires, des logs exploitables et un plan de secours.',
                'introduction' => [
                    'Tu peux avoir un super blog local, mais la vraie valeur arrive quand la prod est stable et maintenable.',
                    'On termine la série avec un process de déploiement simple, clair et répétable.',
                ],
                'focus' => [
                    'Préparer les variables d’environnement prod.',
                    'Déployer avec migrations + warmup cache.',
                    'Vérifier la santé applicative après release.',
                    'Superviser les erreurs et garder un rollback possible.',
                ],
                'steps' => [
                    [
                        'title' => 'Préparer une checklist de release',
                        'paragraphs' => [
                            'Ne déploie jamais “à l’aveugle”. La checklist évite les oublis critiques (env, migration, droits, cache).',
                            'Documente aussi le point de retour arrière.',
                        ],
                        'codeLanguage' => 'bash',
                        'code' => <<<'CODE'
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console cache:clear --env=prod
php bin/console cache:warmup --env=prod
php bin/console app:homepage:bootstrap --env=prod
CODE,
                    ],
                    [
                        'title' => 'Vérifier les endpoints clés après déploiement',
                        'paragraphs' => [
                            'Teste les pages critiques immédiatement après release: homepage, blog, login admin, healthcheck.',
                            'Une vérification simple peut t’éviter une panne longue.',
                        ],
                        'codeLanguage' => 'bash',
                        'code' => <<<'CODE'
curl -I https://lemoncef.fr/
curl -I https://lemoncef.fr/blog
curl -I https://lemoncef.fr/admin/login
curl -I https://lemoncef.fr/healthz
CODE,
                    ],
                    [
                        'title' => 'Mettre en place une supervision basique mais solide',
                        'paragraphs' => [
                            'Installe des outils simples: monitoring système et checks HTTP. C’est largement suffisant pour une petite prod sérieuse.',
                            'Ajoute aussi une lecture des logs applicatifs par niveau de sévérité.',
                        ],
                        'codeLanguage' => 'bash',
                        'code' => <<<'CODE'
# Exemples de commandes utiles sur VPS
df -h
free -m
journalctl -u apache2 -n 100 --no-pager
tail -n 200 var/log/prod.log
CODE,
                    ],
                ],
                'checklist' => [
                    'Déploiement exécuté avec migrations et cache.',
                    'Checks HTTP critiques validés.',
                    'Monitoring système actif.',
                    'Logs applicatifs consultables rapidement.',
                ],
                'exercise' => 'Écris ton propre runbook “incident prod” en 10 lignes: qui fait quoi, quelles commandes, quel plan rollback.',
                'close' => 'Bravo. Tu as maintenant une série complète pour construire, publier et exploiter un blog Symfony + Twig en conditions réelles.',
                'tags' => [
                    ['name' => 'Déploiement', 'slug' => 'deploiement'],
                    ['name' => 'Symfony', 'slug' => 'symfony'],
                    ['name' => 'Production', 'slug' => 'production'],
                    ['name' => 'Tutoriel', 'slug' => 'tutoriel'],
                ],
            ],
        ];
    }

    /**
     * @param array{
     *     objective: string,
     *     introduction: list<string>,
     *     focus: list<string>,
     *     steps: list<array{title: string, paragraphs: list<string>, codeLanguage: string, code: string}>,
     *     checklist: list<string>,
     *     exercise: string,
     *     close: string
     * } $definition
     */
    private function renderLearningArticleContent(array $definition): string
    {
        $parts = [];

        foreach ($definition['introduction'] as $paragraph) {
            $parts[] = sprintf('<p>%s</p>', $paragraph);
        }

        $parts[] = '<h2>Objectif d’apprentissage</h2>';
        $parts[] = sprintf('<p>%s</p>', $definition['objective']);

        $parts[] = '<h2>Ce que tu vas pratiquer aujourd’hui</h2>';
        $parts[] = '<ul>';
        foreach ($definition['focus'] as $item) {
            $parts[] = sprintf('    <li>%s</li>', $item);
        }
        $parts[] = '</ul>';

        foreach ($definition['steps'] as $index => $step) {
            $parts[] = sprintf('<h2>%d. %s</h2>', $index + 1, $step['title']);

            foreach ($step['paragraphs'] as $paragraph) {
                $parts[] = sprintf('<p>%s</p>', $paragraph);
            }

            $parts[] = sprintf(
                '<pre><code class="language-%s">%s</code></pre>',
                $step['codeLanguage'],
                htmlspecialchars(trim($step['code']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            );
        }

        $parts[] = '<h2>Checklist de fin de session</h2>';
        $parts[] = '<ul>';
        foreach ($definition['checklist'] as $item) {
            $parts[] = sprintf('    <li>%s</li>', $item);
        }
        $parts[] = '</ul>';

        $parts[] = '<h2>Erreurs fréquentes à éviter</h2>';
        $parts[] = '<ul>';
        $parts[] = '    <li>Sauter la vérification finale parce que “ça marche chez moi”.</li>';
        $parts[] = '    <li>Mélanger trop de logique dans le <code>controller</code> au lieu de garder un flux clair.</li>';
        $parts[] = '    <li>Oublier la cohérence entre la donnée, le <code>template</code> Twig et le comportement en production.</li>';
        $parts[] = '</ul>';

        $parts[] = '<h2>Pourquoi cette étape compte en conditions réelles</h2>';
        $parts[] = sprintf(
            '<p>Dans un vrai projet client, chaque étape technique doit rester compréhensible par l’équipe, duplicable sur un autre environnement et fiable dans le temps. Ici, l’objectif est de transformer la théorie en un flux de travail concret, avec des décisions simples que tu peux défendre en revue de code.</p>',
        );
        $parts[] = sprintf(
            '<p>Si tu appliques sérieusement les points du jour (%s), tu réduis la dette technique dès le départ et tu facilites la suite: SEO, publication, maintenance et déploiement. C’est exactement la différence entre un blog “démo” et un blog exploitable en production.</p>',
            strtolower($definition['focus'][0] ?? 'la pratique quotidienne'),
        );

        $parts[] = '<h2>Mini plan de révision</h2>';
        $parts[] = '<ul>';
        foreach (array_slice($definition['focus'], 0, 3) as $focusPoint) {
            $parts[] = sprintf('    <li>Reprends ce point et explique-le à voix haute comme si tu faisais un <code>code review</code> : %s</li>', $focusPoint);
        }
        $parts[] = '</ul>';

        $parts[] = '<h2>Exercice rapide</h2>';
        $parts[] = sprintf('<p>%s</p>', $definition['exercise']);

        $parts[] = '<h2>Et demain ?</h2>';
        $parts[] = sprintf('<p>%s</p>', $definition['close']);

        return implode("\n\n", $parts);
    }

    private function buildLearningSeriesCoverUrl(string $dayLabel, string $coverTitle): string
    {
        $text = sprintf('%s | Série blog Symfony + Twig | %s', $dayLabel, $coverTitle);

        return sprintf(
            'https://placehold.co/1600x900/0f172a/e0f2fe/png?font=montserrat&text=%s',
            rawurlencode($text),
        );
    }

    private function notionAutomationArticleContent(): string
    {
        return <<<'HTML'
<h2>Objectif: centraliser tous les articles du blog dans un seul système</h2>

<p>Le mot-clé principal de cette méthode est <strong>organisation des articles de blog dans Notion</strong>. L’idée est simple: avoir une base propre, un <em>workflow</em> clair et des actions automatisées pour ne plus perdre du temps.</p>

<p>Dans mon flux de travail quotidien, je vois toujours le même problème: les idées sont dispersées entre notes, messages et brouillons. Résultat, la production ralentit et le SEO devient incohérent.</p>

<h2>Comment structurer une base Notion orientée SEO</h2>

<h3>1) Créer une base “Articles” avec les bons champs</h3>
<p>Ajoute des propriétés simples: <code>Titre</code>, <code>Slug</code>, <code>Mot-clé principal</code>, <code>Mots-clés secondaires</code>, <code>Statut</code>, <code>Date de publication</code>, <code>Lien publié</code>, <code>Meta description</code>. Cette base devient ton “single source of truth”.</p>

<h3>2) Définir un pipeline éditorial minimal</h3>
<p>Utilise des statuts clairs: <code>Idée</code> → <code>Plan</code> → <code>Rédaction</code> → <code>Relecture</code> → <code>Publié</code>. En productivité, la clarté du pipeline vaut plus qu’un système compliqué.</p>

<h3>3) Ajouter les mots-clés LSI dès la phase plan</h3>
<p>Pour cet article, les mots-clés secondaires sont: <strong>productivité éditoriale</strong>, <strong>calendrier éditorial</strong>, <strong>automatisation Notion</strong>, <strong>workflow de contenu</strong>, <strong>IA pour blog</strong>. Intègre-les naturellement dans les H2/H3 et les paragraphes.</p>

<p><strong>CTA discret:</strong> Si tu veux, je peux te partager une checklist prête à copier pour ta base Notion. <a href="/?contact=1#contact">Demander la checklist</a>.</p>

<h2>Automatisation: ce qu’il faut automatiser en premier</h2>

<h3>Notifications et relances</h3>
<p>Automatise les relances quand un article reste bloqué en “Rédaction” plus de 3 jours. Ce petit automatisme augmente vite la régularité de publication.</p>

<h3>Génération des briefs avec l’IA</h3>
<p>D’après mes tests sur Notion + IA, le gain vient surtout des briefs: angle, plan Hn, FAQ et variantes de meta description. L’IA accélère la préparation, mais la validation humaine reste obligatoire pour l’E-E-A-T.</p>

<h3>Suivi SEO post-publication</h3>
<p>Ajoute une propriété “Performance” (impressions, clics, CTR) et mets à jour chaque semaine. C’est la base pour prioriser les mises à jour d’articles.</p>

<h2>Maillage interne recommandé</h2>

<ul>
    <li><a href="/blog?tag=productivite">méthode de productivité hebdomadaire</a></li>
    <li><a href="/blog?tag=automatisation">automatiser la collecte d’idées de contenu</a></li>
    <li><a href="/blog?tag=ia">utiliser l’IA pour résumer et planifier les articles</a></li>
</ul>

<h2>Conclusion</h2>

<p>Une bonne organisation éditoriale n’a pas besoin de 20 outils. Avec Notion, un pipeline net et quelques automatisations utiles, tu peux publier plus vite et mieux.</p>

<p><strong>CTA final:</strong> Tu veux un système prêt à l’emploi pour ton blog ? <a href="/?contact=1#contact">Parler de ton besoin</a> et je te propose un setup simple, actionnable et orienté résultats.</p>
HTML;
    }

    private function symfonyTwigSeriesFinalArticleContent(): string
    {
        return <<<'HTML'
<p>Tu as suivi la série jour par jour. Ici, on clôture proprement avec une version complète et actionnable de l’application, de <code>composer create-project</code> jusqu’au déploiement en production.</p>

<p>L’objectif est simple: te donner un chemin clair pour reproduire exactement le blog, sans zone floue, avec un vrai code source prêt à utiliser.</p>

<h2>Récupérer le code source</h2>

<p>Tu peux choisir la méthode la plus simple pour toi:</p>

<ul>
    <li><a href="https://github.com/amoncif/lemoncef-symfony-portfolio" target="_blank" rel="noopener noreferrer">Voir le dépôt GitHub public</a></li>
    <li><a href="https://github.com/amoncif/lemoncef-symfony-portfolio/archive/refs/heads/main.zip" target="_blank" rel="noopener noreferrer">Télécharger le ZIP du projet</a></li>
</ul>

<p>Si tu veux cloner directement:</p>

<pre><code class="language-bash">git clone https://github.com/amoncif/lemoncef-symfony-portfolio.git
cd lemoncef-symfony-portfolio</code></pre>

<h2>Étape 1 - Installer les dépendances Composer</h2>

<p>On installe toutes les dépendances backend en local.</p>

<pre><code class="language-bash">composer install
cp .env .env.local
php bin/console --version</code></pre>

<h2>Étape 2 - Configurer l’environnement local</h2>

<p>Adapte la base de données et les variables de ton environnement.</p>

<pre><code class="language-dotenv">APP_ENV=dev
APP_SECRET=change-me
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data_dev.db"</code></pre>

<h2>Étape 3 - Préparer la base de données</h2>

<p>On exécute les migrations puis on initialise les contenus de base.</p>

<pre><code class="language-bash">php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:homepage:bootstrap</code></pre>

<p>La commande de bootstrap crée/synchronise:</p>
<ul>
    <li>la homepage,</li>
    <li>les articles du blog (dont la série),</li>
    <li>les catégories et tags,</li>
    <li>le compte admin.</li>
</ul>

<h2>Étape 4 - Lancer l’application en local</h2>

<pre><code class="language-bash">symfony serve -d
# ou
php -S 127.0.0.1:8000 -t public</code></pre>

<p>Pages clés à vérifier:</p>
<ul>
    <li><code>/</code></li>
    <li><code>/blog</code></li>
    <li><code>/admin/login</code></li>
</ul>

<h2>Étape 5 - Structure du code (version simple)</h2>

<p>Voici la structure utile à retenir pour comprendre le projet rapidement:</p>

<pre><code class="language-text">src/
  Controller/
  Entity/
  Repository/
  Service/
templates/
  base.html.twig
  blog/
assets/
  app.js
  controllers/
  styles/
config/
  packages/
  routes/</code></pre>

<h2>Étape 6 - Blog, admin et SEO</h2>

<p>Le projet inclut déjà:</p>
<ul>
    <li>un blog list + détail,</li>
    <li>une administration EasyAdmin,</li>
    <li>des métas SEO dynamiques,</li>
    <li>une base éditoriale prête à enrichir.</li>
</ul>

<p>Pour mettre à jour les contenus après modif de code:</p>

<pre><code class="language-bash">php bin/console app:homepage:bootstrap</code></pre>

<h2>Étape 7 - Vérifications qualité avant mise en prod</h2>

<pre><code class="language-bash">php bin/console lint:container
php bin/console lint:twig templates
php bin/phpunit</code></pre>

<h2>Étape 8 - Déployer proprement</h2>

<p>Exemple de séquence de déploiement:</p>

<pre><code class="language-bash">composer install --no-dev --optimize-autoloader
php bin/console doctrine:migrations:migrate --no-interaction --env=prod
php bin/console cache:clear --env=prod
php bin/console cache:warmup --env=prod
php bin/console app:homepage:bootstrap --env=prod</code></pre>

<p>Puis smoke tests:</p>

<pre><code class="language-bash">curl -I https://lemoncef.fr/
curl -I https://lemoncef.fr/blog
curl -I https://lemoncef.fr/admin/login</code></pre>

<h2>Étape 9 - Publier ton propre repo public</h2>

<p>Si tu veux publier ta variante du projet:</p>

<pre><code class="language-bash">git init
git add .
git commit -m "Initial blog Symfony + Twig"
git branch -M main
git remote add origin https://github.com/TON-USER/TON-REPO.git
git push -u origin main</code></pre>

<h2>Résumé final</h2>

<p>Tu as maintenant:</p>
<ul>
    <li>un repo public,</li>
    <li>un zip téléchargeable,</li>
    <li>un socle Symfony + Twig prêt à faire évoluer,</li>
    <li>un workflow clair de local à production.</li>
</ul>

<p>Si tu veux, je peux faire aussi une version “starter minimal” du repo (nettoyée, orientée apprentissage), pour les lecteurs qui veulent partir de zéro sans bruit.</p>
HTML;
    }

    private function findOrCreateCategory(string $name, string $slug, string $description, int $sortOrder): BlogCategory
    {
        $category = $this->blogCategoryRepository->findOneBy(['slug' => $slug]);

        if (!$category instanceof BlogCategory) {
            $category = new BlogCategory();
            $this->entityManager->persist($category);
        }

        return $category
            ->setName($name)
            ->setSlug($slug)
            ->setDescription($description)
            ->setSortOrder($sortOrder);
    }

    private function findOrCreateTag(string $name, string $slug): BlogTag
    {
        /** @var array<string, BlogTag> $localCache */
        static $localCache = [];

        if (isset($localCache[$slug])) {
            return $localCache[$slug]
                ->setName($name)
                ->setSlug($slug);
        }

        $tag = $this->blogTagRepository->findOneBy(['slug' => $slug]);

        if (!$tag instanceof BlogTag) {
            $tag = new BlogTag();
            $this->entityManager->persist($tag);
        }

        $tag = $tag
            ->setName($name)
            ->setSlug($slug);

        $localCache[$slug] = $tag;

        return $tag;
    }

    private function firstArticleContent(): string
    {
        return <<<'HTML'
<p>Je m’appelle Moncif Aissaoui. Je travaille comme développeur PHP freelance, basé en France, avec un positionnement assez simple&nbsp;: intervenir sur des projets qui ont besoin d’un backend clair, d’une API lisible, d’un back-office vraiment utile ou d’un existant qu’il faut remettre au propre sans tout casser.</p>

<p>Ce blog n’a pas vocation à faire joli. Il servira surtout à partager une façon de travailler, des retours d’expérience et des sujets utiles autour de Symfony, Laravel, API Platform, WordPress administrable, maintenance backend et applications métier. Pour ouvrir le bal, le plus honnête est de commencer par me présenter correctement.</p>

<h2>D’où je viens</h2>

<p>Mon parcours vient du développement web et des systèmes d’information. J’ai commencé par des projets très concrets&nbsp;: sites administrables, logique serveur, maintenance, reprises d’existants, mises au propre progressives. Avec le temps, mon travail s’est déplacé de plus en plus vers le backend, les architectures plus structurées, les APIs et les interfaces d’administration métier.</p>

<p>Ce déplacement est assez naturel. C’est là que je suis le plus utile&nbsp;: là où il faut faire tenir le produit, clarifier la logique, rendre les flux plus lisibles et laisser une base qui ne s’effondre pas dès la prochaine évolution.</p>

<h2>Ma carrière en quelques lignes</h2>

<p>J’ai travaillé sur des projets WordPress, des applications PHP plus classiques, puis sur des stacks plus modernes autour de Symfony, Laravel et API Platform. Progressivement, j’ai passé de moins en moins de temps sur des couches purement décoratives et de plus en plus sur ce qui fait tourner un produit au quotidien&nbsp;: modèles de données, règles métier, endpoints d’API, outils internes, logique d’administration, stabilité de la base et vitesse de livraison sans dette évitable.</p>

<p>Aujourd’hui, en freelance, je reprends aussi bien des projets existants que des bases neuves. Je peux intervenir pour cadrer, refactorer, produire une première version propre, remettre de l’ordre dans un backend déjà en production ou construire un back-office qui évite enfin aux équipes de travailler entre mails, fichiers Excel et bouts d’interface mal reliés.</p>

<h2>Ce que je sais faire concrètement</h2>

<p>Le cœur de mon travail reste le PHP moderne. J’interviens principalement sur Symfony, Laravel et API Platform pour des besoins de backend, d’API métier, de maintenance, de refonte progressive ou d’outils internes. J’utilise aussi WordPress quand il y a un vrai besoin éditorial ou marketing, à condition de garder une base propre et administrable.</p>

<p>Côté interface, je ne cherche pas à empiler des couches techniques pour le plaisir. J’utilise Twig, EasyAdmin, React, Vue.js ou jQuery selon le besoin réel. Si une interface serveur rendue en Twig suffit, je reste simple. Si un écran demande un comportement plus réactif et ciblé, je peux brancher React ou Vue sans transformer tout le produit en usine à gaz.</p>

<h2>Les types de projets où je suis le plus à l’aise</h2>

<ul>
    <li>applications web métier qui doivent rester exploitables dans le temps ;</li>
    <li>APIs sur mesure avec des ressources claires et des contrats stables ;</li>
    <li>back-offices d’administration conçus pour un usage quotidien ;</li>
    <li>reprises d’existant PHP ou Symfony sans grand rewrite inutile ;</li>
    <li>WordPress administrables proprement, sans dépendre d’une accumulation de plugins ;</li>
    <li>corrections ciblées sur performance, structure et maintenabilité.</li>
</ul>

<h2>Comment j’aborde un projet</h2>

<p>Je préfère toujours comprendre le besoin réel avant de parler stack ou refonte. Beaucoup de projets souffrent moins d’un “mauvais framework” que d’un manque de clarté dans le découpage, d’une logique métier qui déborde partout ou d’un outil qui ne correspond pas à l’usage réel des équipes.</p>

<p>Mon approche est donc assez directe&nbsp;: comprendre, découper, livrer utile, puis stabiliser. Je préfère une amélioration visible et exploitable en production à une grande promesse d’architecture parfaite qui ne sera jamais terminée. Quand il faut refactorer, je le fais par étapes. Quand il faut créer, je pose une base lisible dès le départ.</p>

<h2>Mes hobbies et mes centres d’intérêt</h2>

<p>Je m’intéresse surtout à tout ce qui touche à l’architecture web utile, à la qualité de code qui sert vraiment, à la documentation exploitable et aux outils qui permettent de produire plus proprement sans alourdir le quotidien. Je lis volontiers des retours terrain, des articles techniques bien écrits et des sujets autour de l’industrialisation simple, du design d’API et de l’expérience d’administration.</p>

<p>Dans le travail comme en dehors, je préfère les choses claires, sobres et durables. C’est probablement pour ça que je me sens plus proche d’un bon outil métier bien pensé que d’une démo tape-à-l’œil qui ne tient pas une semaine en production.</p>

<h2>Pourquoi ce blog existe</h2>

<p>Il y aura ici des articles sur Symfony, API Platform, Laravel, WordPress administrable, reprise d’existant, choix d’architecture et problèmes très concrets rencontrés sur des projets réels. L’idée n’est pas de publier pour publier, ni de faire un blog “tech” de façade. L’idée est d’écrire quelque chose d’utile, qui peut aider à décider, à comprendre ou à améliorer un projet.</p>

<p>Si tu arrives ici parce que tu cherches un développeur PHP freelance capable de reprendre un backend, de clarifier une API, de construire un back-office ou de remettre une base technique dans une trajectoire plus saine, alors tu es exactement dans la cible de ce site.</p>
HTML;
    }

    private function phpStormArticleContent(): string
    {
        return <<<'HTML'
<p>PhpStorm fait partie des outils qui peuvent vraiment améliorer le quotidien sur un projet Symfony. Pas parce qu’il “code à ta place”, mais parce qu’il réduit énormément les frictions : navigation plus rapide, complétion plus intelligente, inspections utiles, refactorings plus sûrs, accès simple à la console et meilleure lecture globale du projet.</p>

<p>Encore faut-il bien l’utiliser.</p>

<p>Beaucoup de développeurs installent PhpStorm, ouvrent leur projet Symfony, puis s’arrêtent à l’autocomplétion de base. C’est déjà bien. Mais on passe à côté d’une grosse partie de sa valeur si on ne prend pas le temps de l’exploiter comme un vrai outil de travail backend.</p>

<p>JetBrains documente un support Symfony dédié dans PhpStorm, avec de la complétion et de la navigation pour les services, routes, forms, Doctrine, traductions, événements et Twig. Le plugin Symfony complète ce support natif avec encore plus d’assistance et de navigation. PhpStorm documente aussi ses inspections, ses profils de style, ainsi que le support de la ligne de commande Symfony. <a href="https://www.jetbrains.com/help/phpstorm/symfony-support.html" target="_blank" rel="noopener noreferrer">Source JetBrains Symfony Support</a> · <a href="https://www.jetbrains.com/help/phpstorm/navigation-and-coding-assistance.html" target="_blank" rel="noopener noreferrer">Source JetBrains Symfony Plugin</a> · <a href="https://www.jetbrains.com/help/phpstorm/code-inspection.html" target="_blank" rel="noopener noreferrer">Source JetBrains Inspections</a> · <a href="https://www.jetbrains.com/help/phpstorm/configuring-code-style.html" target="_blank" rel="noopener noreferrer">Source JetBrains Code Style</a> · <a href="https://www.jetbrains.com/help/phpstorm/symfony.html" target="_blank" rel="noopener noreferrer">Source JetBrains Symfony CLI</a></p>

<h2>1. Commencer par le bon socle</h2>

<p>La première chose à faire, c’est de vérifier que PhpStorm comprend bien que tu es dans un projet Symfony. Dans la pratique, cela veut dire :</p>

<ul>
    <li>ouvrir le projet à la racine ;</li>
    <li>activer le support Symfony et le plugin Symfony si besoin ;</li>
    <li>s’assurer que le dossier <code>src/</code>, le <code>composer.json</code>, les fichiers <code>config/</code> et le binaire <code>bin/console</code> sont bien reconnus.</li>
</ul>

<p>JetBrains explique que PhpStorm peut être utilisé pour la complétion, l’inférence de types et la navigation dans les composants Symfony, et documente aussi le support de la commande Symfony dans l’IDE. <a href="https://www.jetbrains.com/help/phpstorm/symfony-support.html" target="_blank" rel="noopener noreferrer">Source JetBrains Symfony Support</a> · <a href="https://www.jetbrains.com/help/phpstorm/symfony.html" target="_blank" rel="noopener noreferrer">Source JetBrains Symfony CLI</a></p>

<p>Une fois ce socle propre, l’IDE commence déjà à devenir beaucoup plus utile.</p>

<h2>2. Utiliser PhpStorm pour mieux lire un projet Symfony</h2>

<p>Sur un vrai projet Symfony, une grosse partie du temps n’est pas passée à écrire du code neuf. Elle est passée à lire l’existant, suivre un flux, retrouver un service, comprendre une route, vérifier un template ou remonter une chaîne d’exécution.</p>

<p>C’est là que PhpStorm devient vraiment intéressant : la rapidité de navigation change énormément le confort de travail.</p>

<p>Sur un contrôleur comme celui-ci :</p>

<pre><code class="language-php">&lt;?php

namespace App\Controller;

use App\Service\InvoiceGenerator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InvoiceController extends AbstractController
{
    #[Route('/invoices/{id}', name: 'invoice_show', methods: ['GET'])]
    public function show(int $id, InvoiceGenerator $invoiceGenerator): Response
    {
        $invoice = $invoiceGenerator-&gt;generate($id);

        return $this-&gt;render('invoice/show.html.twig', [
            'invoice' =&gt; $invoice,
        ]);
    }
}</code></pre>

<p>Dans PhpStorm, l’intérêt n’est pas juste de voir le code coloré. L’intérêt, c’est de pouvoir naviguer très vite :</p>

<ul>
    <li>du contrôleur vers <code>InvoiceGenerator</code> ;</li>
    <li>de la route vers le nom de route ;</li>
    <li>du template Twig vers son fichier réel ;</li>
    <li>du service injecté vers son implémentation ;</li>
    <li>de l’action vers ses usages éventuels.</li>
</ul>

<p>JetBrains documente justement la navigation et l’assistance Symfony, et Symfony documente le fonctionnement du routing et du service container, ce qui explique pourquoi cette navigation a autant de valeur sur un projet réel. <a href="https://www.jetbrains.com/help/phpstorm/symfony-support.html" target="_blank" rel="noopener noreferrer">Source JetBrains Symfony Support</a> · <a href="https://symfony.com/doc/current/routing.html" target="_blank" rel="noopener noreferrer">Source Symfony Routing</a> · <a href="https://symfony.com/doc/current/service_container.html" target="_blank" rel="noopener noreferrer">Source Symfony Service Container</a></p>

<h2>3. Mieux coder les services grâce à l’autocomplétion et au typage</h2>

<p>PhpStorm devient particulièrement utile quand le projet Symfony est bien typé. Plus tes signatures sont propres, plus l’IDE aide efficacement.</p>

<p>Exemple :</p>

<pre><code class="language-php">&lt;?php

namespace App\Service;

use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class CustomerSyncService
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private LoggerInterface $logger
    ) {
    }

    public function sync(int $customerId): array
    {
        $response = $this-&gt;httpClient-&gt;request(
            'GET',
            'https://api.example.com/customers/' . $customerId
        );

        $data = $response-&gt;toArray();

        $this-&gt;logger-&gt;info('Client synchronisé', [
            'customerId' =&gt; $customerId,
        ]);

        return $data;
    }
}</code></pre>

<p>Dans ce genre de code, PhpStorm aide sur plusieurs choses :</p>

<ul>
    <li>navigation directe vers les interfaces et les implémentations ;</li>
    <li>complétion des méthodes ;</li>
    <li>détection plus rapide des incohérences de types ;</li>
    <li>refactorings plus sûrs ;</li>
    <li>lecture plus claire du contrat métier.</li>
</ul>

<p>Ce confort repose aussi sur la manière dont Symfony structure ses services autour du container et de l’autowiring. Plus tes dépendances sont claires, plus PhpStorm peut t’aider proprement. <a href="https://symfony.com/doc/current/service_container.html" target="_blank" rel="noopener noreferrer">Source Symfony Service Container</a> · <a href="https://symfony.com/doc/current/service_container/autowiring.html" target="_blank" rel="noopener noreferrer">Source Symfony Autowiring</a></p>

<h2>4. Profiter du support des routes au lieu de naviguer à l’aveugle</h2>

<p>Dans un projet Symfony, les routes sont partout. On les définit, on les appelle, on les génère, on les renomme, on les casse parfois sans le vouloir. Avoir un IDE qui aide là-dessus est un vrai gain.</p>

<p>Exemple côté contrôleur :</p>

<pre><code class="language-php">&lt;?php

#[Route('/students/{id}', name: 'student_show', methods: ['GET'])]
public function show(Student $student): Response
{
    return $this-&gt;render('student/show.html.twig', [
        'student' =&gt; $student,
    ]);
}</code></pre>

<p>Et côté Twig :</p>

<pre><code class="language-twig">{{ path('student_show', {id: student.id}) }}</code></pre>

<p>Quand le support Symfony est bien branché, PhpStorm aide à retrouver les routes, à naviguer entre leurs définitions et leurs usages, et à limiter les erreurs bêtes sur les noms de routes. Symfony documente le fonctionnement du routing et la génération d’URL, ce qui rend cette assistance particulièrement utile. <a href="https://www.jetbrains.com/help/phpstorm/symfony-support.html" target="_blank" rel="noopener noreferrer">Source JetBrains Symfony Support</a> · <a href="https://symfony.com/doc/current/routing.html" target="_blank" rel="noopener noreferrer">Source Symfony Routing</a></p>

<h2>5. Gagner du temps sur Twig</h2>

<p>Beaucoup de projets Symfony souffrent d’un petit problème simple : le backend est bien structuré, mais le confort de navigation entre contrôleurs, templates et blocs Twig n’est pas exploité à fond.</p>

<p>Exemple :</p>

<pre><code class="language-twig">{# templates/student/index.html.twig #}
{% extends 'base.html.twig' %}

{% block body %}
    &lt;h1&gt;Liste des élèves&lt;/h1&gt;

    {% for student in students %}
        &lt;a href="{{ path('student_show', {id: student.id}) }}"&gt;
            {{ student.firstName }} {{ student.lastName }}
        &lt;/a&gt;
    {% endfor %}
{% endblock %}</code></pre>

<p>PhpStorm documente le support Twig et le support Symfony pour les templates. En pratique, ça change beaucoup la vitesse de lecture et de modification quand tu passes d’un contrôleur à un rendu Twig puis à un partial ou à un layout. <a href="https://www.jetbrains.com/help/phpstorm/symfony-support.html" target="_blank" rel="noopener noreferrer">Source JetBrains Symfony Support</a></p>

<h2>6. Utiliser la console Symfony depuis PhpStorm</h2>

<p>Un projet Symfony sérieux vit aussi beaucoup dans <code>bin/console</code>. Or beaucoup de développeurs continuent à jongler entre l’IDE et un terminal externe alors que PhpStorm documente explicitement le support de la ligne de commande Symfony. <a href="https://www.jetbrains.com/help/phpstorm/symfony.html" target="_blank" rel="noopener noreferrer">Source JetBrains Symfony CLI</a></p>

<p>Quelques commandes très utiles au quotidien :</p>

<pre><code class="language-bash">php bin/console debug:router
php bin/console debug:container
php bin/console cache:clear
php bin/console make:controller
php bin/console make:entity
php bin/console doctrine:migrations:migrate</code></pre>

<p>Symfony documente notamment le routing et le container, et la configuration de l’application. Dans les faits, avoir ces commandes facilement accessibles depuis l’IDE réduit les allers-retours inutiles. <a href="https://symfony.com/doc/current/routing.html" target="_blank" rel="noopener noreferrer">Source Symfony Routing</a> · <a href="https://symfony.com/doc/current/service_container.html" target="_blank" rel="noopener noreferrer">Source Symfony Service Container</a> · <a href="https://symfony.com/doc/current/configuration.html" target="_blank" rel="noopener noreferrer">Source Symfony Configuration</a></p>

<h2>7. Mieux gérer les fichiers .env et la configuration</h2>

<p>Sur Symfony, les variables d’environnement sont centrales. Et c’est typiquement le genre de sujet où un IDE bien configuré évite beaucoup d’erreurs bêtes.</p>

<p>Symfony documente l’usage de <code>.env</code> et <code>.env.local</code>, ainsi que les <em>env var processors</em> pour transformer les types. JetBrains a aussi indiqué que le support des fichiers <code>.env</code> est désormais intégré à PhpStorm. <a href="https://symfony.com/doc/current/configuration.html" target="_blank" rel="noopener noreferrer">Source Symfony Configuration</a> · <a href="https://symfony.com/doc/current/configuration/env_var_processors.html" target="_blank" rel="noopener noreferrer">Source Symfony Env Var Processors</a> · <a href="https://blog.jetbrains.com/phpstorm/2025/01/php-annotated-january-2025/" target="_blank" rel="noopener noreferrer">Source JetBrains .env support</a></p>

<p>Exemple :</p>

<pre><code class="language-env">APP_ENV=dev
APP_SECRET=change-me
DATABASE_URL="mysql://app:password@127.0.0.1:3306/app?serverVersion=8.0"
HTTP_PORT=8080</code></pre>

<p>Et côté Symfony :</p>

<pre><code class="language-yaml">parameters:
    app.http_port: '%env(int:HTTP_PORT)%'</code></pre>

<p>Un bon confort sur ces fichiers aide beaucoup, surtout quand on touche souvent à la configuration locale, aux environnements ou aux services externes.</p>

<h2>8. Profiter des inspections au lieu de corriger les erreurs trop tard</h2>

<p>Un des gros intérêts de PhpStorm, ce ne sont pas seulement les suggestions pendant que tu tapes. Ce sont aussi les inspections. JetBrains documente que les inspections détectent des problèmes variés : code anormal, bugs probables, dead code, problèmes de structure ou de qualité. Elles peuvent s’exécuter sur des fichiers ouverts, sur un scope donné ou manuellement sur un ensemble de fichiers. <a href="https://www.jetbrains.com/help/phpstorm/code-inspection.html" target="_blank" rel="noopener noreferrer">Source JetBrains Code Inspection</a> · <a href="https://www.jetbrains.com/help/phpstorm/running-inspections.html" target="_blank" rel="noopener noreferrer">Source JetBrains Run Inspections</a></p>

<p>Exemple d’un code banal mais améliorable :</p>

<pre><code class="language-php">&lt;?php

namespace App\Service;

class StudentNameFormatter
{
    public function format($firstName, $lastName)
    {
        return strtoupper($firstName . ' ' . $lastName);
    }
}</code></pre>

<p>PhpStorm aide à voir rapidement que :</p>

<ul>
    <li>les paramètres ne sont pas typés ;</li>
    <li>le type de retour n’est pas explicite ;</li>
    <li>le contrat de la méthode est trop flou ;</li>
    <li>le refactoring futur sera moins sûr.</li>
</ul>

<p>Version plus saine :</p>

<pre><code class="language-php">&lt;?php

namespace App\Service;

class StudentNameFormatter
{
    public function format(string $firstName, string $lastName): string
    {
        return strtoupper($firstName . ' ' . $lastName);
    }
}</code></pre>

<p>Ce genre d’amélioration paraît simple, mais répétée partout dans le projet, elle change vraiment la qualité globale du code.</p>

<h2>9. Uniformiser le style de code au niveau projet</h2>

<p>PhpStorm documente les schémas de code style, notamment un schéma projet partageable via le VCS. C’est un détail que beaucoup négligent, alors qu’en équipe Symfony c’est précieux : formatage cohérent, lecture plus fluide, moins de bruit inutile dans les commits. <a href="https://www.jetbrains.com/help/phpstorm/configuring-code-style.html" target="_blank" rel="noopener noreferrer">Source JetBrains Code Style</a></p>

<p>L’idée n’est pas d’adorer l’outil. L’idée est d’éviter qu’un projet ressemble à cinq styles de code différents selon la personne qui a ouvert le fichier.</p>

<h2>10. Utiliser les refactorings de l’IDE pour éviter les changements fragiles</h2>

<p>Dans un projet Symfony un peu mûr, tu renommes souvent :</p>

<ul>
    <li>des services ;</li>
    <li>des méthodes ;</li>
    <li>des classes ;</li>
    <li>des templates ;</li>
    <li>des routes ;</li>
    <li>des variables ;</li>
    <li>des repositories ou DTO.</li>
</ul>

<p>Faire ça à la main avec des recherches approximatives est une très mauvaise idée. Le vrai confort de PhpStorm, c’est de sécuriser ce travail grâce à sa compréhension du code et du projet.</p>

<p>Exemple de service à renommer proprement :</p>

<pre><code class="language-php">&lt;?php

namespace App\Service;

class StudentExporter
{
    public function exportCsv(array $students): string
    {
        // ...
        return 'csv-content';
    }
}</code></pre>

<p>Si demain tu veux renommer <code>StudentExporter</code> en <code>StudentCsvExporter</code>, ou <code>exportCsv()</code> en <code>exportToCsv()</code>, mieux vaut laisser l’IDE propager proprement les changements plutôt que faire du bricolage manuel.</p>

<h2>11. Tester plus confortablement</h2>

<p>Symfony documente son intégration avec PHPUnit pour les tests. PhpStorm, lui, apporte surtout du confort autour de l’écriture, la navigation et l’exécution. Sur un vrai projet, cela compte énormément : sauter d’un service à son test, d’un test à sa fixture, d’un test fonctionnel à la route concernée, c’est du temps gagné tous les jours. <a href="https://symfony.com/doc/current/testing.html" target="_blank" rel="noopener noreferrer">Source Symfony Testing</a></p>

<p>Exemple de test simple :</p>

<pre><code class="language-php">&lt;?php

namespace App\Tests\Service;

use App\Service\StudentNameFormatter;
use PHPUnit\Framework\TestCase;

class StudentNameFormatterTest extends TestCase
{
    public function testItFormatsAStudentFullName(): void
    {
        $formatter = new StudentNameFormatter();

        self::assertSame(
            'JOHN DOE',
            $formatter-&gt;format('John', 'Doe')
        );
    }
}</code></pre>

<p>Ce n’est pas spectaculaire, mais quand l’IDE aide bien sur la navigation, les imports, les signatures et l’exécution, on écrit plus facilement des tests au lieu de les repousser.</p>

<h2>12. Mon avis de terrain : ce qui change vraiment la productivité</h2>

<p>À mes yeux, le vrai gain de PhpStorm dans Symfony ne vient pas d’une seule fonctionnalité magique. Il vient de l’addition de petits gains :</p>

<ul>
    <li>tu retrouves plus vite un flux ;</li>
    <li>tu lis mieux l’existant ;</li>
    <li>tu casses moins de choses en refactoring ;</li>
    <li>tu repères plus tôt certaines erreurs ;</li>
    <li>tu structures mieux tes services ;</li>
    <li>tu passes moins de temps à chercher où se cache une route, un template ou une config.</li>
</ul>

<p>En clair, PhpStorm ne remplace pas les bonnes pratiques Symfony. Il les rend beaucoup plus confortables au quotidien.</p>

<h2>Les réglages et habitudes que je recommande</h2>

<ul>
    <li>activer correctement le support Symfony sur le projet ;</li>
    <li>profiter du plugin Symfony si ton contexte le justifie ;</li>
    <li>travailler avec des types et des signatures propres ;</li>
    <li>utiliser les inspections au lieu de les ignorer ;</li>
    <li>partager un code style projet ;</li>
    <li>utiliser la console Symfony depuis l’IDE ;</li>
    <li>faire les refactorings importants avec l’outil, pas à la main ;</li>
    <li>soigner les services, routes, templates et tests pour que l’IDE puisse vraiment aider.</li>
</ul>

<h2>Conclusion</h2>

<p>PhpStorm devient vraiment puissant avec Symfony quand tu l’utilises comme un outil de compréhension et de sécurisation du code, pas seulement comme un éditeur qui colorie le PHP.</p>

<p>Si ton projet Symfony est bien structuré, bien typé, avec des services propres, des routes claires, des templates cohérents et une configuration lisible, PhpStorm amplifie tout ça. Et si le projet est un peu sale, l’IDE peut aussi t’aider à remettre de l’ordre plus vite.</p>

<p>À la fin, le vrai sujet n’est pas “quel IDE est le plus beau”. Le vrai sujet, c’est : est-ce que ton outil t’aide à mieux lire, mieux refactorer, mieux tester et mieux livrer ? Sur Symfony, bien utilisé, PhpStorm répond clairement oui.</p>

<p>Vous avez un projet Symfony existant à reprendre, structurer ou faire monter en qualité ? C’est exactement le genre de contexte sur lequel j’interviens.</p>

<h2>Sources fiables</h2>

<ul>
    <li><a href="https://www.jetbrains.com/help/phpstorm/symfony-support.html" target="_blank" rel="noopener noreferrer">JetBrains - Symfony Support in PhpStorm</a></li>
    <li><a href="https://www.jetbrains.com/help/phpstorm/navigation-and-coding-assistance.html" target="_blank" rel="noopener noreferrer">JetBrains - Symfony Plugin navigation and coding assistance</a></li>
    <li><a href="https://www.jetbrains.com/help/phpstorm/symfony.html" target="_blank" rel="noopener noreferrer">JetBrains - Symfony command line tool support</a></li>
    <li><a href="https://www.jetbrains.com/help/phpstorm/code-inspection.html" target="_blank" rel="noopener noreferrer">JetBrains - Code inspections</a></li>
    <li><a href="https://www.jetbrains.com/help/phpstorm/running-inspections.html" target="_blank" rel="noopener noreferrer">JetBrains - Run inspections</a></li>
    <li><a href="https://www.jetbrains.com/help/phpstorm/configuring-code-style.html" target="_blank" rel="noopener noreferrer">JetBrains - Code style schemes</a></li>
    <li><a href="https://symfony.com/doc/current/routing.html" target="_blank" rel="noopener noreferrer">Symfony Docs - Routing</a></li>
    <li><a href="https://symfony.com/doc/current/service_container.html" target="_blank" rel="noopener noreferrer">Symfony Docs - Service Container</a></li>
    <li><a href="https://symfony.com/doc/current/service_container/autowiring.html" target="_blank" rel="noopener noreferrer">Symfony Docs - Autowiring</a></li>
    <li><a href="https://symfony.com/doc/current/configuration.html" target="_blank" rel="noopener noreferrer">Symfony Docs - Configuration and .env</a></li>
    <li><a href="https://symfony.com/doc/current/configuration/env_var_processors.html" target="_blank" rel="noopener noreferrer">Symfony Docs - Env var processors</a></li>
    <li><a href="https://symfony.com/doc/current/testing.html" target="_blank" rel="noopener noreferrer">Symfony Docs - Testing</a></li>
    <li><a href="https://blog.jetbrains.com/phpstorm/2025/01/php-annotated-january-2025/" target="_blank" rel="noopener noreferrer">JetBrains Blog - .env support in PhpStorm</a></li>
</ul>
HTML;
    }
}
