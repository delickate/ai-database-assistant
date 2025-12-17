<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;



class ChatController extends Controller
{
    // single place to configure LLM model used for all calls
    //protected string $llmModel = 'llama3:8b';
    protected string $llmModel = 'phi3';
    // Maximum rows to return if LLM doesn't specify LIMIT
    protected int $maxRows = 500;

    public function index()
    {
        

        return view('dbquery');
    }

    

public function send(Request $request)
{
    $userMessage = $request->message;

    // 1️⃣ Fetch tables from DB
    $tables = DB::select("
        SELECT table_name
        FROM information_schema.tables
        WHERE table_schema = DATABASE()
    ");

    $tableNames = array_map(fn($t) => $t->table_name, $tables);

    $systemPrompt = "You are a helpful database assistant.\n\n"
        . "The connected database has the following tables:\n"
        . implode("\n", array_map(fn($t) => "- $t", $tableNames));

    return new StreamedResponse(function () use ($userMessage, $systemPrompt) {

        ini_set('output_buffering', 'off');
        ini_set('zlib.output_compression', 'off');

        while (ob_get_level() > 0) {
            ob_end_flush();
        }

        // 2️⃣ Call LM Studio
        $ch = curl_init('http://127.0.0.1:1234/v1/chat/completions');

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode([
                "model" => "openai/gpt-oss-20b",
                "messages" => [
                    [
                        "role" => "system",
                        "content" => $systemPrompt
                    ],
                    [
                        "role" => "user",
                        "content" => $userMessage
                    ]
                ],
                "temperature" => 0.3
            ]),
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        $text = $data['choices'][0]['message']['content']
            ?? 'No response from model.';

        // 3️⃣ Stream response to browser
        foreach (str_split($text, 6) as $chunk) {
            echo $chunk;
            flush();
            usleep(30000);
        }

    }, 200, [
        'Content-Type' => 'text/plain',
        'Cache-Control' => 'no-cache',
        'X-Accel-Buffering' => 'no',
    ]);
}




}
