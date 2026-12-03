<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $query = trim((string) $this->request->getGet('q'));
        $events = [
            [
                'name' => 'Workshop Design Produk Digital',
                'category' => 'Seminar dan Workshop',
                'category_key' => 'seminar-workshop',
                'date' => '18 Des 2026',
                'location' => 'Jakarta Selatan',
                'price' => 150000,
                'cover' => 'seminar',
                'icon' => 'fa-lightbulb',
                'popular' => true,
            ],
            [
                'name' => 'Konser Malam Minggu',
                'category' => 'Konser dan Pertunjukan',
                'category_key' => 'konser-pertunjukan',
                'date' => '21 Des 2026',
                'location' => 'Jakarta',
                'price' => 225000,
                'cover' => 'concert',
                'icon' => 'fa-music',
                'popular' => true,
            ],
            [
                'name' => 'Bootcamp Data untuk Pemula',
                'category' => 'Kegiatan Pendidikan',
                'category_key' => 'pendidikan',
                'date' => '10 Jan 2027',
                'location' => 'Bandung',
                'price' => 99000,
                'cover' => 'education',
                'icon' => 'fa-graduation-cap',
                'popular' => false,
            ],
            [
                'name' => 'Festival Kreatif Nusantara',
                'category' => 'Festival dan Pameran',
                'category_key' => 'festival-pameran',
                'date' => '17 Jan 2027',
                'location' => 'Yogyakarta',
                'price' => 75000,
                'cover' => 'festival',
                'icon' => 'fa-palette',
                'popular' => true,
            ],
            [
                'name' => 'Gathering Komunitas Lari',
                'category' => 'Kegiatan Komunitas',
                'category_key' => 'komunitas',
                'date' => '25 Jan 2027',
                'location' => 'Tangerang',
                'price' => 45000,
                'cover' => 'community',
                'icon' => 'fa-users',
                'popular' => false,
            ],
            [
                'name' => 'Seminar Karier Teknologi',
                'category' => 'Seminar dan Workshop',
                'category_key' => 'seminar-workshop',
                'date' => '31 Jan 2027',
                'location' => 'Surabaya',
                'price' => 125000,
                'cover' => 'career',
                'icon' => 'fa-laptop',
                'popular' => false,
            ],
        ];

        if ($query !== '') {
            $events = array_filter($events, static function (array $event) use ($query): bool {
                return stripos(implode(' ', [
                    $event['name'],
                    $event['category'],
                    $event['date'],
                    $event['location'],
                ]), $query) !== false;
            });
        }

        return view('home/index', [
            'events' => array_values($events),
            'query' => $query,
        ]);
    }
}
