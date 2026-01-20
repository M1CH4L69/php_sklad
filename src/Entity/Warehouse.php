<?php

namespace App\Entity;

use App\Repository\WarehouseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WarehouseRepository::class)]
#[ORM\Table(name: 'warehouses')]
class Warehouse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 255)]
    private string $name;

    #[ORM\Column(type: Types::STRING, length: 500)]
    private string $address;

    #[ORM\Column(type: Types::INTEGER)]
    private int $capacity;

    #[ORM\Column(type: Types::BOOLEAN)]
    private bool $isActive;

    #[ORM\Column(type: Types::JSON)]
    private array $operatingHours = [];

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private \DateTimeInterface $establishedDate;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $monthlyRent = null;

    #[ORM\Column(type: Types::SIMPLE_ARRAY, nullable: true)]
    private ?array $warehouseManagers = [];

    public function __construct()
    {
        $this->isActive = true;
        $this->establishedDate = new \DateTime();
        $this->operatingHours = [
            'monday' => '08:00-18:00',
            'tuesday' => '08:00-18:00',
            'wednesday' => '08:00-18:00',
            'thursday' => '08:00-18:00',
            'friday' => '08:00-18:00',
            'saturday' => '09:00-14:00',
            'sunday' => 'closed'
        ];
        $this->warehouseManagers = [];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function setAddress(string $address): self
    {
        $this->address = $address;
        return $this;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function setCapacity(int $capacity): self
    {
        $this->capacity = $capacity;
        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;
        return $this;
    }

    public function getOperatingHours(): array
    {
        return $this->operatingHours;
    }

    public function setOperatingHours(array $operatingHours): self
    {
        $this->operatingHours = $operatingHours;
        return $this;
    }

    public function getOperatingHoursForDay(string $day): ?string
    {
        return $this->operatingHours[$day] ?? null;
    }

    public function setOperatingHoursForDay(string $day, string $hours): self
    {
        $this->operatingHours[$day] = $hours;
        return $this;
    }

    public function getEstablishedDate(): \DateTimeInterface
    {
        return $this->establishedDate;
    }

    public function setEstablishedDate(\DateTimeInterface $establishedDate): self
    {
        $this->establishedDate = $establishedDate;
        return $this;
    }

    public function getMonthlyRent(): ?string
    {
        return $this->monthlyRent;
    }

    public function setMonthlyRent(?string $monthlyRent): self
    {
        $this->monthlyRent = $monthlyRent;
        return $this;
    }

    public function getWarehouseManagers(): ?array
    {
        return $this->warehouseManagers;
    }

    public function setWarehouseManagers(?array $warehouseManagers): self
    {
        $this->warehouseManagers = $warehouseManagers;
        return $this;
    }

    public function addWarehouseManager(string $manager): self
    {
        if (!in_array($manager, $this->warehouseManagers ?? [])) {
            $this->warehouseManagers[] = $manager;
        }
        return $this;
    }

    public function removeWarehouseManager(string $manager): self
    {
        if (($key = array_search($manager, $this->warehouseManagers ?? [])) !== false) {
            unset($this->warehouseManagers[$key]);
            $this->warehouseManagers = array_values($this->warehouseManagers);
        }
        return $this;
    }
}
