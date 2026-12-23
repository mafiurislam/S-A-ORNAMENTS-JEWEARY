<?php

namespace App\Support;

use Composer\Script\Event;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\PackageManifest;

class ComposerScripts
{
    /**
     * Rebuild Laravel's package manifest in-process so Composer never needs proc_open.
     */
    public static function discoverPackages(Event $event): void
    {
        $vendorDir = $event->getComposer()->getConfig()->get('vendor-dir');
        require_once $vendorDir.'/autoload.php';

        $basePath = dirname($vendorDir);
        $manifestPath = $basePath.'/bootstrap/cache/packages.php';

        $manifest = new PackageManifest(new Filesystem, $basePath, $manifestPath);
        $manifest->build();

        $event->getIO()->write('<info>Discovered Laravel packages in-process.</info>');
    }
}
