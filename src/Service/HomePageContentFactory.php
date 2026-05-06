<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\HomePage;
use App\Entity\InterestItem;
use App\Entity\ProjectCard;
use App\Entity\SkillItem;
use App\Entity\SocialLink;
use App\Entity\StatisticItem;
use App\Entity\Testimonial;
use App\Entity\TimelineEntry;
use App\Entity\WorkPhaseItem;
use App\Enum\TimelineGroup;

final class HomePageContentFactory
{
    /**
     * @var list<string>
     */
    private const LEGACY_PROJECT_MEDIA = [
        'project-business-platform.svg',
        'project-api-platform.svg',
        'project-wordpress-admin.svg',
        'project-admin-dashboard.svg',
        'project-legacy-refactor.svg',
        'project-react-interface.svg',
        'project-1.png',
        'project-2.png',
        'project-3.png',
        'project-4.png',
        'project-5.png',
        'project-6.png',
    ];

    public function createDefaultHomepage(): HomePage
    {
        return $this->applyDefaultContent(new HomePage());
    }

    public function applyDefaultContent(HomePage $homePage): HomePage
    {
        $this->clearCollections($homePage);

        $homePage
            ->setBrandName('Moncif')
            ->setBrandLine('Aissaoui')
            ->setBrandLogoPath('')
            ->setHeroGreeting('Développeur freelance basé en France')
            ->setHeroTitle('Moncif Aissaoui')
            ->setHeroRole('Développeur PHP senior spécialisé Symfony, Laravel, API Platform et WordPress.')
            ->setHeroLocation("J’aide les entreprises à concevoir, reprendre et fiabiliser des applications web, des APIs et des back-offices utiles, avec une approche simple, solide et exploitable dans le temps.")
            ->setHeroDescription("J’interviens aussi bien sur une création propre que sur la reprise d’un existant devenu difficile à maintenir, avec un objectif clair : rendre le produit plus lisible, plus stable et plus facile à faire évoluer.")
            ->setHeroPrimaryCtaLabel("Parler d’un besoin")
            ->setHeroPrimaryCtaUrl('#contact')
            ->setHeroSecondaryCtaLabel('Voir le parcours')
            ->setHeroSecondaryCtaUrl('#resume')
            ->setSocialHeading('Présent aussi ici :')
            ->setHeroImageLightPath('hero-1775224541.png')
            ->setHeroImageDarkPath('hero-dark-1775225027.png')
            ->setAboutImagePath('about-1775225028.png')
            ->setAboutTitle("Je travaille surtout là où il faut remettre de la clarté, stabiliser une base technique et livrer quelque chose qui reste exploitable après la mise en ligne.")
            ->setAboutContent("J’interviens sur des projets Symfony, Laravel, API Platform et WordPress qui ont besoin d’un backend propre, d’une API lisible ou d’un back-office réellement utile pour les équipes. Mon rôle n’est pas seulement de produire du code, mais de rendre le produit plus clair, plus fiable et plus simple à faire évoluer.\n\nJe peux construire une base dès le départ, reprendre un existant PHP devenu fragile, remettre de l’ordre dans l’architecture, sécuriser les points sensibles et clarifier la logique métier. Quand une interface est nécessaire, j’utilise Twig, EasyAdmin, React, Vue.js ou jQuery avec une logique simple : servir le besoin sans complexifier inutilement la stack.")
            ->setAboutVideoUrl('')
            ->setResumeDownloadLabel('Télécharger le CV')
            ->setResumeDownloadPath('/documents/dossier-competences-moncif-aissaoui.pdf')
            ->setTestimonialTitle('Avis')
            ->setTestimonialIntro("Des retours concrets sur la qualité du travail, la clarté technique, la fiabilité des livraisons et la manière de collaborer sur des projets réels.")
            ->setEducationTitle('Formation')
            ->setExperienceTitle('Expérience')
            ->setSkillsTitle('Compétences')
            ->setInterestsTitle('Centres d’intérêt')
            ->setStatisticsTitle('Repères')
            ->setWorkPhasesTitle('Méthode de travail')
            ->setProjectsTitle('Sélection de projets')
            ->setProjectsIntro("Des cas d’usage représentatifs des projets sur lesquels j’interviens : applications métier, APIs, outils d’administration, reprise d’existant et WordPress administrable, avec une logique simple : produire quelque chose d’utile, stable et maintenable.")
            ->setCtaTitle('Un projet à lancer, reprendre ou remettre au propre ?')
            ->setCtaDescription("Je peux intervenir sur une application métier, une API, un back-office, un site WordPress administrable ou un existant PHP qui a besoin d’une base plus claire, plus stable et plus simple à faire évoluer.")
            ->setCtaButtonLabel("Parler d’un besoin")
            ->setCtaButtonUrl('#contact')
            ->setFooterCopyright('© Moncif Aissaoui · Développeur PHP freelance en France');

        foreach ($this->socialLinks() as $index => [$label, $url, $iconClass]) {
            $homePage->addSocialLink(
                (new SocialLink())
                    ->setLabel($label)
                    ->setUrl($url)
                    ->setIconClass($iconClass)
                    ->setSortOrder($index + 1),
            );
        }

        foreach ($this->testimonials() as $index => [$author, $avatar, $content]) {
            $homePage->addTestimonial(
                (new Testimonial())
                    ->setAuthorName($author)
                    ->setAvatarPath($avatar)
                    ->setContent($content)
                    ->setSortOrder($index + 1),
            );
        }

        foreach ($this->timelineEntries() as $index => [$group, $title, $subtitle, $period, $description]) {
            $homePage->addTimelineEntry(
                (new TimelineEntry())
                    ->setGroupName($group)
                    ->setTitle($title)
                    ->setSubtitle($subtitle)
                    ->setPeriodLabel($period)
                    ->setDescription($description)
                    ->setSortOrder($index + 1),
            );
        }

        foreach ($this->skills() as $index => [$label, $percentage]) {
            $homePage->addSkill(
                (new SkillItem())
                    ->setLabel($label)
                    ->setPercentage($percentage)
                    ->setSortOrder($index + 1),
            );
        }

        foreach ($this->interests() as $index => [$label, $iconKey]) {
            $homePage->addInterest(
                (new InterestItem())
                    ->setLabel($label)
                    ->setIconKey($iconKey)
                    ->setSortOrder($index + 1),
            );
        }

        foreach ($this->statistics() as $index => [$label, $valueLabel]) {
            $homePage->addStatistic(
                (new StatisticItem())
                    ->setLabel($label)
                    ->setValueLabel($valueLabel)
                    ->setSortOrder($index + 1),
            );
        }

        foreach ($this->workPhases() as $index => [$stepNumber, $label]) {
            $homePage->addWorkPhase(
                (new WorkPhaseItem())
                    ->setStepNumber($stepNumber)
                    ->setLabel($label)
                    ->setSortOrder($index + 1),
            );
        }

        foreach ($this->projects() as $index => [$categoryLabel, $title, $summary, $imagePath, $detailTitle, $detailContext, $detailIntervention, $detailStack, $detailOutcome, $detailFacts]) {
            $homePage->addProject(
                (new ProjectCard())
                    ->setCategoryLabel($categoryLabel)
                    ->setTitle($title)
                    ->setSummary($summary)
                    ->setImagePath($imagePath)
                    ->setDetailTitle($detailTitle)
                    ->setDetailContext($detailContext)
                    ->setDetailIntervention($detailIntervention)
                    ->setDetailStack($detailStack)
                    ->setDetailOutcome($detailOutcome)
                    ->setDetailFacts($detailFacts)
                    ->setLinkLabel("Voir l'étude de cas")
                    ->setProjectUrl('#')
                    ->setSortOrder($index + 1),
            );
        }

        return $homePage;
    }

    public function synchronizeManagedDefaults(HomePage $homePage): bool
    {
        $updated = false;

        if ('© Moncif Aissaoui. Développeur PHP senior freelance basé en France. Symfony, Laravel, API Platform, WordPress et applications métier.' === $homePage->getFooterCopyright()) {
            $homePage->setFooterCopyright('© Moncif Aissaoui · Développeur PHP freelance en France');
            $updated = true;
        }

        if ('Titre modifie depuis repro OK' === $homePage->getHeroTitle()) {
            $homePage->setHeroTitle('Moncif Aissaoui');
            $updated = true;
        }

        if ('/documents/moncif-aissaoui-cv-developpeur-senior-php-symfony-laravel-wordpress.pdf' === $homePage->getResumeDownloadPath()) {
            $homePage->setResumeDownloadPath('/documents/dossier-competences-moncif-aissaoui.pdf');
            $updated = true;
        }

        $managedTextUpdates = [
            'heroRole' => [
                'Développeur PHP senior',
                'Développeur PHP senior spécialisé Symfony, Laravel, API Platform et WordPress.',
            ],
            'heroLocation' => [
                'basé en France',
                "J’aide les entreprises à concevoir, reprendre et fiabiliser des applications web, des APIs et des back-offices utiles, avec une approche simple, solide et exploitable dans le temps.",
            ],
            'heroDescription' => [
                "Je conçois des applications web robustes, des APIs lisibles et des back-offices utiles. J'interviens aussi bien sur une création propre que sur la reprise d'un existant PHP devenu difficile à maintenir.",
                "J’interviens aussi bien sur une création propre que sur la reprise d’un existant devenu difficile à maintenir, avec un objectif clair : rendre le produit plus lisible, plus stable et plus facile à faire évoluer.",
            ],
            'heroPrimaryCtaLabel' => [
                'Discuter du projet',
                "Parler d’un besoin",
            ],
            'aboutTitle' => [
                "Je travaille surtout là où il faut remettre de la clarté, structurer proprement et livrer quelque chose qui reste exploitable dans le temps.",
                "Je travaille surtout là où il faut remettre de la clarté, stabiliser une base technique et livrer quelque chose qui reste exploitable après la mise en ligne.",
            ],
            'aboutContent' => [
                "J'interviens sur des projets Symfony, Laravel, API Platform et WordPress qui ont besoin d'une base backend solide, d'une API propre ou d'un back-office réellement utile. Je peux construire un projet dès le départ, mais aussi reprendre un existant, clarifier l'architecture, sécuriser les points sensibles et rendre le code plus lisible pour la suite. Quand il faut une interface autour, je m'appuie sur Twig, EasyAdmin, React, Vue.js ou jQuery sans complexifier inutilement la stack.",
                "J’interviens sur des projets Symfony, Laravel, API Platform et WordPress qui ont besoin d’un backend propre, d’une API lisible ou d’un back-office réellement utile pour les équipes. Mon rôle n’est pas seulement de produire du code, mais de rendre le produit plus clair, plus fiable et plus simple à faire évoluer.\n\nJe peux construire une base dès le départ, reprendre un existant PHP devenu fragile, remettre de l’ordre dans l’architecture, sécuriser les points sensibles et clarifier la logique métier. Quand une interface est nécessaire, j’utilise Twig, EasyAdmin, React, Vue.js ou jQuery avec une logique simple : servir le besoin sans complexifier inutilement la stack.",
            ],
            'testimonialIntro' => [
                "Des retours concrets sur la qualité du travail, la clarté technique et la manière de collaborer sur des projets réels.",
                "Des retours concrets sur la qualité du travail, la clarté technique, la fiabilité des livraisons et la manière de collaborer sur des projets réels.",
            ],
            'projectsIntro' => [
                "Quelques interventions représentatives autour des applications métier, APIs, outils d'administration et reprises d'existant.",
                "Des cas d’usage représentatifs des projets sur lesquels j’interviens : applications métier, APIs, outils d’administration, reprise d’existant et WordPress administrable, avec une logique simple : produire quelque chose d’utile, stable et maintenable.",
            ],
            'ctaDescription' => [
                "Je peux intervenir sur une application métier, une API, un back-office, un site WordPress administrable ou un existant PHP qui a besoin d'une base plus claire.",
                "Je peux intervenir sur une application métier, une API, un back-office, un site WordPress administrable ou un existant PHP qui a besoin d’une base plus claire, plus stable et plus simple à faire évoluer.",
            ],
            'ctaButtonLabel' => [
                'Parler du projet',
                "Parler d’un besoin",
            ],
        ];

        foreach ($managedTextUpdates as $field => [$currentValue, $newValue]) {
            $getter = 'get' . ucfirst($field);
            $setter = 'set' . ucfirst($field);

            if ($homePage->$getter() === $currentValue) {
                $homePage->$setter($newValue);
                $updated = true;
            }
        }

        $projects = $homePage->getProjects()->toArray();
        $defaultProjects = $this->projects();

        if (\count($projects) === \count($defaultProjects)) {
            foreach ($projects as $index => $project) {
                [$categoryLabel, $title, $summary, $imagePath, $detailTitle, $detailContext, $detailIntervention, $detailStack, $detailOutcome, $detailFacts] = $defaultProjects[$index];

                $managedProjectTitles = [
                    'Plateforme de gestion opérationnelle',
                    'Hub d’intégration API Platform',
                    'Site WordPress administrable',
                    'Tableau de pilotage opérationnel',
                    'Refonte backend progressive',
                    'Interface React reliée au métier',
                    'API métier lisible et stable',
                    'WordPress administrable proprement',
                    'Back-office de pilotage quotidien',
                    'Reprise backend sans grand rewrite',
                    'Interface React ciblée et utile',
                ];

                if (!\in_array($project->getTitle(), $managedProjectTitles, true)) {
                    continue;
                }

                if (\in_array((string) $project->getImagePath(), self::LEGACY_PROJECT_MEDIA, true)) {
                    $project
                        ->setCategoryLabel($categoryLabel)
                        ->setSummary($summary)
                        ->setImagePath($imagePath)
                        ->setLinkLabel("Voir l'étude de cas");

                    $updated = true;
                }

                if ($project->getCategoryLabel() !== $categoryLabel) {
                    $project->setCategoryLabel($categoryLabel);
                    $updated = true;
                }

                if ($project->getTitle() !== $title) {
                    $project->setTitle($title);
                    $updated = true;
                }

                if ($project->getSummary() !== $summary) {
                    $project->setSummary($summary);
                    $updated = true;
                }

                if ('' === trim($project->getDetailTitle())) {
                    $project->setDetailTitle($detailTitle);
                    $updated = true;
                }

                if ('' === trim($project->getDetailContext())) {
                    $project->setDetailContext($detailContext);
                    $updated = true;
                }

                if ('' === trim($project->getDetailIntervention())) {
                    $project->setDetailIntervention($detailIntervention);
                    $updated = true;
                }

                if ('' === trim($project->getDetailStack())) {
                    $project->setDetailStack($detailStack);
                    $updated = true;
                }

                if ('' === trim($project->getDetailOutcome())) {
                    $project->setDetailOutcome($detailOutcome);
                    $updated = true;
                }

                if ('' === trim($project->getDetailFacts())) {
                    $project->setDetailFacts($detailFacts);
                    $updated = true;
                }

                if ($project->getDetailTitle() !== '' && $project->getDetailTitle() !== $detailTitle && \in_array($project->getTitle(), $managedProjectTitles, true)) {
                    $project->setDetailTitle($detailTitle);
                    $updated = true;
                }

                if ($project->getDetailContext() !== '' && $project->getDetailContext() !== $detailContext && \in_array($project->getTitle(), $managedProjectTitles, true)) {
                    $project->setDetailContext($detailContext);
                    $updated = true;
                }

                if ($project->getDetailIntervention() !== '' && $project->getDetailIntervention() !== $detailIntervention && \in_array($project->getTitle(), $managedProjectTitles, true)) {
                    $project->setDetailIntervention($detailIntervention);
                    $updated = true;
                }

                if ($project->getDetailStack() !== '' && $project->getDetailStack() !== $detailStack && \in_array($project->getTitle(), $managedProjectTitles, true)) {
                    $project->setDetailStack($detailStack);
                    $updated = true;
                }

                if ($project->getDetailOutcome() !== '' && $project->getDetailOutcome() !== $detailOutcome && \in_array($project->getTitle(), $managedProjectTitles, true)) {
                    $project->setDetailOutcome($detailOutcome);
                    $updated = true;
                }

                if ($project->getDetailFacts() !== '' && $project->getDetailFacts() !== $detailFacts && \in_array($project->getTitle(), $managedProjectTitles, true)) {
                    $project->setDetailFacts($detailFacts);
                    $updated = true;
                }
            }
        }

        $updated = $this->synchronizeTimelineEntries($homePage) || $updated;
        $updated = $this->synchronizeSkills($homePage) || $updated;
        $updated = $this->synchronizeInterests($homePage) || $updated;
        $updated = $this->synchronizeStatistics($homePage) || $updated;
        $updated = $this->synchronizeWorkPhases($homePage) || $updated;

        foreach ($homePage->getSocialLinks() as $socialLink) {
            $url = $socialLink->getUrl();

            if (str_contains($url, 'x.com') && 'fa-brands fa-x-twitter' === $socialLink->getIconClass()) {
                $socialLink->setIconClass('fa-brands fa-twitter');
                $updated = true;
            }
        }

        return $updated;
    }

    private function synchronizeTimelineEntries(HomePage $homePage): bool
    {
        $updated = false;

        foreach ($homePage->getTimelineEntries() as $entry) {
            if ('Développeur web' === $entry->getTitle()) {
                $entry->setTitle('Développement web');
                $updated = true;
            }

            if ('Interventions sur des projets structurés qui demandent une base claire, une logique métier lisible et des livraisons exploitables.' === $entry->getDescription()) {
                $entry->setDescription('Interventions sur des projets métier, des APIs et des back-offices demandant une architecture claire, une logique métier lisible et des livraisons propres.');
                $updated = true;
            }

            if ('Delivery freelance et reprise d’existant' === $entry->getSubtitle()) {
                $entry->setSubtitle('Création, reprise et stabilisation');
                $updated = true;
            }

            if ('Reprise de projets existants, maintenance corrective, amélioration de la structure et création de sites WordPress administrables sans usine à plugins.' === $entry->getDescription()) {
                $entry->setDescription('Création, reprise et stabilisation de sites et d’interfaces administrables, avec une attention particulière portée à la clarté, à l’autonomie client et à la maintenabilité.');
                $updated = true;
            }
        }

        return $updated;
    }

    private function synchronizeSkills(HomePage $homePage): bool
    {
        $updated = false;

        foreach ($homePage->getSkills() as $skill) {
            if ('API Platform' === $skill->getLabel()) {
                $skill->setLabel('API Platform / APIs métier');
                $updated = true;
            }
        }

        return $updated;
    }

    private function synchronizeInterests(HomePage $homePage): bool
    {
        $updated = false;
        $mapping = [
            'Architecture web' => 'Architecture web utile',
            'Documentation utile' => 'Documentation exploitable',
            'UX fonctionnelle' => 'UX orientée usage réel',
            'Open source utile' => 'Open source pragmatique',
        ];

        foreach ($homePage->getInterests() as $interest) {
            $label = $interest->getLabel();

            if (isset($mapping[$label])) {
                $interest->setLabel($mapping[$label]);
                $updated = true;
            }
        }

        return $updated;
    }

    private function synchronizeStatistics(HomePage $homePage): bool
    {
        $updated = false;
        $mapping = [
            'Applications métier et backends PHP' => '37 interventions',
            'Back-offices et interfaces admin' => '24 réalisations',
            'Back-offices et interfaces d’administration' => '24 réalisations',
            'APIs et intégrations métier' => '19 cas traités',
            'Reprises d’existant backend' => '7 missions',
            'Audits et corrections ciblées' => '2 interventions récentes',
        ];
        $labelMapping = [
            'Back-offices et interfaces admin' => 'Back-offices et interfaces d’administration',
        ];

        foreach ($homePage->getStatistics() as $statistic) {
            $label = $statistic->getLabel();

            if (isset($labelMapping[$label])) {
                $statistic->setLabel($labelMapping[$label]);
                $updated = true;
                $label = $statistic->getLabel();
            }

            if (isset($mapping[$label])) {
                if ($statistic->getValueLabel() !== $mapping[$label]) {
                    $statistic->setValueLabel($mapping[$label]);
                    $updated = true;
                }
            }
        }

        return $updated;
    }

    private function synchronizeWorkPhases(HomePage $homePage): bool
    {
        $updated = false;
        $mapping = [
            'Découper simple et prioriser' => 'Découper simplement et prioriser',
            'Livrer par étapes courtes' => 'Livrer par étapes utiles',
            'Rendre le projet administrable' => 'Rendre le projet exploitable et administrable',
        ];

        foreach ($homePage->getWorkPhases() as $workPhase) {
            $label = $workPhase->getLabel();

            if (isset($mapping[$label])) {
                $workPhase->setLabel($mapping[$label]);
                $updated = true;
            }
        }

        foreach ($homePage->getWorkPhases()->toArray() as $workPhase) {
            if ('Rendre le projet exploitable et administrable' !== $workPhase->getLabel()) {
                continue;
            }

            $homePage->removeWorkPhase($workPhase);
            $updated = true;
        }

        foreach (array_values($homePage->getWorkPhases()->toArray()) as $index => $workPhase) {
            $expectedStep = $index + 1;

            if ($workPhase->getStepNumber() !== $expectedStep) {
                $workPhase->setStepNumber($expectedStep);
                $updated = true;
            }

            if ($workPhase->getSortOrder() !== $expectedStep) {
                $workPhase->setSortOrder($expectedStep);
                $updated = true;
            }
        }

        return $updated;
    }

    private function clearCollections(HomePage $homePage): void
    {
        foreach ($homePage->getSocialLinks()->toArray() as $socialLink) {
            $homePage->removeSocialLink($socialLink);
        }

        foreach ($homePage->getTestimonials()->toArray() as $testimonial) {
            $homePage->removeTestimonial($testimonial);
        }

        foreach ($homePage->getTimelineEntries()->toArray() as $timelineEntry) {
            $homePage->removeTimelineEntry($timelineEntry);
        }

        foreach ($homePage->getSkills()->toArray() as $skill) {
            $homePage->removeSkill($skill);
        }

        foreach ($homePage->getInterests()->toArray() as $interest) {
            $homePage->removeInterest($interest);
        }

        foreach ($homePage->getStatistics()->toArray() as $statistic) {
            $homePage->removeStatistic($statistic);
        }

        foreach ($homePage->getWorkPhases()->toArray() as $workPhase) {
            $homePage->removeWorkPhase($workPhase);
        }

        foreach ($homePage->getProjects()->toArray() as $project) {
            $homePage->removeProject($project);
        }
    }

    /**
     * @return list<array{string, string, string}>
     */
    private function socialLinks(): array
    {
        return [
            ['X', 'https://x.com/amoncif', 'fa-brands fa-twitter'],
            ['LinkedIn', 'https://www.linkedin.com/in/moncifaissaoui/', 'fa-brands fa-linkedin-in'],
            ['GitHub', 'https://github.com/amoncif', 'fa-brands fa-github'],
        ];
    }

    /**
     * @return list<array{string, string, string}>
     */
    private function testimonials(): array
    {
        return [
            [
                'Rémy AMSELLEM',
                'testimonial-1775225936-capture-d-ecran-2026-03-25-a-10-55-18.png',
                'Moncif est un collaborateur exceptionnel par sa compétence technique, sa générosité et sa capacité d’investissement dans les projets qui lui sont confiés.',
            ],
            [
                'Zakaria Jamai Mouhtadi',
                'testimonial-1775225936-capture-d-ecran-2026-03-25-a-10-55-48.png',
                'M. Aissaoui est créatif et passionné, et notre collaboration a été un réel plaisir. Je le recommande vivement.',
            ],
            [
                'Oussama Moursil',
                'testimonial-1775225936-capture-d-ecran-2026-03-25-a-10-56-11.png',
                'Toutes les collaborations avec Moncif se sont très bien passées. C’est un développeur web sérieux et passionné, qui produit un travail de grande qualité dans les délais prévus.',
            ],
            [
                'Faïçal FILALI',
                'testimonial-1775225936-capture-d-ecran-2026-03-25-a-10-55-28.png',
                'Moncif est un excellent professionnel, avec un potentiel énorme. Il est doté d’un bon sens critique et d’une bonne intuition qui lui permettent de prendre de bonnes décisions même dans les moments critiques.',
            ],
        ];
    }

    /**
     * @return list<array{TimelineGroup, string, string, string, string}>
     */
    private function timelineEntries(): array
    {
        return [
            [
                TimelineGroup::Education,
                'MIAGE',
                'École marocaine des sciences de l’ingénieur',
                '2008 - 2011',
                'Master en informatique orienté systèmes d’information, modélisation, bases de données et logique applicative.',
            ],
            [
                TimelineGroup::Education,
                'Développement web',
                'Institut supérieur de gestion et d’informatique',
                '2005 - 2007',
                'DUT orienté développement web, intégration, multimédia et premières bases solides sur les applications administrables.',
            ],
            [
                TimelineGroup::Experience,
                'Senior PHP / Symfony freelance',
                'Applications métier, APIs et back-offices',
                '2019 - aujourd’hui',
                'Interventions sur des projets métier, des APIs et des back-offices demandant une architecture claire, une logique métier lisible et des livraisons propres.',
            ],
            [
                TimelineGroup::Experience,
                'WordPress et interfaces d’administration',
                'Création, reprise et stabilisation',
                '2009 - 2019',
                'Création, reprise et stabilisation de sites et d’interfaces administrables, avec une attention particulière portée à la clarté, à l’autonomie client et à la maintenabilité.',
            ],
        ];
    }

    /**
     * @return list<array{string, int}>
     */
    private function skills(): array
    {
        return [
            ['PHP / Symfony', 95],
            ['Laravel', 88],
            ['API Platform / APIs métier', 90],
            ['WordPress / EasyAdmin', 82],
            ['React / Vue.js / Twig', 78],
        ];
    }

    /**
     * @return list<array{string, string}>
     */
    private function interests(): array
    {
        return [
            ['Architecture web utile', 'travel'],
            ['Qualité de code', 'writing'],
            ['Documentation exploitable', 'reading'],
            ['UX orientée usage réel', 'photography'],
            ['Open source pragmatique', 'volunteering'],
            ['Industrialisation simple', 'yoga'],
        ];
    }

    /**
     * @return list<array{string, string}>
     */
    private function statistics(): array
    {
        return [
            ['Applications métier et backends PHP', '37 interventions'],
            ['Back-offices et interfaces d’administration', '24 réalisations'],
            ['APIs et intégrations métier', '19 cas traités'],
            ['Sites WordPress administrables', '13 projets'],
            ['Reprises d’existant backend', '7 missions'],
            ['Audits et corrections ciblées', '2 interventions récentes'],
        ];
    }

    /**
     * @return list<array{int, string}>
     */
    private function workPhases(): array
    {
        return [
            [1, 'Comprendre le besoin réel'],
            [2, 'Découper simplement et prioriser'],
            [3, 'Poser une base technique claire'],
            [4, 'Livrer par étapes utiles'],
        ];
    }

    /**
     * @return list<array{string, string, string, string, string, string, string, string, string, string}>
     */
    private function projects(): array
    {
        return [
            [
                'Application métier Symfony',
                'Plateforme de gestion opérationnelle',
                "Application Symfony conçue pour centraliser des dossiers, des statuts et des actions métier dans un outil clair, exploitable au quotidien par les équipes.",
                'project-business-platform.jpg',
                'Plateforme métier pour centraliser le suivi opérationnel',
                "Cas représentatif anonymisé autour d’un outil interne utilisé chaque jour par plusieurs profils. Le besoin principal était de sortir d’un suivi éclaté entre mails, fichiers partagés et écrans dispersés.",
                "J’ai restructuré le backend Symfony, clarifié la modélisation des dossiers et des statuts, puis conçu un back-office plus lisible pour permettre à l’équipe de traiter, filtrer et suivre les actions sans dépendre d’un développeur à chaque évolution.",
                'Symfony, Twig, EasyAdmin, MySQL',
                "Le projet a gagné en lisibilité côté métier comme côté technique. Les flux sont mieux tracés, les actions sont plus simples à retrouver et la base reste exploitable pour les évolutions suivantes.",
                "Modélisation métier clarifiée\nÉcrans d’administration pensés pour un usage quotidien\nStatuts et filtres alignés sur le besoin réel\nBase backend plus simple à faire évoluer",
            ],
            [
                'API sur mesure',
                'API métier lisible et stable',
                "API conçue pour exposer des ressources lisibles, sécuriser les échanges et faire circuler les données proprement entre plusieurs outils métier.",
                'project-api-platform.jpg',
                "API Platform pour exposer et synchroniser des données métier",
                "Intervention typique sur un projet où plusieurs outils devaient partager des données sans contrat d’échange suffisamment clair. L’enjeu n’était pas seulement d’exposer des endpoints, mais de rendre les échanges stables, compréhensibles et durables.",
                "J’ai repris la structure API, clarifié les ressources exposées, sécurisé les accès et nettoyé les filtres, la pagination et les payloads afin de fournir au front et aux intégrations tierces des points d’entrée fiables.",
                'Symfony, API Platform, PostgreSQL, JWT',
                "L’API devient plus claire, plus simple à documenter et moins coûteuse à maintenir. Les intégrations sont plus prévisibles et les évolutions se font sans casser les consommateurs existants.",
                "Contrats d’API plus lisibles\nAuthentification et accès sécurisés\nFiltres et pagination alignés sur les vrais usages\nPayloads nettoyés pour les fronts et intégrations",
            ],
            [
                'WordPress professionnel',
                'WordPress administrable proprement',
                "Site WordPress structuré pour laisser la main au client sur le contenu tout en gardant une base saine, rapide et simple à faire évoluer.",
                'project-wordpress-admin.jpg',
                'WordPress administrable sans dépendre d’une usine à plugins',
                "Projet orienté contenu avec besoin d’autonomie côté client. L’objectif n’était pas d’empiler des extensions, mais d’avoir un site administrable propre, cohérent et assez simple pour durer.",
                "J’ai cadré les types de contenus, simplifié l’administration, organisé les gabarits et stabilisé les parties critiques pour éviter qu’une simple mise à jour de contenu ne fragilise tout le site.",
                'WordPress, thème sur mesure, Twig/templating, optimisation front',
                "Le client garde la main sur le quotidien, le site reste clair à éditer et la base technique n’est pas piégée par des dépendances fragiles ou des réglages obscurs.",
                "Arborescence de contenu clarifiée\nAdministration simplifiée pour les équipes non techniques\nBase plus stable pour les évolutions futures\nPerformance et structure frontend mieux tenues",
            ],
            [
                'Back-office métier',
                'Back-office de pilotage quotidien',
                "Back-office orienté usage quotidien, avec filtres, indicateurs et écrans pensés pour éviter les manipulations dispersées.",
                'project-admin-dashboard.jpg',
                'Back-office de pilotage conçu pour être utilisé tous les jours',
                "Cas d’usage orienté opérations avec besoin de visibilité sur des statuts, des volumes et des points de blocage. Le sujet principal était l’efficacité d’usage, pas la décoration de l’interface.",
                "J’ai retravaillé la structure des écrans, le découpage des informations utiles et la logique des filtres pour que l’équipe retrouve vite les bons éléments et agisse sans multiplier les détours.",
                'Symfony, EasyAdmin, jQuery, MySQL',
                "L’outil devient plus concret pour les utilisateurs finaux : moins de clics inutiles, moins de données noyées, plus de visibilité sur les actions à traiter.",
                "Filtres pensés pour le quotidien\nHiérarchie visuelle recentrée sur l’utile\nÉcrans d’administration cohérents entre eux\nMoins d’actions dispersées hors outil",
            ],
            [
                'Reprise d’existant PHP',
                'Reprise backend sans grand rewrite',
                "Reprise d’un existant PHP pour clarifier l’architecture, réduire la dette technique et stabiliser le projet sans repartir de zéro.",
                'project-legacy-refactor.jpg',
                "Refonte progressive d’un backend PHP déjà en production",
                "Intervention sur un existant devenu difficile à faire évoluer. L’objectif n’était pas un grand rewrite risqué, mais une reprise par étapes pour remettre de l’ordre sans bloquer le produit.",
                "J’ai isolé les points fragiles, extrait la logique qui débordait, clarifié les responsabilités des services et sécurisé les flux les plus sensibles avant d’attaquer les optimisations plus profondes.",
                'PHP, Symfony, MySQL, Docker',
                "La base devient moins anxiogène à maintenir. Les prochaines évolutions coûtent moins cher, les bugs sont plus faciles à localiser et l’équipe retrouve une meilleure lecture du projet.",
                "Approche incrémentale sans gel du produit\nServices et responsabilités clarifiés\nDette technique réduite sur les points critiques\nBase plus stable pour continuer à livrer",
            ],
            [
                'Interface connectée à une API',
                'Interface React ciblée et utile',
                "Interface légère branchée sur une API métier pour consulter, filtrer et manipuler des données sans complexifier toute l’application.",
                'project-react-interface.jpg',
                'Interface React ciblée sur un périmètre métier précis',
                "Projet où une interface plus réactive était utile sur un périmètre bien identifié, sans pour autant justifier une réécriture complète du front existant.",
                "J’ai branché une interface React sur une API métier propre, avec un découpage simple des composants, une gestion claire des états utiles et une attention particulière portée aux listes, filtres et détails de consultation.",
                'React, API Platform, Symfony, PostgreSQL',
                "L’équipe dispose d’une interface plus fluide sur les écrans qui en avaient vraiment besoin, sans complexifier tout le système ni casser les usages déjà en place.",
                "React utilisé sur un périmètre utile\nConnexion propre à l’API métier\nListes et filtres pensés pour la consultation réelle\nIntégration progressive sans refonte globale inutile",
            ],
        ];
    }
}
