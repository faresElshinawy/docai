<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentTemplate extends Model
{
    /** @use HasFactory<\Database\Factories\DocumentTemplateFactory> */
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'name',
        'version',
        'content',
        'is_system_template',
        'reference_template_id',
        'author_id',
        'document_type'
    ];

    #[Scope]
    public function isSystemTemplate(Builder $query): void
    {
        $query->where('is_system_template', 1);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
