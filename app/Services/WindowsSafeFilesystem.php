<?php

namespace App\Services;

use Illuminate\Filesystem\Filesystem;

class WindowsSafeFilesystem extends Filesystem
{
    /**
     * Replace the contents of a file cleanly on Windows without code 5 permission lock errors.
     *
     * @param  string  $path
     * @param  string  $content
     * @param  int|null  $mode
     * @return void
     */
    public function replace($path, $content, $mode = null)
    {
        clearstatcache(true, $path);

        $path = realpath($path) ?: $path;

        $tempPath = tempnam(dirname($path), basename($path));

        if (! is_null($mode)) {
            @chmod($tempPath, $mode);
        } else {
            @chmod($tempPath, 0777 - umask());
        }

        file_put_contents($tempPath, $content);

        if (str_starts_with(PHP_OS, 'WIN')) {
            // Safe replace for Windows Herd/Nginx/IIS: try rename, fallback to copy + unlink or file_put_contents
            if (! @rename($tempPath, $path)) {
                if (@copy($tempPath, $path)) {
                    @unlink($tempPath);
                } else {
                    file_put_contents($path, $content, LOCK_EX);
                    @unlink($tempPath);
                }
            }
        } else {
            rename($tempPath, $path);
        }
    }
}
