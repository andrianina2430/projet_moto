# Conception de la base — Coopérative de livraison à moto

Image du schéma : `docs/schema.png`.

## Règles de gestion
1. Un livreur peut changer de moto d'un jour à l'autre, **jamais en cours de tournée** (ni en cours de journée dans l'application : une moto = un livreur par jour, un livreur = une moto par jour).
2. Une tournée = un ALLER (dépôt → zone) puis le RETOUR au dépôt ; elle commence et finit le même jour, `fin > debut`.
3. La distance d'une tournée est connue à l'avance, par couple (dépôt de départ, zone de livraison). `distances.km` = distance aller-retour ; elle est recopiée dans `tournees.km` à la saisie.
4. Bénéfice d'une tournée = `recette − carburant`.
5. Une moto en panne à une date donnée ne peut pas effectuer de tournée ce jour-là.
6. Taux de pannes mensuel = jours de panne du mois / 25 jours de travail × 100.
7. Versement du jour d'une moto = somme des recettes de la moto pour la journée. Salaire du livreur = 25 % du versement si versement ≥ versement minimum de la moto, 8 % sinon.
8. Pourcentages et versement minimum sont **historisés** (une ligne par changement, avec `date_application`) : pour un jour J on applique la valeur la plus récente dont `date_application ≤ J`.

## MCD (Mermaid)
```mermaid
erDiagram
  MOTO ||--o{ TOURNEE : effectue
  LIVREUR ||--o{ TOURNEE : conduit
  DEPOT ||--o{ DISTANCE : part_de
  ZONE ||--o{ DISTANCE : arrive_a
  DISTANCE ||--o{ TOURNEE : definit_km
  MOTO ||--o{ PANNE : subit
  MOTO ||--o{ VERSEMENT_MINIMUM : a
  PARAMETRE_SALAIRE {
    date date_application
    decimal taux_haut
    decimal taux_bas
  }
```

## MLD
- **motos** (<u>id</u>, immatriculation, modele)
- **livreurs** (<u>id</u>, nom, prenom)
- **depots** (<u>id</u>, nom)
- **zones** (<u>id</u>, nom)
- **distances** (<u>#depot_id, #zone_id</u>, km)
- **tournees** (<u>id</u>, #moto_id, #livreur_id, #depot_id, #zone_id, debut, fin, recette, carburant, km)
  — FK (depot_id, zone_id) → distances
- **pannes** (<u>id</u>, #moto_id, date_debut, date_fin)
- **versements_minimum** (<u>id</u>, #moto_id, montant, date_application)
- **parametres_salaire** (<u>id</u>, date_application, taux_haut, taux_bas)
