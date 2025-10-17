<?php

namespace App\Entity;

use App\Repository\WeatherStationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WeatherStationRepository::class)]
class WeatherStation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2)]
    private ?string $elevation = null;

    #[ORM\ManyToOne(inversedBy: 'weatherStations')]
    private ?Location $city = null;

    /**
     * @var Collection<int, WeatherMeasurement>
     */
    #[ORM\OneToMany(targetEntity: WeatherMeasurement::class, mappedBy: 'station')]
    private Collection $weatherMeasurements;

    public function __construct()
    {
        $this->weatherMeasurements = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getElevation(): ?string
    {
        return $this->elevation;
    }

    public function setElevation(string $elevation): static
    {
        $this->elevation = $elevation;

        return $this;
    }

    public function getCity(): ?Location
    {
        return $this->city;
    }

    public function setCity(?Location $city): static
    {
        $this->city = $city;

        return $this;
    }

    /**
     * @return Collection<int, WeatherMeasurement>
     */
    public function getWeatherMeasurements(): Collection
    {
        return $this->weatherMeasurements;
    }

    public function addWeatherMeasurement(WeatherMeasurement $weatherMeasurement): static
    {
        if (!$this->weatherMeasurements->contains($weatherMeasurement)) {
            $this->weatherMeasurements->add($weatherMeasurement);
            $weatherMeasurement->setStation($this);
        }

        return $this;
    }

    public function removeWeatherMeasurement(WeatherMeasurement $weatherMeasurement): static
    {
        if ($this->weatherMeasurements->removeElement($weatherMeasurement)) {
            // set the owning side to null (unless already changed)
            if ($weatherMeasurement->getStation() === $this) {
                $weatherMeasurement->setStation(null);
            }
        }

        return $this;
    }
}
