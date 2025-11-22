<?php

namespace App\Models;

use App\Interfaces\ProtoType;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class DocumentTemplate extends Model implements ProtoType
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

    public function referenceTemplate(): BelongsTo
    {
        return $this->belongsTo(self::class,'reference_template_id');
    }

    public function __clone(): void
    {
        $originalId = $this->id;

        $this->exists = false;
        $this->wasRecentlyCreated = false;
        $this->id = null;

        $this->version += 0.1;
        $this->author_id = Auth::id();
        $this->is_system_template = 0;
        $this->reference_template_id = $originalId;
    }
}
