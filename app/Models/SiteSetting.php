<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'tagline',
        'hero_title',
        'hero_subtitle',
        'booking_url',
        'whatsapp_number',
        'instagram_handle',
        'address',
        'opening_hours',
        'gmaps_url',
        'gmaps_review_url',
        'meta_title',
        'meta_description',
        'histats_id',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'site_name' => 'Sewa HT Kediri Raya',
            'tagline' => 'Solusi Komunikasi Event, WO, Kampus & Security di Kediri',
            'hero_title' => 'Sewa HT & Intercom Kediri — Siap Pakai Mulai Rp 10.000/Hari',
            'hero_subtitle' => 'Dipercaya sejak 2023 di Kota & Kabupaten Kediri. Booking online real-time kurang dari 1 menit, gratis charger untuk sewa 2 hari atau lebih.',
            'booking_url' => 'https://sewahtkediriraya.com/booking',
            'whatsapp_number' => '62857846088410',
            'instagram_handle' => 'sewaht.kediriraya',
            'address' => 'Bujel Gg. Sampan No. 5, RT 02 RW 03, Kel. Bujel, Kec. Mojoroto, Kota Kediri, Jawa Timur',
            'opening_hours' => '07:30–12:00 & 14:30–21:00 WIB',
            'gmaps_url' => 'https://maps.app.goo.gl/BdXtWG9phviEEZTS8',
            'gmaps_review_url' => 'https://search.google.com/local/writereview?placeid=ChIJ00_JqhpXeC4RZ9l8kryLCuU',
            'meta_title' => 'Sewa HT Kediri Terpercaya | Sewa HT Kediri Raya & Intercom',
            'meta_description' => 'Sewa HT Kediri terpercaya melayani Kota & Kabupaten Kediri. Mulai Rp 10.000/hari, free charger sewa ≥ 2 hari, booking online cepat.',
            'histats_id' => '5070170',
        ]);
    }
}
