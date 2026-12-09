# properti/pinpoint

A Statamic 6 fieldtype (`pinpoint`) and tag for an image with numbered pins.
Each pin has a position, a heading and a short text. In the CP, click the
image to add a pin and drag a pin to move it.

Stored as:

```yaml
image: 'assets::interior.jpg'
points:
  - { x: 23.5, y: 69, heading: 'Kitchen', text: 'Oak, from floor to ceiling.' }
```

`x` and `y` are percentages of the image's width and height. Values saved by
`weareframework/pinpoint-image` (pins in `annotations`, heading under `data`)
are read too, and saved in this format the next time the entry is saved.

## Front end

```antlers
{{ pinpoint :value="field_handle" }}
```

renders `<section class="pinpoint-image">` with the image and a link per pin
that shows its heading and text on hover or focus, with the same markup and
base styles as `weareframework/pinpoint-image`. To change the markup, copy
`resources/views/pinpoint.blade.php` to the site's
`resources/views/vendor/pinpoint/pinpoint.blade.php`.

## Development

The built CP script in `resources/dist` is committed, so sites need no build
step. After changing anything in `resources/js`:

```sh
composer install   # provides vendor/statamic/cms for the @statamic/cms imports
npm install
npm run build
```

Commit `resources/dist` with the change, then tag a release.
