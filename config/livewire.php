<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Class Namespace
    |--------------------------------------------------------------------------
    |
    | This value sets the root namespace for Livewire component classes in
    | your application. This value affects component auto-discovery and
    | any Livewire file helper commands, like `artisan make:livewire`.
    |
    */

    'class_namespace' => 'App\\Http\\Components',

    /*
    |--------------------------------------------------------------------------
    | View Path
    |--------------------------------------------------------------------------
    |
    | This value sets the path for Livewire component views. This affects
    | file manipulation helper commands like `artisan make:livewire`.
    |
    */

    'view_path' => resource_path('views/components'),

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    | The default layout view that will be used when rendering a component via
    | Route::get('/some-endpoint', SomeComponent::class);. In this case the
    | the view returned by SomeComponent will be wrapped in "layouts.app"
    |
    */

    'layout' => 'layouts.app',

    /*
      |---------------------------------------------------------------------------
      | Lazy Loading Placeholder
      |---------------------------------------------------------------------------
      | Livewire allows you to lazy load components that would otherwise slow down
      | the initial page load. Every component can have a custom placeholder or
      | you can define the default placeholder view for all components below.
      |
      */

    'lazy_placeholder' => null,

    /*
    |--------------------------------------------------------------------------
    | Legacy Model Binding
    |--------------------------------------------------------------------------
    |
    | If you want to keep using Eloquent model binding directly in wire:model
    | (e.g., wire:model="post.title"), set this to true. Otherwise, you'll
    | need to use individual properties or Form Objects.
    |
    */

    'legacy_model_binding' => true,

    /*
    |--------------------------------------------------------------------------
    | Inject Assets
    |--------------------------------------------------------------------------
    |
    | Livewire v3 can automatically inject its JavaScript and styles into
    | your pages. Set to false if you want to manually include them.
    |
    */

    'inject_assets' => true,

    /*
    |--------------------------------------------------------------------------
    | Inject Morph Markers
    |--------------------------------------------------------------------------
    |
    | Livewire uses "morph markers" (HTML comments) to track DOM changes.
    | These are automatically injected by default.
    |
    */

    'inject_morph_markers' => true,

    /*
    |--------------------------------------------------------------------------
    | Navigate (SPA Mode)
    |--------------------------------------------------------------------------
    |
    | When enabled, Livewire will intercept link clicks and load pages
    | without full page refreshes, providing an SPA-like experience.
    |
    */

    'navigate' => false,

    /*
    |--------------------------------------------------------------------------
    | Pagination Theme
    |--------------------------------------------------------------------------
    |
    | The default pagination theme to use when rendering pagination links.
    | Options: 'tailwind', 'bootstrap', 'simple-tailwind', 'simple-bootstrap'
    |
    */

    'pagination_theme' => 'bootstrap',

    /*
    |--------------------------------------------------------------------------
    | Livewire Temporary File Uploads Endpoint Configuration
    |--------------------------------------------------------------------------
    |
    | Livewire handles file uploads by storing uploads in a temporary directory
    | before the file is validated and stored permanently. All file uploads
    | are directed to a global endpoint for temporary storage. The config
    | items below are used for customizing the way the endpoint works.
    |
    */

    'temporary_file_upload' => [
        'disk' => env('LIVEWIRE_TEMP_FILE_DISK', 'local'),
        'rules' => ['file', 'mimes:jpeg,png,jpg,gif,pdf,docs', 'max:12288'],
        'directory' => 'livewire-tmp',
        'middleware' => null,
        'preview_mimes' => [],
        'max_upload_time' => 5,
        'cleanup' => true,
    ],

];
