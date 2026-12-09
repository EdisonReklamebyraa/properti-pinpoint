<?php

namespace Properti\Pinpoint\Fieldtypes;

use Statamic\Assets\Asset as AssetModel;
use Statamic\Facades\Asset;
use Statamic\Fields\Field;
use Statamic\Fields\Fieldtype;

/**
 * An image with numbered pins. Each pin has a position (percent of the image's
 * width and height), a heading and a short text.
 *
 * Stored as:
 *
 *   image: 'assets::path/to/image.jpg'
 *   points:
 *     - { x: 23.5, y: 69, heading: '...', text: '...' }
 *
 * Values saved by weareframework/pinpoint-image (`annotations` with the heading
 * under `data`) are read as well, and saved in the format above the next time
 * the entry is saved.
 */
class Pinpoint extends Fieldtype
{
    protected $icon = 'location-pin';

    protected $categories = ['media'];

    protected function configFieldItems(): array
    {
        return [
            'container' => [
                'display' => __('Container'),
                'instructions' => __('statamic::fieldtypes.assets.config.container'),
                'type' => 'asset_container',
                'max_items' => 1,
                'mode' => 'select',
                'default' => 'assets',
            ],
        ];
    }

    public function defaultValue()
    {
        return [
            'image' => null,
            'points' => [],
        ];
    }

    /**
     * Config and meta for the nested asset picker, built the way the publish form
     * builds them for blueprint fields.
     */
    public function preload()
    {
        $image = $this->normalize($this->field->value())['image'];
        $assets = $this->assetsField()->setValue($image ? [$image] : []);

        return [
            'assets' => [
                'config' => $assets->toPublishArray(),
                'meta' => $assets->fieldtype()->preload(),
            ],
        ];
    }

    public function preProcess($data)
    {
        $data = $this->normalize($data);

        return [
            'image' => $data['image'],
            'image_url' => $this->findAsset($data['image'])?->url(),
            'points' => $data['points'],
        ];
    }

    public function process($data)
    {
        $data = $this->normalize($data);

        return [
            'image' => $data['image'],
            'points' => collect($data['points'])->map(fn ($point) => array_filter([
                'x' => round($point['x'], 2),
                'y' => round($point['y'], 2),
                'heading' => $point['heading'],
                'text' => $point['text'],
            ], fn ($value) => $value !== null))->all(),
        ];
    }

    public function augment($data)
    {
        $data = $this->normalize($data);

        return [
            'image' => $this->findAsset($data['image']),
            'points' => collect($data['points'])->map(fn ($point, $index) => [
                ...$point,
                'number' => $index + 1,
            ])->all(),
        ];
    }

    /**
     * @return array{image: ?string, points: list<array{x: float, y: float, heading: ?string, text: ?string}>}
     */
    private function normalize($data): array
    {
        $data = is_array($data) ? $data : [];

        $image = $data['image'] ?? null;
        $image = is_array($image) ? ($image[0] ?? null) : $image;

        // weareframework/pinpoint-image kept the pins in `annotations`, with the heading under `data`.
        $points = $data['points'] ?? $data['annotations'] ?? [];

        return [
            'image' => $image ?: null,
            'points' => collect($points)->map(fn ($point) => [
                'x' => (float) ($point['x'] ?? 0),
                'y' => (float) ($point['y'] ?? 0),
                'heading' => $this->nullIfEmpty($point['heading'] ?? $point['data']['heading'] ?? null),
                'text' => $this->nullIfEmpty($point['text'] ?? null),
            ])->values()->all(),
        ];
    }

    private function nullIfEmpty($value): ?string
    {
        return is_string($value) && trim($value) !== '' ? $value : null;
    }

    private function findAsset(?string $id): ?AssetModel
    {
        if (! $id) {
            return null;
        }

        return Asset::find($id) ?? Asset::find($this->config('container', 'assets').'::'.$id);
    }

    private function assetsField(): Field
    {
        return new Field('image', [
            'type' => 'assets',
            'container' => $this->config('container', 'assets'),
            'max_files' => 1,
            'mode' => 'list',
            'allow_uploads' => true,
        ]);
    }
}
