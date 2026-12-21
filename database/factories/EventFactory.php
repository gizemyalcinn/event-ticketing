<?php

namespace Database\Factories;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /** Demo titles and their categories; invented, not real events or artists. */
    public const TITLES = [
        'Gece Yarısı Caz Kulübü' => ['Konser'],
        'Kısa Hikâyeler: Doğaçlama Tiyatro' => ['Tiyatro'],
        'Seramik Atölyesi: İlk Kupa' => ['Workshop'],
        'Kış Koşusu 10K' => ['Spor'],
        'Ege Elektronik Gecesi' => ['Konser', 'Festival'],
        'Akustik Pazar Akşamı' => ['Konser'],
        'Veri ve Toplum Konferansı' => ['Konferans'],
        'Çocuklar İçin Ritim Atölyesi' => ['Workshop'],
        'Anadolu Ezgileri Konseri' => ['Konser'],
        'Stand-up: İlk Kez Sahnede' => ['Tiyatro'],
        'Oda Müziği Gecesi' => ['Konser'],
        'Fotoğraf Yürüyüşü' => ['Workshop'],
        'Kahve Demleme Atölyesi' => ['Workshop'],
        'Yeni Medya Festivali' => ['Festival', 'Konferans'],
        'Basketbol: Yıldızlar Maçı' => ['Spor'],
        'Kara Kutu: Fizik Tiyatrosu' => ['Tiyatro'],
        'Rock Klasikleri Gecesi' => ['Konser'],
        'Ön Yüz Geliştirme Buluşması' => ['Konferans'],
        'Ebru Atölyesi' => ['Workshop'],
        'Şiir ve Piyano' => ['Konser', 'Tiyatro'],
    ];

    public function definition(): array
    {
        // Evenings on the hour or half hour, in Turkish time, stored as UTC.
        $startsAt = Carbon::instance(fake()->dateTimeBetween('+1 day', '+5 weeks'))
            ->timezone('Europe/Istanbul')
            ->setTime(fake()->randomElement([10, 14, 19, 20, 21]), fake()->randomElement([0, 30]))
            ->utc();

        return [
            'user_id' => User::factory(),
            'venue_id' => Venue::factory(),
            'title' => fake()->randomElement(array_keys(self::TITLES)),
            'description' => fake()->paragraph(),
            'cover_image' => null,
            'starts_at' => $startsAt,
            'ends_at' => fn (array $attributes) => Carbon::instance($attributes['starts_at'])->addHours(fake()->randomElement([2, 3])),
            'status' => EventStatus::Published,
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => EventStatus::Draft]);
    }

    public function past(): static
    {
        return $this->state(function () {
            $startsAt = Carbon::instance(fake()->dateTimeBetween('-6 weeks', '-2 days'));

            return ['starts_at' => $startsAt, 'ends_at' => $startsAt->copy()->addHours(2)];
        });
    }
}
