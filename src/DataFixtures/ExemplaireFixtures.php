<?php

namespace App\DataFixtures;

use App\Entity\Exemplaire;
use App\Entity\Utilisateur;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Exception;
use Faker\Factory;

class ExemplaireFixtures extends Fixture implements DependentFixtureInterface
{
    public const EXEMPLAIRE = 'exemplaire_';
    private const MIN_EXEMPLAIRES = 0;
    private const MAX_EXEMPLAIRES = 5;
    private const NB_EXEMPLAIRES_SALOME = 9;


    /**
     * @throws Exception
     */
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(5678);

        // salome en premier puis les 50 utilisateurs
        $proprietaires = [
            $this->getReference(AppFixtures::UTILISATRICE_ADMIN,
            Utilisateur::class),
        ];
        for ($i = 1; $i <= AppFixtures::NB_UTILISATEURS; $i++) {
            $proprietaires[] = $this->getReference(AppFixtures::UTILISATEUR . $i, Utilisateur::class);
        }

        $compteur = 1;

        foreach ($proprietaires as $indice => $proprietaire) {
            $nombre = $indice === 0
                ? self::NB_EXEMPLAIRES_SALOME
                : $faker->numberBetween(self::MIN_EXEMPLAIRES, self::MAX_EXEMPLAIRES);

            // randomElements sans doublon : un utilisateur n'a pas deux fois le même livre
            $livres = $faker->randomElements(LivresData::LIVRES, $nombre);

            foreach ($livres as $livre) {
                $exemplaire = $this->createExemplaire($livre, $proprietaire);
                $manager->persist($exemplaire);
                $this->addReference(self::EXEMPLAIRE . $compteur, $exemplaire);
                $compteur++;
            }
        }

        $manager->flush();
    }

    //permet de créer un exemplaire en indiquant toutes ses données et éviter de dupliquer du code

    /**
     * @throws Exception
     */
    private function createExemplaire(
        array $livre,
        Utilisateur $proprietaire
    ): Exemplaire
    {
        $exemplaire = new Exemplaire();
        $exemplaire->setTitre($livre['titre']);
        $exemplaire->setAuteur($livre['auteur']);
        $exemplaire->setMaisonEdition($livre['maisonEdition']);
        $exemplaire->setDateParution(new DateTimeImmutable($livre['dateParution']));
        $exemplaire->setIsbn($livre['isbn']);
        $exemplaire->setResume($livre['resume']);
        $exemplaire->setCouverture($livre['couverture'] ?? null);
        $exemplaire->setProprietaire($proprietaire);

        return $exemplaire;
    }

    public function getDependencies(): array
    {
        return [AppFixtures::class];
    }
}
