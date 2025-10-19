<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('url_rewrites', function (Blueprint $table) {
            if (! Schema::hasIndex('url_rewrites', 'url_rewrites_et_rp_lc_idx')) {
                $table->index(
                    ['entity_type', 'request_path', 'locale'],
                    'url_rewrites_et_rp_lc_idx'
                );
            }
        });

        Schema::table('visits', function (Blueprint $table) {
            // Build index on existing columns. Some installs may not have channel_id.
            $columns = ['ip', 'method', 'visitor_id', 'visitor_type', 'created_at'];

            $hasChannelId = Schema::hasColumn('visits', 'channel_id');

            if ($hasChannelId) {
                array_unshift($columns, 'channel_id');
            }

            $indexName = $hasChannelId
                ? 'visits_cid_ip_m_vid_vt_ca_idx'
                : 'visits_ip_m_vid_vt_ca_idx';

            if (! Schema::hasIndex('visits', $indexName)) {
                $table->index($columns, $indexName);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('url_rewrites', function (Blueprint $table) {
            if (Schema::hasIndex('url_rewrites', 'url_rewrites_et_rp_lc_idx')) {
                $table->dropIndex('url_rewrites_et_rp_lc_idx');
            }
        });

        Schema::table('visits', function (Blueprint $table) {
            if (Schema::hasIndex('visits', 'visits_cid_ip_m_vid_vt_ca_idx')) {
                $table->dropIndex('visits_cid_ip_m_vid_vt_ca_idx');
            }

            if (Schema::hasIndex('visits', 'visits_ip_m_vid_vt_ca_idx')) {
                $table->dropIndex('visits_ip_m_vid_vt_ca_idx');
            }
        });
    }
};
