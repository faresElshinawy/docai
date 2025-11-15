<?php

namespace Database\Seeders;

use App\Enums\DocumentTemplateType;
use App\Models\DocumentTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DocumentTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        {
            foreach (DocumentTemplateType::cases() as $type) {
                $fileName = $type->value . '.txt';
                $filePath = "DocumentTemplates/{$fileName}";

                if (!Storage::disk('public')->exists($filePath)) {
                    $this->command->warn("File does not exist: {$filePath}");
                    continue;
                }

                $content = Storage::disk('public')->get($filePath);

                // Check if template already exists to avoid duplicates
                $existing = DocumentTemplate::where('document_type', $type->value)
                    ->isSystemTemplate()
                    ->first();

                if ($existing) {
                    $this->command->info("Template already exists: {$type->value}");
                    continue;
                }

                DocumentTemplate::create([
                    'name' => $type->formatted(),
                    'content' => $content,
                    'document_type' => $type->value,
                    'version' => '1.0',
                    'is_system_template' => 1
                ]);

                $this->command->info("Created system template: {$type->value}");
            }
        }
    }
}
