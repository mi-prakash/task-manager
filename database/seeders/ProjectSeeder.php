<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $projects = [
            'Website Development',
            'Mobile Application',
            'Personal',
        ];

        foreach ($projects as $project) {
            Project::firstOrCreate([
                'name' => $project,
            ]);
        }
    }
}
