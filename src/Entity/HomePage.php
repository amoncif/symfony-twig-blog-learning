<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class HomePage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    private string $brandName = '';

    #[ORM\Column(length: 120)]
    private string $brandLine = '';

    #[ORM\Column(length: 255)]
    private string $brandLogoPath = '';

    #[ORM\Column(length: 120)]
    private string $heroGreeting = '';

    #[ORM\Column(length: 160)]
    private string $heroTitle = '';

    #[ORM\Column(length: 120)]
    private string $heroRole = '';

    #[ORM\Column(length: 120)]
    private string $heroLocation = '';

    #[ORM\Column(type: 'text')]
    private string $heroDescription = '';

    #[ORM\Column(length: 120)]
    private string $heroPrimaryCtaLabel = '';

    #[ORM\Column(length: 255)]
    private string $heroPrimaryCtaUrl = '';

    #[ORM\Column(length: 120)]
    private string $heroSecondaryCtaLabel = '';

    #[ORM\Column(length: 255)]
    private string $heroSecondaryCtaUrl = '';

    #[ORM\Column(length: 120)]
    private string $socialHeading = '';

    #[ORM\Column(length: 255)]
    private string $heroImageLightPath = '';

    #[ORM\Column(length: 255)]
    private string $heroImageDarkPath = '';

    #[ORM\Column(length: 255)]
    private string $aboutImagePath = '';

    #[ORM\Column(length: 255)]
    private string $aboutTitle = '';

    #[ORM\Column(type: 'text')]
    private string $aboutContent = '';

    #[ORM\Column(length: 255)]
    private string $aboutVideoUrl = '';

    #[ORM\Column(length: 120)]
    private string $resumeDownloadLabel = '';

    #[ORM\Column(length: 255)]
    private string $resumeDownloadPath = '';

    #[ORM\Column(length: 160)]
    private string $testimonialTitle = '';

    #[ORM\Column(type: 'text')]
    private string $testimonialIntro = '';

    #[ORM\Column(length: 120)]
    private string $educationTitle = '';

    #[ORM\Column(length: 120)]
    private string $experienceTitle = '';

    #[ORM\Column(length: 120)]
    private string $skillsTitle = '';

    #[ORM\Column(length: 120)]
    private string $interestsTitle = '';

    #[ORM\Column(length: 120)]
    private string $statisticsTitle = '';

    #[ORM\Column(length: 120)]
    private string $workPhasesTitle = '';

    #[ORM\Column(length: 120)]
    private string $projectsTitle = '';

    #[ORM\Column(type: 'text')]
    private string $projectsIntro = '';

    #[ORM\Column(length: 160)]
    private string $ctaTitle = '';

    #[ORM\Column(type: 'text')]
    private string $ctaDescription = '';

    #[ORM\Column(length: 120)]
    private string $ctaButtonLabel = '';

    #[ORM\Column(length: 255)]
    private string $ctaButtonUrl = '';

    #[ORM\Column(length: 255)]
    private string $footerCopyright = '';

    /**
     * @var Collection<int, SocialLink>
     */
    #[ORM\OneToMany(mappedBy: 'homePage', targetEntity: SocialLink::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['sortOrder' => 'ASC', 'id' => 'ASC'])]
    private Collection $socialLinks;

    /**
     * @var Collection<int, Testimonial>
     */
    #[ORM\OneToMany(mappedBy: 'homePage', targetEntity: Testimonial::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['sortOrder' => 'ASC', 'id' => 'ASC'])]
    private Collection $testimonials;

    /**
     * @var Collection<int, TimelineEntry>
     */
    #[ORM\OneToMany(mappedBy: 'homePage', targetEntity: TimelineEntry::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['sortOrder' => 'ASC', 'id' => 'ASC'])]
    private Collection $timelineEntries;

    /**
     * @var Collection<int, SkillItem>
     */
    #[ORM\OneToMany(mappedBy: 'homePage', targetEntity: SkillItem::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['sortOrder' => 'ASC', 'id' => 'ASC'])]
    private Collection $skills;

    /**
     * @var Collection<int, InterestItem>
     */
    #[ORM\OneToMany(mappedBy: 'homePage', targetEntity: InterestItem::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['sortOrder' => 'ASC', 'id' => 'ASC'])]
    private Collection $interests;

    /**
     * @var Collection<int, StatisticItem>
     */
    #[ORM\OneToMany(mappedBy: 'homePage', targetEntity: StatisticItem::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['sortOrder' => 'ASC', 'id' => 'ASC'])]
    private Collection $statistics;

    /**
     * @var Collection<int, WorkPhaseItem>
     */
    #[ORM\OneToMany(mappedBy: 'homePage', targetEntity: WorkPhaseItem::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['sortOrder' => 'ASC', 'id' => 'ASC'])]
    private Collection $workPhases;

    /**
     * @var Collection<int, ProjectCard>
     */
    #[ORM\OneToMany(mappedBy: 'homePage', targetEntity: ProjectCard::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['sortOrder' => 'ASC', 'id' => 'ASC'])]
    private Collection $projects;

    public function __construct()
    {
        $this->socialLinks = new ArrayCollection();
        $this->testimonials = new ArrayCollection();
        $this->timelineEntries = new ArrayCollection();
        $this->skills = new ArrayCollection();
        $this->interests = new ArrayCollection();
        $this->statistics = new ArrayCollection();
        $this->workPhases = new ArrayCollection();
        $this->projects = new ArrayCollection();
    }

    private function normalizeString(?string $value): string
    {
        return $value ?? '';
    }

    private function shouldKeepExistingValue(?string $value): bool
    {
        return null === $value || '' === trim($value);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBrandName(): string
    {
        return $this->brandName;
    }

    public function setBrandName(?string $brandName): self
    {
        $this->brandName = $this->normalizeString($brandName);

        return $this;
    }

    public function getBrandLine(): string
    {
        return $this->brandLine;
    }

    public function setBrandLine(?string $brandLine): self
    {
        $this->brandLine = $this->normalizeString($brandLine);

        return $this;
    }

    public function getBrandLogoPath(): ?string
    {
        return '' === $this->brandLogoPath ? null : $this->brandLogoPath;
    }

    public function setBrandLogoPath(?string $brandLogoPath): self
    {
        $this->brandLogoPath = $this->normalizeString($brandLogoPath);

        return $this;
    }

    public function getHeroGreeting(): string
    {
        return $this->heroGreeting;
    }

    public function setHeroGreeting(?string $heroGreeting): self
    {
        $this->heroGreeting = $this->normalizeString($heroGreeting);

        return $this;
    }

    public function getHeroTitle(): string
    {
        return $this->heroTitle;
    }

    public function setHeroTitle(?string $heroTitle): self
    {
        $this->heroTitle = $this->normalizeString($heroTitle);

        return $this;
    }

    public function getHeroRole(): string
    {
        return $this->heroRole;
    }

    public function setHeroRole(?string $heroRole): self
    {
        $this->heroRole = $this->normalizeString($heroRole);

        return $this;
    }

    public function getHeroLocation(): string
    {
        return $this->heroLocation;
    }

    public function setHeroLocation(?string $heroLocation): self
    {
        $this->heroLocation = $this->normalizeString($heroLocation);

        return $this;
    }

    public function getHeroDescription(): string
    {
        return $this->heroDescription;
    }

    public function setHeroDescription(?string $heroDescription): self
    {
        $this->heroDescription = $this->normalizeString($heroDescription);

        return $this;
    }

    public function getHeroPrimaryCtaLabel(): string
    {
        return $this->heroPrimaryCtaLabel;
    }

    public function setHeroPrimaryCtaLabel(?string $heroPrimaryCtaLabel): self
    {
        $this->heroPrimaryCtaLabel = $this->normalizeString($heroPrimaryCtaLabel);

        return $this;
    }

    public function getHeroPrimaryCtaUrl(): string
    {
        return $this->heroPrimaryCtaUrl;
    }

    public function setHeroPrimaryCtaUrl(?string $heroPrimaryCtaUrl): self
    {
        $this->heroPrimaryCtaUrl = $this->normalizeString($heroPrimaryCtaUrl);

        return $this;
    }

    public function getHeroSecondaryCtaLabel(): string
    {
        return $this->heroSecondaryCtaLabel;
    }

    public function setHeroSecondaryCtaLabel(?string $heroSecondaryCtaLabel): self
    {
        $this->heroSecondaryCtaLabel = $this->normalizeString($heroSecondaryCtaLabel);

        return $this;
    }

    public function getHeroSecondaryCtaUrl(): string
    {
        return $this->heroSecondaryCtaUrl;
    }

    public function setHeroSecondaryCtaUrl(?string $heroSecondaryCtaUrl): self
    {
        $this->heroSecondaryCtaUrl = $this->normalizeString($heroSecondaryCtaUrl);

        return $this;
    }

    public function getHeroImageLightPath(): ?string
    {
        return '' === $this->heroImageLightPath ? null : $this->heroImageLightPath;
    }

    public function setHeroImageLightPath(?string $heroImageLightPath): self
    {
        if ($this->shouldKeepExistingValue($heroImageLightPath)) {
            return $this;
        }

        $this->heroImageLightPath = $heroImageLightPath;

        return $this;
    }

    public function getSocialHeading(): string
    {
        return $this->socialHeading;
    }

    public function setSocialHeading(?string $socialHeading): self
    {
        $this->socialHeading = $this->normalizeString($socialHeading);

        return $this;
    }

    public function getHeroImageDarkPath(): ?string
    {
        return '' === $this->heroImageDarkPath ? null : $this->heroImageDarkPath;
    }

    public function setHeroImageDarkPath(?string $heroImageDarkPath): self
    {
        if ($this->shouldKeepExistingValue($heroImageDarkPath)) {
            return $this;
        }

        $this->heroImageDarkPath = $heroImageDarkPath;

        return $this;
    }

    public function getAboutImagePath(): ?string
    {
        return '' === $this->aboutImagePath ? null : $this->aboutImagePath;
    }

    public function setAboutImagePath(?string $aboutImagePath): self
    {
        if ($this->shouldKeepExistingValue($aboutImagePath)) {
            return $this;
        }

        $this->aboutImagePath = $aboutImagePath;

        return $this;
    }

    public function getAboutTitle(): string
    {
        return $this->aboutTitle;
    }

    public function setAboutTitle(?string $aboutTitle): self
    {
        $this->aboutTitle = $this->normalizeString($aboutTitle);

        return $this;
    }

    public function getAboutContent(): string
    {
        return $this->aboutContent;
    }

    public function setAboutContent(?string $aboutContent): self
    {
        $this->aboutContent = $this->normalizeString($aboutContent);

        return $this;
    }

    public function getAboutVideoUrl(): string
    {
        return $this->aboutVideoUrl;
    }

    public function setAboutVideoUrl(?string $aboutVideoUrl): self
    {
        if ($this->shouldKeepExistingValue($aboutVideoUrl)) {
            return $this;
        }

        $this->aboutVideoUrl = $aboutVideoUrl;

        return $this;
    }

    public function getResumeDownloadLabel(): string
    {
        return $this->resumeDownloadLabel;
    }

    public function setResumeDownloadLabel(?string $resumeDownloadLabel): self
    {
        $this->resumeDownloadLabel = $this->normalizeString($resumeDownloadLabel);

        return $this;
    }

    public function getResumeDownloadPath(): string
    {
        return $this->resumeDownloadPath;
    }

    public function setResumeDownloadPath(?string $resumeDownloadPath): self
    {
        if ($this->shouldKeepExistingValue($resumeDownloadPath)) {
            return $this;
        }

        $this->resumeDownloadPath = $resumeDownloadPath;

        return $this;
    }

    public function getTestimonialTitle(): string
    {
        return $this->testimonialTitle;
    }

    public function setTestimonialTitle(?string $testimonialTitle): self
    {
        $this->testimonialTitle = $this->normalizeString($testimonialTitle);

        return $this;
    }

    public function getTestimonialIntro(): string
    {
        return $this->testimonialIntro;
    }

    public function setTestimonialIntro(?string $testimonialIntro): self
    {
        $this->testimonialIntro = $this->normalizeString($testimonialIntro);

        return $this;
    }

    public function getEducationTitle(): string
    {
        return $this->educationTitle;
    }

    public function setEducationTitle(?string $educationTitle): self
    {
        $this->educationTitle = $this->normalizeString($educationTitle);

        return $this;
    }

    public function getExperienceTitle(): string
    {
        return $this->experienceTitle;
    }

    public function setExperienceTitle(?string $experienceTitle): self
    {
        $this->experienceTitle = $this->normalizeString($experienceTitle);

        return $this;
    }

    public function getSkillsTitle(): string
    {
        return $this->skillsTitle;
    }

    public function setSkillsTitle(?string $skillsTitle): self
    {
        $this->skillsTitle = $this->normalizeString($skillsTitle);

        return $this;
    }

    public function getInterestsTitle(): string
    {
        return $this->interestsTitle;
    }

    public function setInterestsTitle(?string $interestsTitle): self
    {
        $this->interestsTitle = $this->normalizeString($interestsTitle);

        return $this;
    }

    public function getStatisticsTitle(): string
    {
        return $this->statisticsTitle;
    }

    public function setStatisticsTitle(?string $statisticsTitle): self
    {
        $this->statisticsTitle = $this->normalizeString($statisticsTitle);

        return $this;
    }

    public function getWorkPhasesTitle(): string
    {
        return $this->workPhasesTitle;
    }

    public function setWorkPhasesTitle(?string $workPhasesTitle): self
    {
        $this->workPhasesTitle = $this->normalizeString($workPhasesTitle);

        return $this;
    }

    public function getProjectsTitle(): string
    {
        return $this->projectsTitle;
    }

    public function setProjectsTitle(?string $projectsTitle): self
    {
        $this->projectsTitle = $this->normalizeString($projectsTitle);

        return $this;
    }

    public function getProjectsIntro(): string
    {
        return $this->projectsIntro;
    }

    public function setProjectsIntro(?string $projectsIntro): self
    {
        $this->projectsIntro = $this->normalizeString($projectsIntro);

        return $this;
    }

    public function getCtaTitle(): string
    {
        return $this->ctaTitle;
    }

    public function setCtaTitle(?string $ctaTitle): self
    {
        $this->ctaTitle = $this->normalizeString($ctaTitle);

        return $this;
    }

    public function getCtaDescription(): string
    {
        return $this->ctaDescription;
    }

    public function setCtaDescription(?string $ctaDescription): self
    {
        $this->ctaDescription = $this->normalizeString($ctaDescription);

        return $this;
    }

    public function getCtaButtonLabel(): string
    {
        return $this->ctaButtonLabel;
    }

    public function setCtaButtonLabel(?string $ctaButtonLabel): self
    {
        $this->ctaButtonLabel = $this->normalizeString($ctaButtonLabel);

        return $this;
    }

    public function getCtaButtonUrl(): string
    {
        return $this->ctaButtonUrl;
    }

    public function setCtaButtonUrl(?string $ctaButtonUrl): self
    {
        $this->ctaButtonUrl = $this->normalizeString($ctaButtonUrl);

        return $this;
    }

    public function getFooterCopyright(): string
    {
        return $this->footerCopyright;
    }

    public function setFooterCopyright(?string $footerCopyright): self
    {
        $this->footerCopyright = $this->normalizeString($footerCopyright);

        return $this;
    }

    /**
     * @return Collection<int, SocialLink>
     */
    public function getSocialLinks(): Collection
    {
        return $this->socialLinks;
    }

    public function addSocialLink(SocialLink $socialLink): self
    {
        if (!$this->socialLinks->contains($socialLink)) {
            $this->socialLinks->add($socialLink);
            $socialLink->setHomePage($this);
        }

        return $this;
    }

    public function removeSocialLink(SocialLink $socialLink): self
    {
        if ($this->socialLinks->removeElement($socialLink)) {
            $socialLink->setHomePage(null);
        }

        return $this;
    }

    /**
     * @return Collection<int, Testimonial>
     */
    public function getTestimonials(): Collection
    {
        return $this->testimonials;
    }

    public function addTestimonial(Testimonial $testimonial): self
    {
        if (!$this->testimonials->contains($testimonial)) {
            $this->testimonials->add($testimonial);
            $testimonial->setHomePage($this);
        }

        return $this;
    }

    public function removeTestimonial(Testimonial $testimonial): self
    {
        if ($this->testimonials->removeElement($testimonial)) {
            $testimonial->setHomePage(null);
        }

        return $this;
    }

    /**
     * @return Collection<int, TimelineEntry>
     */
    public function getTimelineEntries(): Collection
    {
        return $this->timelineEntries;
    }

    public function addTimelineEntry(TimelineEntry $timelineEntry): self
    {
        if (!$this->timelineEntries->contains($timelineEntry)) {
            $this->timelineEntries->add($timelineEntry);
            $timelineEntry->setHomePage($this);
        }

        return $this;
    }

    public function removeTimelineEntry(TimelineEntry $timelineEntry): self
    {
        if ($this->timelineEntries->removeElement($timelineEntry)) {
            $timelineEntry->setHomePage(null);
        }

        return $this;
    }

    /**
     * @return Collection<int, SkillItem>
     */
    public function getSkills(): Collection
    {
        return $this->skills;
    }

    public function addSkill(SkillItem $skill): self
    {
        if (!$this->skills->contains($skill)) {
            $this->skills->add($skill);
            $skill->setHomePage($this);
        }

        return $this;
    }

    public function removeSkill(SkillItem $skill): self
    {
        if ($this->skills->removeElement($skill)) {
            $skill->setHomePage(null);
        }

        return $this;
    }

    /**
     * @return Collection<int, InterestItem>
     */
    public function getInterests(): Collection
    {
        return $this->interests;
    }

    public function addInterest(InterestItem $interest): self
    {
        if (!$this->interests->contains($interest)) {
            $this->interests->add($interest);
            $interest->setHomePage($this);
        }

        return $this;
    }

    public function removeInterest(InterestItem $interest): self
    {
        if ($this->interests->removeElement($interest)) {
            $interest->setHomePage(null);
        }

        return $this;
    }

    /**
     * @return Collection<int, StatisticItem>
     */
    public function getStatistics(): Collection
    {
        return $this->statistics;
    }

    public function addStatistic(StatisticItem $statistic): self
    {
        if (!$this->statistics->contains($statistic)) {
            $this->statistics->add($statistic);
            $statistic->setHomePage($this);
        }

        return $this;
    }

    public function removeStatistic(StatisticItem $statistic): self
    {
        if ($this->statistics->removeElement($statistic)) {
            $statistic->setHomePage(null);
        }

        return $this;
    }

    /**
     * @return Collection<int, WorkPhaseItem>
     */
    public function getWorkPhases(): Collection
    {
        return $this->workPhases;
    }

    public function addWorkPhase(WorkPhaseItem $workPhase): self
    {
        if (!$this->workPhases->contains($workPhase)) {
            $this->workPhases->add($workPhase);
            $workPhase->setHomePage($this);
        }

        return $this;
    }

    public function removeWorkPhase(WorkPhaseItem $workPhase): self
    {
        if ($this->workPhases->removeElement($workPhase)) {
            $workPhase->setHomePage(null);
        }

        return $this;
    }

    /**
     * @return Collection<int, ProjectCard>
     */
    public function getProjects(): Collection
    {
        return $this->projects;
    }

    public function addProject(ProjectCard $project): self
    {
        if (!$this->projects->contains($project)) {
            $this->projects->add($project);
            $project->setHomePage($this);
        }

        return $this;
    }

    public function removeProject(ProjectCard $project): self
    {
        if ($this->projects->removeElement($project)) {
            $project->setHomePage(null);
        }

        return $this;
    }

    public function __toString(): string
    {
        return $this->heroTitle;
    }
}
