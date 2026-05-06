<?php

declare(strict_types=1);

namespace App\Twig\Components\Home;

use App\Entity\HomePage;
use App\Entity\TimelineEntry;
use App\Enum\TimelineGroup;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(name: 'Home:Resume')]
final class Resume
{
    public HomePage $page;

    /**
     * @return list<TimelineEntry>
     */
    public function getEducationEntries(): array
    {
        return array_values(array_filter(
            $this->page->getTimelineEntries()->toArray(),
            static fn (TimelineEntry $entry): bool => $entry->getGroupName() === TimelineGroup::Education,
        ));
    }

    /**
     * @return list<TimelineEntry>
     */
    public function getExperienceEntries(): array
    {
        return array_values(array_filter(
            $this->page->getTimelineEntries()->toArray(),
            static fn (TimelineEntry $entry): bool => $entry->getGroupName() === TimelineGroup::Experience,
        ));
    }
}
