<?php

namespace App\CRM\Properties\Queries;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;

class AvailableForOperationsQuery
{
    private const PRIVILEGED_ROLES = ['admin', 'god', 'commercial_director'];

    public function apply(Builder $query, Authenticatable $user, array $filters): Builder
    {
    
        $query->where('is_active', true);

        // nos permite excluir propiedades con operaciones no cerradas
        $query->whereDoesntHave('operations', function (Builder $op) {
            $op->whereHas('status', function (Builder $status) {
                $status->where('is_closed', false);
            });
        });

        $this->applyOfficeAuthorization($query, $user, $filters);

        // filtro por tipo de propiedad
        if (!empty($filters['property_type_id'])) {
            $query->where('property_type_id', (int) $filters['property_type_id']);
        }

        $this->applyZone($query, $filters);
        $this->applyOperationAndPrice($query, $filters);
        $this->applySurface($query, $filters);
        $this->applySearch($query, $filters);
        
        return $query->orderByDesc('created_at');
    }

    private function applyOfficeAuthorization(Builder $query, Authenticatable $user, array $filters): void
    {
        $isPrivileged = in_array($user->role ?? null, self::PRIVILEGED_ROLES, true);

        // usuarios privilegiados pueden filtrar por cualquier oficina
        if ($isPrivileged) {
            if (!empty($filters['office_id'])) {
                $query->where('office_id', (int) $filters['office_id']);
            }
            return;
        }

        // Usuarios normales solo pueden ver su propia oficina
        if (isset($user->office_id)) {
            $query->where('office_id', (int) $user->office_id);
        }
    }

    // filtro por zonas
    private function applyZone(Builder $query, array $filters): void
    {
        if (empty($filters['zone_type']) || empty($filters['zone_id'])) {
            return;
        }

        $query->where('zone_type', (string) $filters['zone_type'])
              ->where('zone_id', (int) $filters['zone_id']);
    }

    private function applyOperationAndPrice(Builder $query, array $filters): void
    {
        $opType = $filters['operation_type'] ?? null;
        $min = $filters['min_price'] ?? null;
        $max = $filters['max_price'] ?? null;

        // Venta
        if ($opType === 'sale') {
            $query->where('is_sell', true)->whereNotNull('sell_price');
            $this->applyPriceRange($query, 'sell_price', $min, $max);
            return;
        }

        // Alquiler
        if ($opType === 'rent') {
            $query->where('is_rent', true)->whereNotNull('rental_price');
            $this->applyPriceRange($query, 'rental_price', $min, $max);
            return;
        }

        $query->where(function (Builder $q) {
            $q->where(function (Builder $s) {
                $s->where('is_sell', true)->whereNotNull('sell_price');
            })->orWhere(function (Builder $r) {
                $r->where('is_rent', true)->whereNotNull('rental_price');
            });
        });

        // Aplicar un rango de precios
        if ($min !== null || $max !== null) {
            $query->where(function (Builder $q) use ($min, $max) {
                $q->where(function (Builder $s) use ($min, $max) {
                    $s->where('is_sell', true)->whereNotNull('sell_price');
                    $this->applyPriceRange($s, 'sell_price', $min, $max);
                })->orWhere(function (Builder $r) use ($min, $max) {
                    $r->where('is_rent', true)->whereNotNull('rental_price');
                    $this->applyPriceRange($r, 'rental_price', $min, $max);
                });
            });
        }
    }

    private function applyPriceRange(Builder $query, string $column, mixed $min, mixed $max): void
    {
        if ($min !== null && $min !== '') {
            $query->where($column, '>=', (float) $min);
        }
        if ($max !== null && $max !== '') {
            $query->where($column, '<=', (float) $max);
        }
    }

    
    // Filtro por m2 
    private function applySurface(Builder $query, array $filters): void
    {
        if (!empty($filters['min_surface_m2'])) {
            $query->where('built_m2', '>=', (int) $filters['min_surface_m2']);
        }
        if (!empty($filters['max_surface_m2'])) {
            $query->where('built_m2', '<=', (int) $filters['max_surface_m2']);
        }
    }

    
    // filtro por titulo, calle o 
    private function applySearch(Builder $query, array $filters): void
    {
        if (empty($filters['search'])) {
            return;
        }

        $term = mb_strtolower(trim((string) $filters['search']));

        $query->where(function (Builder $q) use ($term) {
            $q->whereRaw('LOWER(title) LIKE ?', ["%{$term}%"])
              ->orWhereRaw('LOWER(street) LIKE ?', ["%{$term}%"])
              ->orWhereRaw('LOWER(intern_reference) LIKE ?', ["%{$term}%"]);
        });
    }
}
