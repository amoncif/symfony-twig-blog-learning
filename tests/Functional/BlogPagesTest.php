<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Entity\BlogCategory;
use App\Entity\BlogPost;
use App\Entity\BlogTag;
use App\Entity\HomePage;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class BlogPagesTest extends WebTestCase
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

        $tag = (new BlogTag())
            ->setName('Symfony')
            ->setSlug('symfony');

        $post = (new BlogPost())
            ->setTitle('Qui je suis, ce que je fais et pourquoi ce site existe')
            ->setSlug('moncif-aissaoui-developpeur-php-freelance')
            ->setExcerpt('Présentation claire du parcours, de la carrière et de la manière de travailler.')
            ->setContent('<p>Contenu article.</p><pre><code class="language-php">$kernel = new AppKernel();</code></pre>')
            ->setStatus(BlogPost::STATUS_PUBLISHED)
            ->setPublishedAt(new \DateTimeImmutable('2026-04-04 10:00:00'))
            ->setReadingTime(8)
            ->setFeatured(true)
            ->setAuthorName('Moncif Aissaoui')
            ->setPrimaryCategory($category)
            ->addTag($tag);

        $entityManager->persist($homePage);
        $entityManager->persist($category);
        $entityManager->persist($tag);
        $entityManager->persist($post);
        $entityManager->flush();

        self::ensureKernelShutdown();
    }

    public function testBlogIndexRendersFirstArticle(): void
    {
        $client = static::createClient();
        $client->request('GET', '/blog');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Le Blog');
        self::assertSelectorTextContains('.resume-blog-card__title', 'Qui je suis, ce que je fais et pourquoi ce site existe');
    }

    public function testBlogArticleRenders(): void
    {
        $client = static::createClient();
        $client->request('GET', '/blog/moncif-aissaoui-developpeur-php-freelance');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Qui je suis, ce que je fais et pourquoi ce site existe');
        self::assertSelectorExists('.resume-blog-article__content');
        self::assertSelectorExists('.resume-blog-article__content[data-controller~="code-block"]');
        self::assertSelectorExists('.resume-blog-article__content pre code.language-php');
        self::assertSelectorExists('.resume-blog-share');
        self::assertSelectorTextContains('.resume-blog-share__title', 'Faire circuler cet article');
    }
}
