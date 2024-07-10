<?php

namespace App\Http\Controllers;

use App\Models\Dose;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LogController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $logFile = new LogFile();
        $logFile->buildEntries();
        $logs = $logFile->logEntries;

        return Inertia::render('Log/Index', [
            'logs' => $logs
        ]);
    }

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        if(isset($request->logs))
        {
            $logFile = new LogFile();
            $logFile->buildEntries();
            $logFile->deleteEntries($request->logs);
            $logFile->deleteLines(intval($request->line_start), intval($request->line_end));
            $logFile->save();
        }
        else{
            LogFile::clearLogFile();
        }

        return to_route('log.index');
    }
}

class LogFile{

    public $logLines = [];
    public $logEntries = [];

    public const LOG_FILEPATH = '/logs/laravel.log';

    public function __construct()
    {
        $this->logLines = file(storage_path() . $this::LOG_FILEPATH);
    }

    public static function clearLogFile()
    {
        file_put_contents(storage_path() . self::LOG_FILEPATH, "");
    }

    public function buildEntries()
    {
        $currentLine = 0;
        $currentLog = null;
        // Loop through an array, show HTML source as HTML source; and line numbers too.
        foreach ($this->logLines as $line_num => $line) {
            $currentLine = intval($line_num);
            preg_match('/(\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\])/', $line, $matches);
            if(count($matches))
            {
                if($currentLog)
                {
                    $currentLog->lineEnd = $currentLine;
                    $this->logEntries[] = $currentLog;
                }
                $currentLog = new LogEntry($line, $currentLine);
            }
            else
            {
                $currentLog?->addToStackTrace($line);
            }
        }

        if($currentLog)
        {
            $currentLog->lineEnd = $currentLine + 1;
            $this->logEntries[] = $currentLog;
        }
    }

    public function deleteEntries($indexArray)
    {
        for($i = count($indexArray); $i > 0; $i--)
        {
            $index = intval($indexArray[$i - 1]);
            $this->deleteLines($this->logEntries[$index]->lineStart, $this->logEntries[$index]->lineEnd);
        }
        $this->save();
    }

    public function deleteLines($lineStart, $lineEnd)
    {
        $length = $lineEnd - $lineStart;
        array_splice($this->logLines, $lineStart, $length);
        
    }

    public function save()
    {
        file_put_contents(storage_path().'/logs/laravel.log', implode("", $this->logLines));
    }

}

class LogEntry
{
    public $timestamp;
    public $type;
    public $message;
    public $stackTrace = [];
    public $lineStart;
    public $lineEnd;
    
    public function __construct($startLine, $lineStart)
    {
        $this->lineStart = $lineStart;
        $this->destructStartLine($startLine);
    }

    protected function destructStartLine($line)
    {
        $this->timestamp = Carbon::parse(substr($line, 1, 19));
        $line =  substr($line, 22);
        preg_match('/\.[A-Z]+:/', $line, $matches);
        $this->type = trim($matches[0], '.:');
        $this->message = preg_replace('/^[a-zA-Z]+\.[A-Z]+:\s/', '', $line);
    }

    public function addToStackTrace($line)
    {
        $this->stackTrace[] = $line;
    }
}