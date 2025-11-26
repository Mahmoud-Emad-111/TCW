<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

class FileManagerService
{
    /**
     * Get paginated files and folders of the storage root folder.
     *
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getPaginatedFilesAndFolders($perPage = 18, $rootFolder = '.')
    {
        $files = $this->formatFileAndFolders(Storage::disk(config('filesystems.default'))->files($rootFolder), 'file');
        $directories = $this->formatFileAndFolders(Storage::disk(config('filesystems.default'))->directories($rootFolder), 'folder');

        return $allItems = collect(array_merge($directories, $files));

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $allItems->slice(($currentPage - 1) * $perPage, $perPage)->all();

        $paginatedItems = new LengthAwarePaginator($currentItems, count($allItems), $perPage);
        $paginatedItems->setPath(request()->url());

        return $paginatedItems;
    }

    private function formatFileAndFolders($files, $type)
    {
        $data = [];
        foreach ($files as $file) {
            $name = $this->getFileName($file);
            $ext = $this->getFileExt($name);
            $path = '';
            $path = $file;
            if (str_starts_with($name, '.')) continue;
            $data[] = [
                'name' => $name,
                'ext' => $type == 'file' ? $ext : null,
                'path' =>  $path,
                'type' => $type,
            ];
        }
        return $data;
    }

    private function getFileName($path)
    {
        $temp = explode('/', $path);
        return end($temp);
    }

    private function getFileExt($name)
    {
        $temp = explode('.', $name);
        return end($temp);
    }

    public function getParant($directory = '.')
    {
        return dirname($directory);
    }

    public function getPwd($directory = '.')
    {
        return $directory == '.' ? 'Storage' : $this->getFileName($directory);
    }
}
