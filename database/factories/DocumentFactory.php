<?php

namespace Database\Factories;

use App\Models\User;
use App\Enums\DocumentTemplateType;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = DocumentTemplateType::random();

        $fileName = $type->value . '.txt';
        $filePath = "DocumentTemplates/{$fileName}";

        $content = Storage::disk('public')->exists($filePath)
            ? Storage::disk('public')->get($filePath)
            : $this->faker->paragraph(4);

        return [
            'name' => $type->formatted(),
            'content' => $content,
            'author_id' => User::query()->inRandomOrder()->value('id'),
            'reference_template_id' => null,
        ];
    }
}
