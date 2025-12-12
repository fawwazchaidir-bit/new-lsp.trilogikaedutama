<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Support\Arr;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('seeders/backup/programs.json'));
        $programs = json_decode($json, true);

        foreach ($programs as $program) {
            $programData = Arr::only($program, [
                'title',
                'content',
                'image',
                'slug',
                'status',
                'harga',
                'harga_dp',
                'harga_diskon',
                'link',
                'rundown',
                // legacy category removed, will map to category_id
                'kurikulum',
                'setifikasi',
                'meta_title',
                'meta_description',
                'meta_keywords',
            ]);

            // Ensure defaults for new schema fields
            $programData['setifikasi'] = $programData['setifikasi'] ?? 'pelatihan';

            // Map legacy category string to a subcategory id if available
            $legacyCategory = $program['category'] ?? null;
            $categoryId = null;
            if ($legacyCategory) {
                // Try match by slug on child categories; fallback to parent Pelatihan berbasis Kompetensi
                $cat = \App\Models\Category::where('slug', str($legacyCategory)->slug())
                    ->orWhere(function($q) use ($legacyCategory) {
                        $q->whereNull('parent_id')->where('slug', str($legacyCategory)->slug());
                    })->first();
                if ($cat) {
                    // If it's a parent, keep null (subcategory selection optional); else set id
                    $categoryId = $cat->parent_id ? $cat->id : null;
                }
            }
            // Default to any existing subcategory under Pelatihan berbasis Kompetensi if found
            if (!$categoryId) {
                $parent = \App\Models\Category::where('slug', 'pelatihan-berbasis-kompetensi')->first();
                $firstChild = $parent ? $parent->children()->first() : null;
                $categoryId = $firstChild ? $firstChild->id : null;
            }
            $programData['category_id'] = $categoryId;

            $programModel = Program::create($programData);

            // Map legacy start/end dates into schedule records
            $programModel->schedules()->create([
                'registration_start' => $program['start_date'] ?? null,
                'registration_end' => $program['end_date'] ?? null,
                'event_start' => $program['start_date'] ?? null,
                'event_end' => $program['end_date'] ?? null,
                'quota' => isset($program['quota']) ? (int) $program['quota'] : 1,
                'status' => ($program['status'] ?? 'inactive') === 'active' ? 'open' : 'draft',
            ]);
        }
    }
}
