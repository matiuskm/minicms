<?php

use App\Models\Setting;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Stored bodies carry the old blanket rel="nofollow"; running them through the sanitizer again keeps it on external links only. */
    public function up(): void
    {
        $clean = app(HtmlSanitizer::class);

        foreach (['posts', 'pages'] as $table) {
            DB::table($table)->where('body', 'like', '%nofollow%')->orderBy('id')->each(
                fn ($row) => DB::table($table)->where('id', $row->id)->update(['body' => $clean->clean((string) $row->body)])
            );
        }

        $sections = Setting::get('home_sections');
        if (is_array($sections)) {
            Setting::put(['home_sections' => array_map(
                fn ($s) => is_array($s) && isset($s['body']) ? [...$s, 'body' => $clean->clean((string) $s['body'])] : $s,
                $sections
            )]);
        }
    }

    public function down(): void {}
};
