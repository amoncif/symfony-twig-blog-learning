<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class ProjectCard
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 160)]
    private string $title = '';

    #[ORM\Column(length: 120)]
    private string $categoryLabel = '';

    #[ORM\Column(type: 'text')]
    private string $summary = '';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imagePath = null;

    #[ORM\Column(length: 180, options: ['default' => ''])]
    private string $detailTitle = '';

    #[ORM\Column(type: 'text', options: ['default' => ''])]
    private string $detailContext = '';

    #[ORM\Column(type: 'text', options: ['default' => ''])]
    private string $detailIntervention = '';

    #[ORM\Column(length: 255, options: ['default' => ''])]
    private string $detailStack = '';

    #[ORM\Column(type: 'text', options: ['default' => ''])]
    private string $detailOutcome = '';

    #[ORM\Column(type: 'text', options: ['default' => ''])]
    private string $detailFacts = '';

    #[ORM\Column(length: 120)]
    private string $linkLabel = '';

    #[ORM\Column(length: 255)]
    private string $projectUrl = '';

    #[ORM\Column]
    private int $sortOrder = 0;

    #[ORM\ManyToOne(inversedBy: 'projects')]
    #[ORM\JoinColumn(nullable: false)]
    private ?HomePage $homePage = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getCategoryLabel(): string
    {
        return $this->categoryLabel;
    }

    public function setCategoryLabel(string $categoryLabel): self
    {
        $this->categoryLabel = $categoryLabel;

        return $this;
    }

    public function getSummary(): string
    {
        return $this->summary;
    }

    public function setSummary(string $summary): self
    {
        $this->summary = $summary;

        return $this;
    }

    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    public function setImagePath(?string $imagePath): self
    {
        $this->imagePath = $imagePath;

        return $this;
    }

    public function getDetailTitle(): string
    {
        return $this->detailTitle;
    }

    public function setDetailTitle(string $detailTitle): self
    {
        $this->detailTitle = $detailTitle;

        return $this;
    }

    public function getDetailContext(): string
    {
        return $this->detailContext;
    }

    public function setDetailContext(string $detailContext): self
    {
        $this->detailContext = $detailContext;

        return $this;
    }

    public function getDetailIntervention(): string
    {
        return $this->detailIntervention;
    }

    public function setDetailIntervention(string $detailIntervention): self
    {
        $this->detailIntervention = $detailIntervention;

        return $this;
    }

    public function getDetailStack(): string
    {
        return $this->detailStack;
    }

    public function setDetailStack(string $detailStack): self
    {
        $this->detailStack = $detailStack;

        return $this;
    }

    public function getDetailOutcome(): string
    {
        return $this->detailOutcome;
    }

    public function setDetailOutcome(string $detailOutcome): self
    {
        $this->detailOutcome = $detailOutcome;

        return $this;
    }

    public function getDetailFacts(): string
    {
        return $this->detailFacts;
    }

    public function setDetailFacts(string $detailFacts): self
    {
        $this->detailFacts = $detailFacts;

        return $this;
    }

    public function getLinkLabel(): string
    {
        return $this->linkLabel;
    }

    public function setLinkLabel(string $linkLabel): self
    {
        $this->linkLabel = $linkLabel;

        return $this;
    }

    public function getProjectUrl(): string
    {
        return $this->projectUrl;
    }

    public function setProjectUrl(string $projectUrl): self
    {
        $this->projectUrl = $projectUrl;

        return $this;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function setSortOrder(int $sortOrder): self
    {
        $this->sortOrder = $sortOrder;

        return $this;
    }

    public function getHomePage(): ?HomePage
    {
        return $this->homePage;
    }

    public function setHomePage(?HomePage $homePage): self
    {
        $this->homePage = $homePage;

        return $this;
    }
}
