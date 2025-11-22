<?php

namespace App\Interfaces;

use App\Models\Document;

class DocumentMemento
{
    private string $name;
    private string $content;
    private string $referenceTemplateId;

    public function __construct(private readonly Document $document)
    {
        $this->name = $document->name;
        $this->content = $document->content;
        $this->referenceTemplateId = $document->referenceTemplateId;
    }

    public function restore(): bool
    {
       return rescue(function () {
            $this->document->setName($this->name);
            $this->document->setContent($this->content);
            $this->document->setReferenceTemplateId($this->referenceTemplateId);
            $this->document->save();
            return true;
        },false);
    }
}
