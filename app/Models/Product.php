<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $sku
 * @property string|null $description
 * @property string $category
 * @property string $price
 * @property int $stock
 * @property bool $is_active
 * @property float|null $relevance
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'sku', 'description', 'category', 'price', 'stock', 'is_active'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Search the catalog by name, SKU, category and description.
     *
     * MySQL uses the full-text index and ranks results by relevance. Other
     * drivers (and terms shorter than the full-text minimum token size) fall
     * back to a case-insensitive substring match so search still works.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $booleanTerm = $this->toBooleanTerm($term);

        if ($booleanTerm !== null && $this->supportsFullTextSearch($query)) {
            $match = 'MATCH(name, sku, description, category) AGAINST (? IN BOOLEAN MODE)';

            return $query
                ->select('products.*')
                ->selectRaw("{$match} as relevance", [$booleanTerm])
                ->whereRaw($match, [$booleanTerm])
                ->orderByDesc('relevance');
        }

        $needle = mb_strtolower($term);

        return $query->where(function (Builder $query) use ($needle): void {
            foreach (['name', 'sku', 'description', 'category'] as $column) {
                $query->orWhereRaw("instr(lower({$column}), ?) > 0", [$needle]);
            }
        });
    }

    /**
     * Determine whether the query's connection supports MySQL full-text search.
     *
     * @param  Builder<Product>  $query
     */
    private function supportsFullTextSearch(Builder $query): bool
    {
        return in_array($query->getConnection()->getDriverName(), ['mysql', 'mariadb'], true);
    }

    /**
     * Convert the search term into a safe boolean-mode query with prefix matching.
     */
    private function toBooleanTerm(string $term): ?string
    {
        $tokens = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($term), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $tokens = array_values(array_filter(
            $tokens,
            fn (string $token): bool => mb_strlen($token) >= 3,
        ));

        if ($tokens === []) {
            return null;
        }

        return implode(' ', array_map(fn (string $token): string => $token.'*', $tokens));
    }
}
