<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\AdminUser;
use App\Entity\BlogCategory;
use App\Entity\BlogPost;
use App\Entity\BlogTag;
use App\Entity\HomePage;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AdminBlogCrudTest extends WebTestCase
{
    protected function setUp(): void
    {
        self::ensureKernelShutdown();
        self::bootKernel();

        $container = static::getContainer();
        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);
        $metadata = $entityManager->getMetadataFactory()->getAllMetadata();
        $schemaTool = new SchemaTool($entityManager);

        if ($metadata !== []) {
            $schemaTool->dropSchema($metadata);
            $schemaTool->createSchema($metadata);
        }

        /** @var UserPasswordHasherInterface $passwordHasher */
        $passwordHasher = $container->get(UserPasswordHasherInterface::class);

        $admin = (new AdminUser())
            ->setEmail('admin@lemoncef.fr')
            ->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($passwordHasher->hashPassword($admin, 'ChangeMe123!'));

        $homePage = (new HomePage())
            ->setBrandName('Moncif')
            ->setBrandLine('Aissaoui')
            ->setHeroGreeting('Bonjour')
            ->setHeroTitle('Moncif Aissaoui')
            ->setHeroRole('Développeur PHP senior')
            ->setHeroLocation('Basé en France')
            ->setHeroDescription('Base de test')
            ->setHeroPrimaryCtaLabel('Contact')
            ->setHeroPrimaryCtaUrl('#contact')
            ->setHeroSecondaryCtaLabel('Parcours')
            ->setHeroSecondaryCtaUrl('#resume')
            ->setHeroImageLightPath('hero-photo.png')
            ->setHeroImageDarkPath('hero-photo.png')
            ->setAboutImagePath('about-photo.png')
            ->setAboutTitle('Titre')
            ->setAboutContent('Contenu')
            ->setResumeDownloadLabel('Télécharger le CV')
            ->setResumeDownloadPath('#')
            ->setTestimonialTitle('Avis')
            ->setTestimonialIntro('Intro')
            ->setEducationTitle('Formation')
            ->setExperienceTitle('Expérience')
            ->setSkillsTitle('Compétences')
            ->setInterestsTitle('Centres d’intérêt')
            ->setStatisticsTitle('Statistiques')
            ->setWorkPhasesTitle('Méthode')
            ->setProjectsTitle('Projets')
            ->setProjectsIntro('Intro projets')
            ->setCtaTitle('Parlons-en')
            ->setCtaButtonLabel('Contact')
            ->setCtaButtonUrl('#contact')
            ->setFooterCopyright('© Moncif Aissaoui');

        $category = (new BlogCategory())
            ->setName('Présentation')
            ->setSlug('presentation')
            ->setDescription('Présentation du parcours et du positionnement.')
            ->setSortOrder(1);

        $tagSymfony = (new BlogTag())
            ->setName('Symfony')
            ->setSlug('symfony');

        $tagFreelance = (new BlogTag())
            ->setName('Freelance')
            ->setSlug('freelance');

        $publishedPost = (new BlogPost())
            ->setTitle('Article public initial')
            ->setSlug('article-public-initial')
            ->setExcerpt('Extrait initial pour le blog.')
            ->setContent('<h2>Intro</h2><p>Contenu initial publié pour vérifier l’édition.</p>')
            ->setStatus(BlogPost::STATUS_PUBLISHED)
            ->setPublishedAt(new \DateTimeImmutable('2026-04-04 10:00:00'))
            ->setReadingTime(2)
            ->setFeatured(true)
            ->setAuthorName('Moncif Aissaoui')
            ->setPrimaryCategory($category)
            ->addTag($tagSymfony);

        $draftPost = (new BlogPost())
            ->setTitle('Article brouillon')
            ->setSlug('article-brouillon')
            ->setExcerpt('Brouillon en cours.')
            ->setContent('<p>Contenu brouillon.</p>')
            ->setStatus(BlogPost::STATUS_DRAFT)
            ->setReadingTime(1)
            ->setAuthorName('Moncif Aissaoui')
            ->setPrimaryCategory($category)
            ->addTag($tagFreelance);

        $entityManager->persist($admin);
        $entityManager->persist($homePage);
        $entityManager->persist($category);
        $entityManager->persist($tagSymfony);
        $entityManager->persist($tagFreelance);
        $entityManager->persist($publishedPost);
        $entityManager->persist($draftPost);
        $entityManager->flush();

        self::ensureKernelShutdown();
    }

    public function testAdminBlogPagesLoad(): void
    {
        $client = static::createClient();
        $container = static::getContainer();
        $entityManager = $container->get(EntityManagerInterface::class);
        $admin = $entityManager->getRepository(AdminUser::class)->findOneBy(['email' => 'admin@lemoncef.fr']);

        self::assertInstanceOf(AdminUser::class, $admin);

        $client->loginUser($admin);

        $client->request('GET', '/admin/blog-post');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Articles du blog');
        self::assertSelectorTextContains('table', 'Article public initial');

        $client->request('GET', '/admin/blog-category');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Catégories du blog');

        $client->request('GET', '/admin/blog-tag');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Tags du blog');
    }

    public function testAdminCanUpdateBlogPostWithAutomaticMetadata(): void
    {
        $client = static::createClient();
        $container = static::getContainer();
        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);
        $admin = $entityManager->getRepository(AdminUser::class)->findOneBy(['email' => 'admin@lemoncef.fr']);
        $post = $entityManager->getRepository(BlogPost::class)->findOneBy(['slug' => 'article-public-initial']);

        self::assertInstanceOf(AdminUser::class, $admin);
        self::assertInstanceOf(BlogPost::class, $post);

        $client->loginUser($admin);
        $crawler = $client->request('GET', sprintf('/admin/blog-post/%d/edit', $post->getId()));

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form');

        $form = $crawler->filter('button.action-saveAndReturn')->form();
        $form['BlogPost[title]'] = 'Nouvelle version de mon article';
        $form['BlogPost[excerpt]'] = 'Une présentation plus claire de mon parcours, de mes interventions et de ma façon de travailler.';
        $form['BlogPost[content]'] = '<h2>Présentation</h2><p>Je reprends des applications web, des APIs et des back-offices avec une logique simple et maintenable.</p><p>Je peux aussi poser une base propre sur un nouveau projet Symfony ou Laravel.</p>';
        $form['BlogPost[seoTitle]'] = '';
        $form['BlogPost[metaDescription]'] = '';
        $form['BlogPost[ogTitle]'] = '';
        $form['BlogPost[ogDescription]'] = '';

        $client->submit($form);

        self::assertResponseRedirects();

        $entityManager->clear();
        $updatedPost = $entityManager->getRepository(BlogPost::class)->find($post->getId());

        self::assertInstanceOf(BlogPost::class, $updatedPost);
        self::assertSame('Nouvelle version de mon article', $updatedPost->getTitle());
        self::assertSame('Nouvelle version de mon article', $updatedPost->getSeoTitle());
        self::assertSame('Nouvelle version de mon article', $updatedPost->getOgTitle());
        self::assertSame(
            'Une présentation plus claire de mon parcours, de mes interventions et de ma façon de travailler.',
            $updatedPost->getMetaDescription(),
        );
        self::assertSame($updatedPost->getMetaDescription(), $updatedPost->getOgDescription());
        self::assertGreaterThanOrEqual(1, $updatedPost->getReadingTime());

        $client->request('GET', sprintf('/admin/blog/post/%d/preview', $updatedPost->getId()));
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Nouvelle version de mon article');
    }

    public function testAdminCanPreviewDraftArticle(): void
    {
        $client = static::createClient();
        $container = static::getContainer();
        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);
        $admin = $entityManager->getRepository(AdminUser::class)->findOneBy(['email' => 'admin@lemoncef.fr']);
        $draftPost = $entityManager->getRepository(BlogPost::class)->findOneBy(['slug' => 'article-brouillon']);

        self::assertInstanceOf(AdminUser::class, $admin);
        self::assertInstanceOf(BlogPost::class, $draftPost);

        $client->loginUser($admin);
        $client->request('GET', sprintf('/admin/blog/post/%d/preview', $draftPost->getId()));

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Article brouillon');
    }
}
