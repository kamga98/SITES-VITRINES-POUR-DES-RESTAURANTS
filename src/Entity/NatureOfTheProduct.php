<?php

namespace App\Entity;

use App\Repository\NatureOfTheProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NatureOfTheProductRepository::class)]
class NatureOfTheProduct
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
 
    #[ORM\Column(length: 255)]
    private ?string $description;

    #[ORM\OneToMany(mappedBy: 'nature_of_the_product', targetEntity: Product::class)]
    public Collection $products;


    public function __construct()
    {
        $this->products = new ArrayCollection();
    } 

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, Product>
     */
    public function getProducts(): Collection
    {
        return $this->products;
    }

    public function addProduct(Product $product): static
    {
        if (!$this->products->contains($product)) {
            $this->products->add($product);
            $product->setNatureOfTheProduct($this);
        }

        return $this;
    }

    public function removeProduct(Product $product): static
    {
        if ($this->products->removeElement($product)) {
            // set the owning side to null (unless already changed)
            if ($product->getNatureOfTheProduct() === $this) {
                $product->setNatureOfTheProduct(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        // Return a string property from your entity, like 'name' or 'title'
        return $this->name ?? ''; 
    }
     
}
