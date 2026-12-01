<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Plainer, more accurate copy for the redesigned site (headings in sentence case, no "team" claims). */
return new class extends Migration
{
    private array $services = [
        'websites-ecommerce' => ['Websites and online stores', 'Company websites and online stores built in Laravel, with an admin panel you can update yourself.'],
        'mobile-apps' => ['Mobile apps', 'Android and iOS apps built in Flutter, for your customers or your own staff.'],
        'management-systems' => ['Business software', 'Custom systems for stock, billing, sales, clinics and schools, built around how your business already works.'],
        'care-maintenance' => ['Care and maintenance', 'Security updates, backups and small changes after launch, on a monthly plan.'],
    ];

    private array $packages = [
        'Starter Business Website' => 'Starter website',
        'Website + Admin Panel' => 'Website with admin panel',
        'E-commerce Store' => 'Online store',
        'Business Mobile App' => 'Business mobile app',
        'School & Coaching System' => 'School and coaching system',
        'Inventory & Billing' => 'Inventory and billing',
        'Care & Maintenance' => 'Care and maintenance plan',
    ];

    public function up(): void
    {
        foreach ($this->packages as $old => $new) {
            DB::table('pricing_packages')->where('name', $old)->update(['name' => $new, 'updated_at' => now()]);
        }

        foreach ($this->services as $slug => [$title, $summary]) {
            DB::table('services')->where('slug', $slug)->update(['title' => $title, 'summary' => $summary, 'updated_at' => now()]);
        }

        $row = DB::table('settings')->where('key', 'about')->first();
        if ($row) {
            $about = json_decode($row->value, true) ?: [];
            $about['mission'] = 'Software that a small business can afford, understand and keep using for years.';
            $about['story'] = [
                'Meghbyte is a software studio in Chattogram, Bangladesh. Megh is the Bangla word for cloud.',
                'It was started by Nazmul Hossain, who also runs a coaching centre and a stainless steel and aluminium business. He began writing software to fix problems in those businesses. The coaching centre management system on this site is used in his own classrooms.',
                'Because of that, we build for owners who are busy and not technical: screens your staff can learn quickly, a fixed price agreed in writing, and a working demo every week so you always know where the project stands. We work with clients in Bangladesh and abroad.',
            ];
            $about['values'] = [
                ['title' => 'Plain language', 'text' => 'We explain choices without jargon and write proposals you can read in five minutes.'],
                ['title' => 'No surprises', 'text' => 'A fixed price before work starts, a demo link every week, and we tell you early if something will be late.'],
                ['title' => 'Support after launch', 'text' => '30 days of free fixes, then an optional monthly plan for updates and backups.'],
            ];
            DB::table('settings')->where('key', 'about')->update(['value' => json_encode($about, JSON_UNESCAPED_UNICODE), 'updated_at' => now()]);
            Cache::forget('setting:about');
        }
    }

    public function down(): void
    {
        // Copy changes only; nothing to roll back structurally.
    }
};
