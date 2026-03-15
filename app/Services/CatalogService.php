<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;

class CatalogService
{
    public function homeData(): array
    {
        return [
            'banners' => $this->resolveImageRows((new Banner())->active()),
            'featuredCategories' => $this->resolveImageRows((new Category())->featured()),
            'featuredProducts' => $this->resolveImageRows((new Product())->getFeatured()),
            'latestProducts' => $this->resolveImageRows((new Product())->getLatest()),
        ];
    }

    public function categoryData(): array
    {
        return $this->resolveImageRows((new Category())->allActive());
    }

    public function productListing(array $filters): array
    {
        $results = (new Product())->paginate($filters);
        $results['items'] = $this->resolveImageRows($results['items']);

        return [
            'filters' => [
                'keyword' => trim((string) ($filters['keyword'] ?? '')),
                'category' => trim((string) ($filters['category'] ?? '')),
                'sort' => trim((string) ($filters['sort'] ?? 'newest')),
                'page' => max(1, (int) ($filters['page'] ?? 1)),
            ],
            'categories' => $this->resolveImageRows((new Category())->allActive()),
            'results' => $results,
        ];
    }

    public function productDetail(string $slug): ?array
    {
        $productModel = new Product();
        $product = $productModel->findBySlug($slug);

        if ($product === null) {
            return null;
        }

        return [
            'product' => $this->resolveImageRow($product),
            'images' => $this->resolveImageRows($productModel->images((int) $product['id'])),
            'relatedProducts' => $this->resolveImageRows($productModel->related((int) $product['category_id'], (int) $product['id'])),
        ];
    }

    public function pageBySlug(string $slug): ?array
    {
        return (new Page())->findBySlug($slug);
    }

    private function resolveImageRows(array $rows): array
    {
        return array_map(fn (array $row): array => $this->resolveImageRow($row), $rows);
    }

    private function resolveImageRow(array $row): array
    {
        if (array_key_exists('image_url', $row)) {
            $row['image_url'] = \image_url((string) $row['image_url']);
        }

        return $row;
    }
}
