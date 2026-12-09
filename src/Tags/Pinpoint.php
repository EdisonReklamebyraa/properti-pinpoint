<?php

namespace Properti\Pinpoint\Tags;

use Properti\Pinpoint\Fieldtypes\Pinpoint as PinpointFieldtype;
use Statamic\Assets\Asset;
use Statamic\Fields\Value;
use Statamic\Tags\Tags;

class Pinpoint extends Tags
{
    /**
     * {{ pinpoint :value="field_handle" }}
     *
     * Renders the image with its numbered pins. Each pin is a link that shows the
     * pin's heading and text on hover or focus. Override the markup by publishing
     * resources/views/vendor/pinpoint/pinpoint.blade.php in the site.
     */
    public function index(): string
    {
        $value = $this->params->get('value', $this->params->get('field'));
        $value = $value instanceof Value ? $value->value() : $value;

        if (! is_array($value)) {
            return '';
        }

        // Not augmented yet (e.g. passed straight from the stored data).
        if (! ($value['image'] ?? null) instanceof Asset) {
            $value = (new PinpointFieldtype)->augment($value);
        }

        if (! $value['image']) {
            return '';
        }

        return view('pinpoint::pinpoint', [
            'image' => $value['image'],
            'points' => $value['points'] ?? [],
        ])->render();
    }
}
