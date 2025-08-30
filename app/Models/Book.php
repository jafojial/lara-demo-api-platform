<?php

namespace App\Models;

use ApiPlatform\Laravel\Eloquent\Filter\OrderFilter;
use ApiPlatform\Laravel\Eloquent\Filter\PartialSearchFilter;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\QueryParameter;
use App\Http\Requests\BookFormRequest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Symfony\Component\Serializer\Attribute\Groups;

// #[ApiResource()]
#[ApiResource(
    rules: BookFormRequest::class,
    paginationItemsPerPage: 10,
    // Allow only Get operations
    // operations: [
    //     new GetCollection(),
    //     new Get(),
    // ],
)]
// Enable a PartialSearchFilter on the title property
// #[QueryParameter(key: 'title', filter: PartialSearchFilter::class)]
// Enable filters on every exposed property
#[QueryParameter(key: ':property', filter: PartialSearchFilter::class)]
#[QueryParameter(key: 'sort[:property]', filter: OrderFilter::class)]
// #[ApiResource(normalizationContext: ['groups' => ['book:read']])]
// #[Groups(['book:read'])] // Apply a group on every properties
// #[ApiProperty(serialize: new Groups(['book:read']), property: 'title')]
// #[ApiProperty(serialize: new Groups(['book:read']), property: 'description')]
// #[ApiProperty(serialize: new Groups(['book:read']), property: 'author')]
class Book extends Model
{

    use HasFactory;
    
    // public function author(): BelongsTo
    // {
    //     return $this->belongsTo(Author::class);
    // }
    
    // /**
    //  * The attributes that should be hidden (deny list).
    //  *
    //  * @var array
    //  */
    // protected $hidden = ['isbn'];

    /**
     * The attributes that should be visible (allow list).
     *
     * @var array
     */
    protected $visible = ['title', 'description'];
}
