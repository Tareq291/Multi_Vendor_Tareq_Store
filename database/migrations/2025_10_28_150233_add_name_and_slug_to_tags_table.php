<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameAndSlugToTagsTable extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('tags')) {
            // لو حتى جدول التاغز مش موجود، ننشئه مع الأعمدة الأساسية
            Schema::create('tags', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('slug')->nullable()->unique();
                $table->timestamps();
            });
            return;
        }

        // إذا الجدول موجود، نضيف الأعمدة إذا ما كانوا موجودين
        Schema::table('tags', function (Blueprint $table) {
            if (! Schema::hasColumn('tags', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (! Schema::hasColumn('tags', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('name');
            }
        });
    }

    public function down()
    {
        if (! Schema::hasTable('tags')) {
            return;
        }

        Schema::table('tags', function (Blueprint $table) {
            if (Schema::hasColumn('tags', 'slug')) {
                $table->dropColumn('slug');
            }
            if (Schema::hasColumn('tags', 'name')) {
                $table->dropColumn('name');
            }
        });
    }
}