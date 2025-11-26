<?php

namespace Kacsa\FlickrFlysystem;

use League\Flysystem\FileAttributes;
use League\Flysystem\FilesystemAdapter;
use League\Flysystem\Config;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToWriteFile;
use League\Flysystem\UnableToDeleteFile;
use League\Flysystem\UnableToRetrieveMetadata;
use JeroenG\Flickr\Flickr;

class FlickrAdapter implements FilesystemAdapter
{
    protected Flickr $client;

    public function __construct(Flickr $client)
    {
        $this->client = $client;
    }
	
	public function getClient(): Client
    {
        return $this->client;
    }

    public function write(string $path, string $contents, Config $config): void
    {
        return;
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        return;
    }

    public function read(string $path): string
    {
        // https://www.flickr.com/services/api/misc.urls.html

        try {
            $info = $this->client->request('flickr.photos.getInfo', [
                'api_key' => env('FLICKR_KEY'),
                'photo_id' => $path,
            ]);

            return "https://live.staticflickr.com/" . $info["server"] . "/" . $info["id"] . "_" . $info["secret"] . ".jpg";
        } catch (\Exception $e) {
            throw UnableToReadFile::fromLocation($path, $e->getMessage());
        }
    }

    public function readStream(string $path)
    {
        return;
    }

    public function delete(string $path): void
    {
        return;
    }

    public function fileExists(string $path): bool
    {
        return false;
    }

    public function directoryExists(string $path): bool
    {
        return false;
    }

    public function visibility(string $path): FileAttributes
    {
        throw UnableToRetrieveMetadata::visibility($path);
    }

    public function setVisibility(string $path, string $visibility): void
    {
        // Flickr nem kezeli a visible / private módosítást itt
    }

    public function deleteDirectory(string $path): void
    {
        // Flickr nem támogat könyvtárakat
    }

    public function createDirectory(string $path, Config $config): void
    {
        // Flickr nem támogat könyvtárakat
    }

    public function mimeType(string $path): FileAttributes
    {
        throw UnableToRetrieveMetadata::mimeType($path);
    }

    public function lastModified(string $path): FileAttributes
    {
        throw UnableToRetrieveMetadata::lastModified($path);
    }

    public function fileSize(string $path): FileAttributes
    {
        throw UnableToRetrieveMetadata::fileSize($path);
    }

    public function listContents(string $path, bool $deep): iterable
    {
        throw UnableToMoveFile::listContents($path);
    }

    public function move(string $source, string $destination, Config $config): void
    {
        //
    }

    public function copy(string $source, string $destination, Config $config): void
    {
        //
    }
}
