<?php

namespace Database\Seeders;

use App\Models\Partner;
use App\Models\Qualification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Placeholder References content for local previews only — NOT called from DatabaseSeeder.
 *
 *   php artisan db:seed --class=DemoReferencesSeeder
 *
 * Re-running replaces the previous demo rows. Qualification texts contain
 * "[to be provided]" markers: replace them with the client's real texts
 * from the admin panel (References → Qualifications).
 */
class DemoReferencesSeeder extends Seeder
{
    /** Client names taken from BECS's own project list; [name, logo colour or null]. */
    public const CLIENTS = [
        ['SCI Camila', '#2c5f5d'],
        ['Nouvelle Panada Plaste', '#b45309'],
        ['Pâtissière Tayba', '#9d174d'],
        ['Coumanchi Restaurant', null],
        ['OMP — O Millimeter Prix', '#1e3a8a'],
        ['Songon 914', null],
        ['Citadelle', null],
        ['Il Quattro', null],
        ['Private Client', null],
        ['Oceanfront Chalets', null],
    ];

    public const CONSULTANTS = [
        'Architecture Consultant',
        'Structural Engineering Consultant',
        'MEP Consultant',
        'Interior Design Consultant',
        'Project Management Consultant',
        'Geotechnical Consultant',
        'Landscape Consultant',
    ];

    /** [title, issuer, details, icon] */
    public const QUALIFICATIONS = [
        ['Commercial Registration', 'Commercial Register', "Registered engineering & contracting company.\nRegistration No. [to be provided] · Since [year]", 'fas fa-briefcase'],
        ['Registered Engineering Office', 'Order of Engineers & Architects', "Licensed to provide design and supervision services.\nMembership No. [to be provided]", 'fas fa-drafting-compass'],
        ['Contractor Classification', 'Ministry of Public Works', "Classified contractor for building works.\nCategory [to be provided] · Since [year]", 'fas fa-hard-hat'],
        ['Contractors Syndicate', 'Syndicate of Contractors', "Member contractor.\nMembership No. [to be provided]", 'fas fa-id-card'],
        ['Chamber of Commerce', 'Chamber of Commerce, Industry & Agriculture', "Registered member.\nMembership No. [to be provided]", 'fas fa-landmark'],
        ['Tax & VAT Registration', 'Ministry of Finance', "Tax No. [to be provided]\nVAT No. [to be provided]", 'fas fa-file-invoice'],
    ];

    public function run(): void
    {
        // Replace earlier demo rows; model events also remove the generated demo logos.
        Partner::where('type', 'client')->whereIn('name', array_column(self::CLIENTS, 0))->get()->each->delete();
        Partner::where('type', 'consultant')->whereIn('name', self::CONSULTANTS)->get()->each->delete();
        Qualification::whereIn('title', array_column(self::QUALIFICATIONS, 0))->get()->each->delete();

        foreach (self::CLIENTS as $i => [$name, $color]) {
            Partner::create([
                'type' => 'client',
                'name' => $name,
                'logo' => $color ? $this->sampleLogo($name, $color, $i) : null,
            ]);
        }

        foreach (self::CONSULTANTS as $name) {
            Partner::create(['type' => 'consultant', 'name' => $name]);
        }

        foreach (self::QUALIFICATIONS as [$title, $issuer, $description, $icon]) {
            Qualification::create(compact('title', 'issuer', 'description', 'icon'));
        }

        $this->command?->info(count(self::CLIENTS) . ' clients, ' . count(self::CONSULTANTS) . ' consultants, ' . count(self::QUALIFICATIONS) . ' qualifications seeded.');
    }

    /** A simple wordmark SVG so the preview shows how real logos look. */
    private function sampleLogo(string $name, string $color, int $i): string
    {
        $words   = preg_split('/\s+/', trim(preg_replace('/[^\p{L}\p{N} ]/u', '', $name)));
        $initial = mb_strtoupper(mb_substr($words[0], 0, 1));
        $label   = htmlspecialchars(mb_strtoupper(implode(' ', array_slice($words, 0, 2))));
        $shape   = $i % 2
            ? "<rect x='4' y='14' width='52' height='52' rx='12' fill='{$color}'/>"
            : "<circle cx='30' cy='40' r='27' fill='{$color}'/>";

        $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 300 80'>{$shape}"
             . "<text x='30' y='50' text-anchor='middle' font-family='Arial, sans-serif' font-size='28' font-weight='700' fill='#fff'>{$initial}</text>"
             . "<text x='70' y='50' font-family='Arial, sans-serif' font-size='22' font-weight='700' letter-spacing='1' fill='{$color}'>{$label}</text></svg>";

        $path = 'references/demo-logo-' . ($i + 1) . '.svg';
        Storage::disk('public')->put($path, $svg);

        return $path;
    }
}
