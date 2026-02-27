<?php

namespace App\Services\Store;

use App\Models\Product;
use Illuminate\Session\Store;
use InvalidArgumentException;
use RuntimeException;

class CartService
{
    public function __construct(private Store $session)
    {
    }

    public function items(): array
    {
        return $this->session->get($this->key(), []);
    }

    public function addByProductId(int $productId, int $quantity): void
    {
        $product = Product::query()->findOrFail($productId);

        $this->add($product, $quantity);
    }

    public function add(Product $product, int $quantity): void
    {
        $quantity = $this->normalizeQuantity($quantity);

        $items = $this->items();
        $id = (string) $product->getKey();

        $existing = isset($items[$id]) ? (int) $items[$id]['quantity'] : 0;
        $desired = $existing + $quantity;

        if ((int) $product->stock_quantity < $desired) {
            throw new RuntimeException('Requested quantity is not available in stock.');
        }

        if (isset($items[$id])) {
            $items[$id]['quantity'] += $quantity;
        } else {
            $items[$id] = [
                'product_id' => (int) $product->getKey(),
                'name' => (string) $product->name,
                'price' => (string) $product->price,
                'quantity' => $quantity,
            ];
        }

        $this->session->put($this->key(), $items);
    }

    public function update(int $productId, int $quantity): void
    {
        $quantity = $this->normalizeQuantity($quantity);

        $items = $this->items();
        $id = (string) $productId;

        if (!isset($items[$id])) {
            return;
        }

        $product = Product::query()->findOrFail($productId);

        if ((int) $product->stock_quantity < $quantity) {
            throw new RuntimeException('Requested quantity is not available in stock.');
        }

        $items[$id]['quantity'] = $quantity;

        $this->session->put($this->key(), $items);
    }

    public function remove(int $productId): void
    {
        $items = $this->items();
        $id = (string) $productId;

        unset($items[$id]);

        $this->session->put($this->key(), $items);
    }

    public function clear(): void
    {
        $this->session->forget($this->key());
    }

    public function total(): string
    {
        $total = '0.00';

        foreach ($this->items() as $item) {
            $line = bcmul((string) $item['price'], (string) $item['quantity'], 2);
            $total = bcadd($total, $line, 2);
        }

        return $total;
    }

    public function count(): int
    {
        $count = 0;

        foreach ($this->items() as $item) {
            $count += (int) $item['quantity'];
        }

        return $count;
    }

    private function key(): string
    {
        return 'cart.items';
    }

    private function normalizeQuantity(int $quantity): int
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least 1.');
        }

        return $quantity;
    }
}
