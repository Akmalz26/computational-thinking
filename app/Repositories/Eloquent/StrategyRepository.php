<?php

namespace App\Repositories\Eloquent;

use App\Models\Strategy;
use App\Repositories\Contracts\StrategyRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class StrategyRepository implements StrategyRepositoryInterface
{
    public function all(): Collection
    {
        return Strategy::orderBy('kategori')->orderBy('tipe')->orderBy('urutan')->get();
    }

    public function find(int $id): ?Strategy
    {
        return Strategy::find($id);
    }

    public function getByCategoryAndType(string $category, string $type): Collection
    {
        return Strategy::where('kategori', $category)
            ->where('tipe', $type)
            ->orderBy('urutan')
            ->get();
    }

    public function getByCategory(string $category): Collection
    {
        return Strategy::where('kategori', $category)
            ->orderBy('tipe')
            ->orderBy('urutan')
            ->get();
    }
}
