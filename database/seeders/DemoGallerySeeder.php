<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

/**
 * Placeholder gallery images for local previews only — NOT called from DatabaseSeeder.
 *
 *   php artisan db:seed --class=DemoGallerySeeder
 *
 * Re-running replaces the previous demo rows. Remove them with:
 *   php artisan tinker --execute="App\Models\GalleryItem::whereIn('image', Database\Seeders\DemoGallerySeeder::images())->delete();"
 */
class DemoGallerySeeder extends Seeder
{
    private static function unsplash(string $id): string
    {
        return "https://images.unsplash.com/photo-{$id}?w=1600&auto=format&fit=crop&q=80";
    }

    /** [image, title, caption] */
    public static function items(): array
    {
        $u = fn (string $id) => static::unsplash($id);

        return [
            [$u('1504307651254-35680f356dfd'), 'Slab reinforcement', 'Rebar placement and MEP sleeves ahead of the concrete pour.'],
            [$u('1541888946425-d81bb19240f5'), 'Site inspection walk', 'Joint walkthrough with the client before slab casting.'],
            [$u('1531834685032-c34bf0d84c77'), 'Column cages', null],
            [$u('1589939705384-5185137a7f0f'), 'Timber works', 'Formwork preparation on site.'],
            [$u('1508450859948-4e04fabaa4ea'), 'Structural frame', null],
            [$u('1565008447742-97f6f38c985c'), null, null],
            [$u('1621905251189-08b45d6a269e'), 'Electrical first fix', null],
            [$u('1517581177682-a085bb7ffb15'), 'Renovation in progress', 'Strip-out and structural opening works.'],
            [$u('1600607687939-ce8a6c25118c'), 'Living area', 'Wall cladding, joinery, and lighting by our finishing team.'],
            [$u('1556911220-bff31c812dba'), 'Kitchen fit-out', null],
            [$u('1484154218962-a197022b5858'), 'Kitchen & dining', null],
            [$u('1497366216548-37526070297c'), 'Office corridor', null],
            [$u('1513694203232-719a280e022f'), null, null],
            [$u('1524230572899-a752b3835840'), 'Plaster archways', 'Smooth plaster finish on a vaulted passage.'],
            [$u('1503387762-592deb58ef4e'), 'Drawing review', null],
            ['/assets/svc_bim.png', 'BIM coordination', 'Clash detection in the federated model.'],
            ['/assets/hero_render.png', 'Concept render', null],
            ['/assets/svc_gis.png', 'GIS site analysis', null],
            [$u('1600585154340-be6161a56a0c'), 'Private villa', null],
            [$u('1487958449943-2429e8be8625'), null, null],
            [$u('1486406146926-c627a92ad1ab'), 'Glass façade', null],
            [$u('1572883454114-1cf0031ede2a'), null, null],
        ];
    }

    public static function images(): array
    {
        return array_column(static::items(), 0);
    }

    public function run(): void
    {
        // deleteQuietly: these are URLs / bundled assets, never uploaded files.
        GalleryItem::whereIn('image', static::images())->get()->each->deleteQuietly();

        foreach (static::items() as [$image, $title, $caption]) {
            GalleryItem::create(compact('image', 'title', 'caption'));
        }

        $this->command?->info(count(static::items()) . ' demo gallery images seeded.');
    }
}
