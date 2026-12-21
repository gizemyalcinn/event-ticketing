<?php

namespace Database\Factories;

use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Venue>
 */
class VenueFactory extends Factory
{
    /** Demo venues: invented names in real Turkish cities and districts. */
    public const VENUES = [
        ['Sahne Kadıköy', 'İstanbul', 'Caferağa Mah., Kadıköy'],
        ['Liman Kültür Merkezi', 'İstanbul', 'Kemankeş Mah., Beyoğlu'],
        ['Boğaz Açıkhava', 'İstanbul', 'Harbiye Mah., Şişli'],
        ['Kale Konser Salonu', 'Ankara', 'Kızılay Mah., Çankaya'],
        ['Tunalı Sahne', 'Ankara', 'Kavaklıdere Mah., Çankaya'],
        ['Kordon Sahnesi', 'İzmir', 'Alsancak Mah., Konak'],
        ['Kültürpark Açıkhava', 'İzmir', 'Mimar Sinan Mah., Konak'],
        ['Odunpazarı Atölye', 'Eskişehir', 'Odunpazarı Mah., Odunpazarı'],
        ['Kaleiçi Avlu', 'Antalya', 'Barbaros Mah., Muratpaşa'],
        ['Nilüfer Sahne', 'Bursa', 'Ataevler Mah., Nilüfer'],
    ];

    public function definition(): array
    {
        [$name, $city, $address] = fake()->randomElement(self::VENUES);

        return [
            'name' => $name,
            'city' => $city,
            'address' => $address,
            'capacity' => fake()->randomElement([150, 300, 600, 1200, 2500, 5000]),
        ];
    }
}
