<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class SettingsRecoverySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settingsFiles = collect(File::files(storage_path('app/public/settings')))
            ->map(fn ($file) => 'settings/' . $file->getFilename())
            ->sort()
            ->values();

        $carouselFiles = collect(File::files(storage_path('app/public/carousel')))
            ->map(fn ($file) => 'carousel/' . $file->getFilename())
            ->sort()
            ->values()
            ->all();

        Setting::updateOrCreate(
            ['key' => 'app_name'],
            ['value' => config('app.name', 'MatchaKu'), 'type' => 'string', 'label' => 'Nama Aplikasi', 'group' => 'general']
        );

        Setting::updateOrCreate(
            ['key' => 'app_logo'],
            ['value' => $settingsFiles->last(), 'type' => 'image', 'label' => 'Logo Aplikasi', 'group' => 'general']
        );

        Setting::updateOrCreate(
            ['key' => 'carousel_images'],
            ['value' => json_encode($carouselFiles), 'type' => 'json', 'label' => 'Carousel Images', 'group' => 'general']
        );
    }
}
