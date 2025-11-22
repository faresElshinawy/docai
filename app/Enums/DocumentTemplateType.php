<?php

namespace App\Enums;

use App\Traits\EnumHelper;

enum DocumentTemplateType: string
{
    use EnumHelper;

    case API_DOCUMENTATION = 'api-documentation';
    case USER_GUIDE = 'user-guide';
    case TECHNICAL_SPEC = 'technical-specification';
    case CODE_DOCUMENTATION = 'code-documentation';
    case TUTORIAL = 'tutorial';
}
