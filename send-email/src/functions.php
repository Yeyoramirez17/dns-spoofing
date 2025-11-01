<?php

if (!function_exists('get_path')) {
    /**
     * Get the full path to a file or directory within the project.
     *
     * This function constructs a full file path by prepending the project's base directory
     * to the provided relative path. If no path is provided, it returns the base directory.
     *
     * @param string|null $path A relative path to a file or directory from the project root.
     *                          Defaults to null, in which case the base path is returned.
     * @return string The absolute path to the specified file or directory.
     */

    function get_path(?string $path = null): string
    {
        $basePath = dirname(__DIR__);

        if ($path) {
            return $basePath . DIRECTORY_SEPARATOR . $path;
        }
        return $basePath;
    }
}
