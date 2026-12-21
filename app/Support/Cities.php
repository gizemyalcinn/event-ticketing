<?php

namespace App\Support;

use App\Models\Venue;

/**
 * Turkey's 81 provinces, for the city filter on the event list.
 */
class Cities
{
    /** In Turkish alphabetical order (Ç after C, I before İ, Ş after S), so no collation is needed. */
    public const PROVINCES = [
        'Adana', 'Adıyaman', 'Afyonkarahisar', 'Ağrı', 'Aksaray', 'Amasya', 'Ankara', 'Antalya',
        'Ardahan', 'Artvin', 'Aydın', 'Balıkesir', 'Bartın', 'Batman', 'Bayburt', 'Bilecik',
        'Bingöl', 'Bitlis', 'Bolu', 'Burdur', 'Bursa', 'Çanakkale', 'Çankırı', 'Çorum', 'Denizli',
        'Diyarbakır', 'Düzce', 'Edirne', 'Elazığ', 'Erzincan', 'Erzurum', 'Eskişehir', 'Gaziantep',
        'Giresun', 'Gümüşhane', 'Hakkari', 'Hatay', 'Iğdır', 'Isparta', 'İstanbul', 'İzmir',
        'Kahramanmaraş', 'Karabük', 'Karaman', 'Kars', 'Kastamonu', 'Kayseri', 'Kırıkkale',
        'Kırklareli', 'Kırşehir', 'Kilis', 'Kocaeli', 'Konya', 'Kütahya', 'Malatya', 'Manisa',
        'Mardin', 'Mersin', 'Muğla', 'Muş', 'Nevşehir', 'Niğde', 'Ordu', 'Osmaniye', 'Rize',
        'Sakarya', 'Samsun', 'Siirt', 'Sinop', 'Sivas', 'Şanlıurfa', 'Şırnak', 'Tekirdağ', 'Tokat',
        'Trabzon', 'Tunceli', 'Uşak', 'Van', 'Yalova', 'Yozgat', 'Zonguldak',
    ];

    /**
     * Every province, then any venue city outside the list (a district typed as the city,
     * say), so no venue's events become unreachable from the filter.
     *
     * @return list<string>
     */
    public static function forFilter(): array
    {
        $others = Venue::query()
            ->whereNotIn('city', self::PROVINCES)
            ->distinct()
            ->orderBy('city')
            ->pluck('city')
            ->all();

        return [...self::PROVINCES, ...$others];
    }
}
