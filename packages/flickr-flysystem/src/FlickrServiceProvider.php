<?php

namespace Kacsa\FlickrFlysystem;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;
use JeroenG\Flickr\Flickr;
use JeroenG\Flickr\Api;
use League\Flysystem\Filesystem;

class FlickrServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Storage::extend('flickr', function($app, $config) {
            $api = new Api(env('FLICKR_KEY'));
            $client = new Flickr($api);

            $adapter = new FlickrAdapter($client);
            $filesystem = new Filesystem($adapter);

            return new FilesystemAdapter(
                $filesystem,
                $adapter,
                $config
            );
        });
    }
}