<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ValidationError',
    title: 'Validation Error',
    description: 'Bentuk respons 422 standar Laravel.',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'The name has already been taken.'),
        new OA\Property(
            property: 'errors',
            type: 'object',
            additionalProperties: new OA\AdditionalProperties(
                type: 'array',
                items: new OA\Items(type: 'string'),
            ),
            example: ['name' => ['The name has already been taken.']],
        ),
    ],
    type: 'object',
)]
final class ValidationErrorSchema
{
}
