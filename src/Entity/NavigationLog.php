<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\NavigationLogRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NavigationLogRepository::class)]
#[ORM\Table(name: 'navigation_log')]
#[ORM\Index(columns: ['created_at'], name: 'idx_navigation_log_created_at')]
#[ORM\Index(columns: ['route_name'], name: 'idx_navigation_log_route_name')]
final class NavigationLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    private string $pageLabel = '';

    #[ORM\Column(length: 120)]
    private string $routeName = '';

    #[ORM\Column(length: 255)]
    private string $path = '';

    #[ORM\Column(length: 16)]
    private string $method = 'GET';

    #[ORM\Column(length: 32, nullable: true)]
    private ?string $deviceType = null;

    #[ORM\Column(length: 64, nullable: true)]
    private ?string $ipAddress = null;

    #[ORM\Column(length: 512, nullable: true)]
    private ?string $referrerUrl = null;

    #[ORM\Column(length: 512, nullable: true)]
    private ?string $userAgent = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPageLabel(): string
    {
        return $this->pageLabel;
    }

    public function setPageLabel(string $pageLabel): self
    {
        $this->pageLabel = trim($pageLabel);

        return $this;
    }

    public function getRouteName(): string
    {
        return $this->routeName;
    }

    public function setRouteName(string $routeName): self
    {
        $this->routeName = trim($routeName);

        return $this;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function setPath(string $path): self
    {
        $this->path = trim($path);

        return $this;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function setMethod(string $method): self
    {
        $this->method = strtoupper(trim($method));

        return $this;
    }

    public function getDeviceType(): ?string
    {
        return $this->deviceType;
    }

    public function setDeviceType(?string $deviceType): self
    {
        $deviceType = $deviceType !== null ? trim($deviceType) : null;
        $this->deviceType = $deviceType !== '' ? $deviceType : null;

        return $this;
    }

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function setIpAddress(?string $ipAddress): self
    {
        $this->ipAddress = $ipAddress;

        return $this;
    }

    public function getReferrerUrl(): ?string
    {
        return $this->referrerUrl;
    }

    public function setReferrerUrl(?string $referrerUrl): self
    {
        $referrerUrl = $referrerUrl !== null ? trim($referrerUrl) : null;
        $this->referrerUrl = $referrerUrl !== '' ? $referrerUrl : null;

        return $this;
    }

    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }

    public function setUserAgent(?string $userAgent): self
    {
        $userAgent = $userAgent !== null ? trim($userAgent) : null;
        $this->userAgent = $userAgent !== '' ? $userAgent : null;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
