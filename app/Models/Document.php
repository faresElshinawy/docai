<?php

namespace App\Models;

use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    /** @use HasFactory<\Database\Factories\DocumentFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'content',
        'author_id',
        'reference_template_id'
    ];

    public function setName(string $name)
    {
        $this->name = $name;
    }

    public function setContent(string $content)
    {
        $this->content = $content;
    }

    public function setReferenceTemplateId(string $referenceTemplateId)
    {
        $this->reference_template_id = $referenceTemplateId;
    }

    public static function factory()
    {
        return new DocumentFactory;
    }
}
