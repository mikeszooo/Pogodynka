<?php

namespace App\Entity;

use App\Repository\LocationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LocationRepository::class)]
class Location
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $city = null;

    #[ORM\Column(length: 2)]
    private ?string $country = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 7)]
    private ?string $latitude = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 7)]
    private ?string $longitude = null;

    /**
     * @var Collection<int, WeatherStation>
     */
    #[ORM\OneToMany(targetEntity: WeatherStation::class, mappedBy: 'city')]
    private Collection $weatherStations;

    public function __construct()
    {
        $this->weatherStations = new ArrayCollection();
    }
    #[ORM\OneToMany(mappedBy: 'location', targetEntity: WeatherMeasurement::class)]
    private Collection $measurements;
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function getLatitude(): ?string
    {
        return $this->latitude;
    }

    public function setLatitude(string $latitude): static
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getLongitude(): ?string
    {
        return $this->longitude;
    }

    public function setLongitude(string $longitude): static
    {
        $this->longitude = $longitude;

        return $this;
    }

    /**
     * @return Collection<int, WeatherStation>
     */
    public function getWeatherStations(): Collection
    {
        return $this->weatherStations;
    }

    public function addWeatherStation(WeatherStation $weatherStation): static
    {
        if (!$this->weatherStations->contains($weatherStation)) {
            $this->weatherStations->add($weatherStation);
            $weatherStation->setCity($this);
        }

        return $this;
    }

    public function removeWeatherStation(WeatherStation $weatherStation): static
    {
        if ($this->weatherStations->removeElement($weatherStation)) {
            // set the owning side to null (unless already changed)
            if ($weatherStation->getCity() === $this) {
                $weatherStation->setCity(null);
            }
        }

        return $this;
    }
}
