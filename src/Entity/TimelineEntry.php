<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\TimelineGroup;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class TimelineEntry
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(enumType: TimelineGroup::class)]
    private TimelineGroup $groupName = TimelineGroup::Education;

    #[ORM\Column(length: 255)]
    private string $title = '';

    #[ORM\Column(length: 255)]
    private string $subtitle = '';

    #[ORM\Column(length: 120)]
    private string $periodLabel = '';

    #[ORM\Column(type: 'text')]
    private string $description = '';

    #[ORM\Column]
    private int $sortOrder = 0;

    #[ORM\ManyToOne(inversedBy: 'timelineEntries')]
    #[ORM\JoinColumn(nullable: false)]
    private ?HomePage $homePage = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGroupName(): TimelineGroup
    {
        return $this->groupName;
    }

    public function setGroupName(TimelineGroup $groupName): self
    {
        $this->groupName = $groupName;

        return $this;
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

    public function getSubtitle(): string
    {
        return $this->subtitle;
    }

    public function setSubtitle(string $subtitle): self
    {
        $this->subtitle = $subtitle;

        return $this;
    }

    public function getPeriodLabel(): string
    {
        return $this->periodLabel;
    }

    public function setPeriodLabel(string $periodLabel): self
    {
        $this->periodLabel = $periodLabel;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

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
