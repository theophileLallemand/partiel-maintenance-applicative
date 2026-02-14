<?php
require_once __DIR__ . '/../Livre.php';

use PHPUnit\Framework\TestCase;

class LivreTest extends TestCase
{
    private Livre $livre;

    protected function setUp(): void
    {
        $this->livre = new Livre();
    }

    public function testRechercherParTitrePartiel(): void
    {
        $this->livre->ajouterLivre('Le Petit Prince', 'Saint-Exupéry', 1943);
        $this->livre->ajouterLivre('Le Prince', 'Auteur', 2000);

        $resultats = $this->livre->rechercherParTitre('prince');
        $this->assertCount(2, $resultats);
    }

    public function testRechercherParTitreExact(): void
    {
        $this->livre->ajouterLivre('Le Petit Prince', 'Saint-Exupéry', 1943);
        $this->livre->ajouterLivre('Le Prince', 'Auteur', 2000);

        $resultats = $this->livre->rechercherParTitre('Le Petit Prince', true);
        $this->assertCount(1, $resultats);
        $this->assertEquals('Le Petit Prince', $resultats[0]['titre']);
    }

    public function testRechercheInexistanteRetourneVide(): void
    {
        $this->livre->ajouterLivre('Titre1');
        $resultats = $this->livre->rechercherParTitre('introuvable');
        $this->assertSame([], $resultats);
    }

    public function testAjouterLivreTitreVide(): void
    {
        $this->livre->ajouterLivre('');
        $this->assertSame([''], $this->livre->getListe());
        $resultats = $this->livre->rechercherParTitre('');
        $this->assertCount(1, $resultats);
    }
}
