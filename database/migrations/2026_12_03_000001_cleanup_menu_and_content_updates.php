<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('menu_items')) {
            DB::table('menu_items')
                ->where('location', 'header')
                ->where(function ($q) {
                    $q->where('label', 'Sustainability')
                      ->orWhere('url', '/sustainability');
                })
                ->delete();

            DB::table('menu_items')->where('location', 'header')->where('label', 'About')->update(['sort_order' => 4]);
            DB::table('menu_items')->where('location', 'header')->where('label', 'Contact')->update(['sort_order' => 5]);
        }

        if (Schema::hasTable('products')) {
            DB::table('products')->whereIn('sku', ['VB-DF-004', 'VB-CL-004'])->delete();
        }

        if (Schema::hasTable('settings')) {
            DB::table('settings')
                ->where('key', 'announcement_text')
                ->where('value', 'like', '%Showroom%')
                ->update([
                    'value' => 'AVILA CLASSIC TRADING INC. • New York Office & Bangladesh Manufacturing',
                ]);
        }

        if (Schema::hasTable('site_pages')) {
            DB::table('site_pages')
                ->where('slug', 'contact')
                ->update([
                    'banner_title' => 'Connect with US',
                    'meta_description' => 'Get in touch with Avila Classic Trading Inc. US corporate office in Jackson Heights, NY and manufacturing complex in Bangladesh. Inquire about wholesale and OEM/ODM supply.',
                    'content' => json_encode([
                        'intro' => 'Whether coordinating line reviews at our Jackson Heights office, reviewing technical prototypes, or placing wholesale replenishment orders, our team is at your disposal.',
                    ]),
                ]);
        }
    }

    public function down(): void
    {
        // Non-destructive data cleanup
    }
};
