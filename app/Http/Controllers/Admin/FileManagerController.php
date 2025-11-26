<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FileManager;
use Illuminate\Http\Request;
use App\Models\CourseResource;
use App\Http\Controllers\Controller;
use App\Services\FileManagerService;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;
use Pion\Laravel\ChunkUpload\Receiver\FileReceiver;
use Pion\Laravel\ChunkUpload\Handler\HandlerFactory;
use Pion\Laravel\ChunkUpload\Exceptions\UploadMissingFileException;

class FileManagerController extends Controller
{

    public function __construct(private FileManagerService $fileService)
    {
    }

    public function index($directory = 'Lg==')
    {
        $filesAndFolders = $this->fileService->getPaginatedFilesAndFolders(rootFolder: base64_decode($directory));
        $parentFolder = base64_encode($this->fileService->getParant(base64_decode($directory)));
        $currentFolder = $this->fileService->getPwd(base64_decode($directory));
        // return $filesAndFolders;
        return view("admin.pages.media_library.file_list", ['media_files' => $filesAndFolders, 'parent' => $parentFolder, 'current' => $currentFolder]);
    }

    public function download($filePath)
    {
        $filePath = base64_decode($filePath);
        if (Storage::exists($filePath)) {
            return Storage::download($filePath);
        }
        Toastr::error("File not found!");
        return back();
    }
    /**
     * Handles the file upload
     *
     * @param Request $request
     *
     * @return JsonResponse
     *
     * @throws UploadMissingFileException
     * @throws UploadFailedException
     */
    public function store(Request $request, CourseResource $courseResource = null)
    {
        // create the file receiver
        $receiver = new FileReceiver("file", $request, HandlerFactory::classFromRequest($request));

        // check if the upload is success, throw exception or return response you need
        if ($receiver->isUploaded() === false) {
            throw new UploadMissingFileException();
        }

        // receive the file
        $save = $receiver->receive();

        // check if the upload has finished (in chunk mode it will send smaller files)
        if ($save->isFinished()) {
            // save the file and return any response you need, current example uses `move` function. If you are
            // not using move, you need to manually delete the file by unlink($save->getFile()->getPathname())
            $data = FileManager::saveFile($save->getFile(), 'resources');
            // return $data;
            if (!$courseResource) {
                if ($request->resourse_type == 'course_intro') {
                    $courseResource = CourseResource::firstOrNew(["course_id" => $request->course_id, "resourse_type" => 'course_intro']);
                } else {
                    $courseResource = new CourseResource();
                }
            } else {
                if ($courseResource->path) {
                    if (Storage::disk('public')->exists($courseResource->path)) {
                        Storage::disk('public')->delete($courseResource->path);
                    }
                }
            }
            $courseResource->video_link_path = null;
            $courseResource->video_source_type = 'upload';
            $courseResource->assignment_id  = $request->assignment_id;
            $courseResource->lesson_id  = $request->lesson_id;
            $courseResource->quiz_id  = $request->quiz_id;
            $courseResource->course_id = $request->course_id;
            $courseResource->resourse_type = $request->resourse_type;
            $courseResource->file_name = $data['name'];
            $courseResource->path = $data['path'] . '/' . $data['name'];
            $courseResource->mime_type = $request->resumableType;
            $courseResource->save();
            $data['path'] = asset("storage/app/public/{$data['path']}");
            return response()->json($data);
        }

        // we are in chunk mode, lets send the current progress
        $handler = $save->handler();

        return response()->json([
            "done" => $handler->getPercentageDone(),
            'status' => true
        ]);
    }

    public function store_link(Request $request, CourseResource $courseResource = null)
    {
        $request->validate([
            'course_id' => 'required',
            'video_source_type' => 'required',
            'video_link_path' => 'required',
        ]);

        if (!$courseResource) {
            if ($request->resourse_type == 'course_intro') {
                $courseResource = CourseResource::firstOrNew(["course_id" => $request->course_id, "resourse_type" => 'course_intro']);
            } else {
                $courseResource = new CourseResource();
            }
        } else {
            if ($courseResource->path) {
                if (Storage::disk('public')->exists($courseResource->path)) {
                    Storage::disk('public')->delete($courseResource->path);
                }
            }
        }
        
        $courseResource->course_id = $request->course_id;
        $courseResource->resourse_type = 'course_intro';
        $courseResource->video_source_type = $request->video_source_type;
        $courseResource->file_name = null;
        $courseResource->path = null;
        $courseResource->mime_type = null;
        if ($request->video_source_type == 'youtube'){
            $newUrl = $this->convertYoutubeUrl($request->video_link_path);
            $courseResource->video_link_path = $newUrl;
        } elseif ($request->video_source_type == 'vimeo') {
            $newUrl = $this->convertVimeoUrl($request->video_link_path);
            $courseResource->video_link_path = $newUrl;
        }
        $courseResource->save();

        
        return response()->json([
            "video_link_path" => $newUrl
        ]);
    }

    private function convertYoutubeUrl($url) {
        // Check if the URL contains "youtube.com"
        if (strpos($url, 'youtube.com') !== false) {
            // Extract video ID from the URL
            $query = parse_url($url, PHP_URL_QUERY);
            parse_str($query, $params);
            $videoId = $params['v'] ?? '';
    
            // Construct the new URL
            if (!empty($videoId)) {
                return "https://www.youtube.com/embed/$videoId";
            }
        } 
        // Check if the URL contains "youtu.be"
        elseif (strpos($url, 'youtu.be') !== false) {
            // Extract video ID from the URL
            $path = parse_url($url, PHP_URL_PATH);
            $videoId = trim($path, '/');
    
            // Construct the new URL
            if (!empty($videoId)) {
                return "https://www.youtube.com/embed/$videoId";
            }
        }
    
        // Return original URL if it doesn't match the expected formats
        return $url;
    }

    private function convertVimeoUrl($url) {
        // Check if the URL already contains the correct format
        if (strpos($url, 'player.vimeo.com/video/') !== false) {
            return $url;
        }
    
        // Check if the URL contains "vimeo.com"
        if (strpos($url, 'vimeo.com') !== false) {
            // Extract video ID from the URL
            $path = parse_url($url, PHP_URL_PATH);
            $videoId = trim($path, '/');
    
            // Construct the new URL
            if (!empty($videoId)) {
                return "https://player.vimeo.com/video/$videoId";
            }
        }
    
        // Return original URL if it doesn't match the expected format
        return $url;
    }


}
