<?php

namespace Database\Factories;

use App\Models\Creature;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;
/**
 * @extends Factory<Creature>
 */
class CreatureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom'=>fake()->unique()->randomElement(['Ferover','Wafée','Luminy','Silfy','Ultimatron','Nocturia','Lignis','Wyren','Freezy','Lioart','Hygarie','Monlibri','Cataschat','Ethernia','Cielue']),
            'type'=>fake()->randomElement(Creature::TYPES),
            'points_de_vie'=>fake()->numberBetween(20, 300),
            'attaque'=>fake()->numberBetween(5, 120),
            'description'=>fake()->randomElement([
                "Une créature féroce au pelage rougeoyant, connue pour sa puissance et son tempérament combatif.",
                "Une petite créature adorable et gourmande, toujours prête à partager sa bonne humeur.",
                "Une créature lumineuse qui brille dans l’obscurité et utilise son énergie pour éclairer son chemin.",
                "Une créature légère et agile, capable de se déplacer silencieusement comme une brise.",
                "Une créature mécanique surpuissante, dotée d’une armure résistante et d’une énergie impressionnante.",
                "Une mystérieuse créature nocturne qui se fond dans les ombres et préfère vivre sous la lumière de la lune.",
                "Une créature liée à la nature et au feu, capable de faire pousser des plantes tout en maîtrisant les flammes.",
                "Une créature draconique majestueuse qui domine les cieux grâce à ses grandes ailes et sa force redoutable.",
                "Une créature glaciale et joueuse capable de créer de la glace autour d’elle en un instant.",
                "Une créature ressemblant à un lion, courageuse et fière, qui protège farouchement son territoire.",
                "Une créature imposante et résistante, connue pour sa force physique et son incroyable endurance.",
                "Une créature mystérieuse et intelligente qui adore collectionner les livres et les connaissances oubliées.",
                "Une créature féline espiègle qui provoque souvent des catastrophes malgré ses airs innocents.",
                "Une créature éthérée et mystérieuse qui semble pouvoir traverser les frontières entre le monde réel et le monde des esprits.",
                "Une créature paisible et aérienne qui se déplace dans les nuages et semble toujours proche du ciel.",
                 ]),
        ];
    }
}
