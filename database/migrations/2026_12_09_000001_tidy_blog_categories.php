<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 | Merges overlapping and misspelled blog categories (SEO audit, 9 Dec
 | 2026). Each one had its own filter URL with one or two posts, which
 | split the archive into thin, near-duplicate listing pages.
 |
 | The old names keep working: BlogController 301s each old ?category=
 | URL to the new one. The same map lives there; change both together.
 |
 | Data only, and safe to run twice. There is no down(): the old names were
 | mistakes, not choices worth restoring.
*/
return new class extends Migration
{
    public const MAP = [
        'Webssite Deveelopment' => 'Website Development',
        'Amazon VA Services'    => 'Amazon Virtual Assistant',
        'PPC'                   => 'Amazon PPC',
        'Amazon, E-commerce'    => 'Amazon',
    ];

    public function up(): void
    {
        foreach (self::MAP as $old => $new) {
            DB::table('blogs')->where('category', $old)->update(['category' => $new]);
        }
    }

    public function down(): void
    {
        //
    }
};
