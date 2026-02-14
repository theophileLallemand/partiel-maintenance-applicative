<?php

class Livre {

    public array $titres = [];
    public array $livres = [];

    // ajoute un titre à la liste
    public function set_TitreLivre(string $titre): void {
        $this->titres[] = $titre;
    }

    // ajoute un livre complet (titre obligatoire, auteur et année facultatifs)
    public function ajouterLivre(string $titre, ?string $auteur = null, ?int $annee = null): int {
        $id = count($this->livres);
        $this->livres[] = [
            'id' => $id,
            'titre' => $titre,
            'auteur' => $auteur,
            'annee' => $annee,
        ];
        // on peut aussi garder les titres séparés si besoin
        $this->set_TitreLivre($titre);
        return $id;
    }

    // retourne le tableau des titres
    public function getListe(): array {
        return $this->titres;
    }

    // retourne tous les livres complets
    public function getLivres(): array {
        return $this->livres;
    }

    // affiche les titres (une ligne par titre)
    public function liste(): void {
        foreach ($this->titres as $t) {
            echo $t . PHP_EOL;
        }
    }

    // recherche des livres par titre (exact ou partiel)
    public function rechercherParTitre(string $titre, bool $exact = false): array {
        $titreNorm = mb_strtolower($titre);
        $results = [];
        foreach ($this->livres as $livre) {
            $titreLivre = mb_strtolower((string)($livre['titre'] ?? ''));
            if ($exact) {
                if ($titreLivre === $titreNorm) {
                    $results[] = $livre;
                }
            } else {
                if ($titreNorm === '' || mb_strpos($titreLivre, $titreNorm) !== false) {
                    $results[] = $livre;
                }
            }
        }
        return $results;
    }
}


$l = new Livre();
$l->ajouterLivre('Le Petit Prince', 'Saint-Exupéry', 1943);
$l->ajouterLivre('Le Prince', 'Auteur', 2000);
print_r($l->rechercherParTitre('prince')); // deux résultats (partiel)
print_r($l->rechercherParTitre('Le Petit Prince', true)); // résultat exact