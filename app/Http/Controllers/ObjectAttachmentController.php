<?php

namespace App\Http\Controllers;

use App\Models\ObjectAttachment;
use App\Models\GoogleApi;
use App\Helpers\CacheHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ObjectAttachmentController extends Controller
{
    public function __construct()
    {
        // Permission key: 'attachments'
        $this->authorizeResource(ObjectAttachment::class, 'attachment');
    }

    public function index(Request $request)
    {      
        $attachments = ObjectAttachment::where('object_type', $request->object_type)
            ->where('object_id', $request->object_id)
            ->with('user:id,first_name,last_name')
            ->orderBy('updated_at', 'desc')
            ->paginate(50);

        return response()->json(['success' => true, 'attachments' => $attachments]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'object_type' => 'required|string',
            'object_id'   => 'required|int',
            'user_id'     => 'required|int',
            'name'        => 'required|string|max:255', 
            'file'        => 'required|file|max:10240', 
        ]);

        $google_api = CacheHelper::CacheObj('googleApi');
        if (!$google_api || !$google_api->is_valid()) {
            return back()->with('error','Google Drive Unavailable');
        }

        // 1. Resolve Hierarchy (Year / Month)
        $now = Carbon::now();
        $rootId = config('app.gogl_root_folder_id'); 
        
        $yearFolderId  = $this->getOrCreateFolder($google_api, $now->format('Y'), $rootId);
        $monthFolderId = $this->getOrCreateFolder($google_api, $now->format('F'), $yearFolderId);

        // 2. Prepare Unique Filename
        $file = $request->file('file');
        $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) 
                    . '_' . $now->format('Ymd_His') 
                    . '.' . $file->getClientOriginalExtension();

        // 3. Multipart Upload to Google Drive
        $uploadResponse = $this->driveUpload($google_api, $monthFolderId, $file, $fileName);
        
        if (!$uploadResponse->successful()) {
            return back()->with('error','Drive Upload Failed');
        }

        $driveFile = $uploadResponse->json();
        
        // 4. Set "Anyone with link" visibility
        $this->setDrivePublic($google_api, $driveFile['id']);

        // 5. Persist to Database with the new column name
        $attachment = ObjectAttachment::create([
            'object_type'    => $request->object_type,
            'object_id'      => $request->object_id,
            'user_id'        => $request->user_id,
            'name'           => $request->name,
            'google_file_id' => $driveFile['id'], 
        ]);

        return back()->with('success','Attachment Uploaded Successfully!');
    }

    /**
     * Delete the file from Google Drive first, then the local DB record.
     */
    public function destroy(ObjectAttachment $attachment)
    {
        $google_api = CacheHelper::CacheObj('googleApi');
        
        // Google Drive DELETE endpoint requires the File ID
        $response = Http::withToken($google_api->token)
            ->delete($google_api->api_urls[GoogleApi::DRIVE] . '/' . $attachment->google_file_id);

        // We proceed with DB deletion if Google confirms it's gone or never existed (404)
        if ($response->successful() || $response->status() == 404) 
        {
            $attachment->delete();
            return response()->json(['success' => true, 'message' => 'Attachment deleted']);
        }

        return response()->json(['error' => 'Could not delete file from Google Drive'], 500);
    }

    /* --- Private Drive Helpers --- */

    private function getOrCreateFolder(GoogleApi $api, $name, $parentId)
    {
        $query = "name='$name' and '$parentId' in parents and mimeType='application/vnd.google-apps.folder' and trashed=false";
        
        // Use generic GET method from GoogleApi
        $result = $api->GET(GoogleApi::DRIVE, "?q=" . urlencode($query));

        if($result === GoogleApi::reAuth)
            return to_route('google_api.auth');

        if (!empty($result['files'])) {
            return $result['files'][0]['id'];
        }

        // Create the folder via POST
        $response = Http::withToken($api->token)->post($api->api_urls[GoogleApi::DRIVE], [
            'name'     => $name,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents'  => [$parentId]
        ]);

        return $response->json()['id'];
    }

    private function driveUpload(GoogleApi $api, $parentId, $file, $newName)
    {
        // 1. Get your base: 'https://www.googleapis.com/drive/v3/files'
        $baseUrl = $api->api_urls[GoogleApi::DRIVE];

        // 2. Pivot to the upload domain
        // Replace 'drive/v3/files' with 'upload/drive/v3/files'
        $uploadUrl = str_replace('/drive/v3/files', '/upload/drive/v3/files', $baseUrl);

        return Http::withToken($api->token)
            ->asMultipart()
            ->attach(
                'metadata', 
                json_encode([
                    'name' => $newName,
                    'parents' => [$parentId]
                ]), 
                'metadata.json', 
                ['Content-Type' => 'application/json']
            )
            ->attach(
                'file', 
                fopen($file->getRealPath(), 'r'), 
                $newName
            )
            ->post($uploadUrl . '?uploadType=multipart');
    }

    private function setDrivePublic(GoogleApi $api, $fileId)
    {
        // Since $api->api_urls[GoogleApi::DRIVE] is already '.../v3/files'
        $url = $api->api_urls[GoogleApi::DRIVE] . '/' . $fileId . '/permissions';

        return Http::withToken($api->token)->post($url, [
            'role' => 'reader',
            'type' => 'anyone'
        ]);
    }
}