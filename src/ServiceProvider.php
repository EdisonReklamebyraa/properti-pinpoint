<?php

namespace Properti\Pinpoint;

use Properti\Pinpoint\Fieldtypes\Pinpoint as PinpointFieldtype;
use Properti\Pinpoint\Tags\Pinpoint as PinpointTag;
use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    protected $fieldtypes = [
        PinpointFieldtype::class,
    ];

    protected $tags = [
        PinpointTag::class,
    ];

    protected $viewNamespace = 'pinpoint';

    protected $vite = [
        'input' => [
            'resources/js/cp.js',
        ],
        'publicDirectory' => 'resources/dist',
    ];
}
