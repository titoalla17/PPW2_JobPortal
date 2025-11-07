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
        if (!Schema::hasTable('job_vacancies')) {
            Schema::create('job_vacancies', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description');
                $table->string('location');
                $table->string('company');
                $table->string('logo')->nullable();
                $table->integer('salary')->nullable();
                $table->string('jenis_pekerjaan')->default('Full-time');
                $table->timestamps();
            });
            return;
        }

        if (!Schema::hasColumn('job_vacancies', 'title')) {
            Schema::table('job_vacancies', function (Blueprint $table) {
                $table->string('title')->after('id');
            });
        }

        if (!Schema::hasColumn('job_vacancies', 'description')) {
            Schema::table('job_vacancies', function (Blueprint $table) {
                $table->text('description')->after('title');
            });
        }

        if (!Schema::hasColumn('job_vacancies', 'location')) {
            Schema::table('job_vacancies', function (Blueprint $table) {
                $table->string('location')->after('description');
            });
        }

        if (!Schema::hasColumn('job_vacancies', 'company')) {
            Schema::table('job_vacancies', function (Blueprint $table) {
                $table->string('company')->after('location');
            });
        }

        if (!Schema::hasColumn('job_vacancies', 'logo')) {
            Schema::table('job_vacancies', function (Blueprint $table) {
                $table->string('logo')->nullable()->after('company');
            });
        }

        if (!Schema::hasColumn('job_vacancies', 'salary')) {
            Schema::table('job_vacancies', function (Blueprint $table) {
                $table->integer('salary')->nullable()->after('logo');
            });
        }

        if (!Schema::hasColumn('job_vacancies', 'jenis_pekerjaan')) {
            Schema::table('job_vacancies', function (Blueprint $table) {
                $table->string('jenis_pekerjaan')->default('Full-time')->after('salary');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('job_vacancies')) {
            return;
        }

        Schema::table('job_vacancies', function (Blueprint $table) {
            if (Schema::hasColumn('job_vacancies', 'jenis_pekerjaan')) {
                $table->dropColumn('jenis_pekerjaan');
            }
            if (Schema::hasColumn('job_vacancies', 'salary')) {
                $table->dropColumn('salary');
            }
            if (Schema::hasColumn('job_vacancies', 'logo')) {
                $table->dropColumn('logo');
            }
            if (Schema::hasColumn('job_vacancies', 'company')) {
                $table->dropColumn('company');
            }
            if (Schema::hasColumn('job_vacancies', 'location')) {
                $table->dropColumn('location');
            }
            if (Schema::hasColumn('job_vacancies', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('job_vacancies', 'title')) {
                $table->dropColumn('title');
            }
        });
    }
};
