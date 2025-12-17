<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;
use SqlFormatter\SqlFormatter;


class ChatController extends Controller
{
   

    public function index()
    {
        

        return view('dbquery');
    }

    

public function send(Request $request)
{
    $userMessage = $request->message;

    $systemPrompt = "You are a database assistant. Here is the schema:
    
    Table: cfoteamswings_images 	
- id
- name
- url
- cfoteams_wings_id (foreign key to pc1_submissions_cfoteams.id)
- created_at
- updated_at

Table: departments 	
- id
- name
- created_at
- updated_at

Table: districts 	
- id
- name
- division_id (foreign key to divisions.id)
- created_at
- updated_at

Table: divisions 	
- id
- name
- short_name
- created_at
- updated_at

Table: infrawings_images 	
- id
- name
- url
- infra_wings_id (foreign key to pc1_submissions_infrawings.id)
- created_at
- updated_at

Table: pc1_designwings_images 	
- id
- name
- url
- design_wings_id (foreign key to pc1_submissions_designwings.id)
- created_at
- updated_at

Table: pc1_designwings_physical_progress 	
- id
- target_date
- committed_progress
- design_wings_id  (foreign key to pc1_submissions_designwings.id)
- village_id (foreign key to villages.id)
- created_at
- updated_at

Table: pc1_submissions 	
- id
- division_id (foreign key to divisions.id)
- district_id (foreign key to districts.id)
- tehsil_id (foreign key to tehsils.id)
- village_id (foreign key to villages.id)
- pack_no
- approved_cost
- remarks
- status
- created_by
- created_at
- updated_at

Table: pc1_submissions_cfoteams 	
- id
- pc1_submissions_id (foreign key to pc1_submissions.id)
- pc1_submissions_infrawings_id (foreign key to pc1_submissions_infrawings.id)
- pc1_submissions_procurementwings_id (foreign key to pc1_submissions_procurementwings.id)
- pc1_submissions_designteams_id (foreign key to pc1_submissions_designwings.id)
- oc1_cost
- fund_utilization
- created_by
- remarks
- created_at
- updated_at

Table: pc1_submissions_designwings 	
- id
- pc1_submissions_id (foreign key to pc1_submissions.id)
- pc1_submissions_infrawings_id (foreign key to pc1_submissions_infrawings.id)
- pc1_submissions_final_progress_id (foreign key to pc1_submissions_cfoteams.id)
- pc1_submissions_procurementwings_id (foreign key to pc1_submissions_procurementwings.id)
- physical_progress
- start_date
- completion_date
- created_by
- remarks
- report
- timeline
- created_at
- updated_at

Table: pc1_submissions_images 	
- id
- name
- url
- pc1_submissions_id (foreign key to pc1_submissions.id)
- created_by
- created_at
- updated_at

Table: pc1_submissions_infrawings 	
- id
- pc1_submissions_id (foreign key to pc1_submissions.id)
- is_approved_by_ddsc
- approval_date
- pc1_cost
- fund_utilized
- created_by
- remarks
- created_at
- updated_at

Table: pc1_submissions_procurementwings 	
- id
- pc1_submissions_id (foreign key to pc1_submissions.id)
- pc1_submissions_infrawings_id (foreign key to pc1_submissions_infrawings.id)
- pc1_final_progress_id (foreign key to pc1_submissions_cfoteams.id)
- firm_name
- is_work_order_issued
- date_of_work_order
- expected_completion_date
- is_advertised
- date_of_advertised
- remarks
- created_by
- created_at
- updated_at

Table: pc1_submissions_villages_costs 	
- id
- pc1_submissions_id (foreign key to pc1_submissions.id)
- village_id (foreign key to villages.id)
- pc1_submissions_infrawings_id (foreign key to pc1_submissions_infrawings.id)
- approved_cost
- fund_utilization_cost
- tehsil_id (foreign key to tehsils.id)
- created_by
- created_at
- updated_at

Table: procurementwings_image 	
- id
- name
- url
- procurement_wings_id (foreign key to pc1_submissions_procurementwings.id)
- created_at
- updated_at

Table: roles 	
- id
- name
- created_at
- updated_at

Table: tehsils 	
- id
- name
- district_id (foreign key to districts.id)
- created_at
- updated_at

Table: users 	
- id
- name
- email
- email_verified_at
- password
- remember_token
- role_id (foreign key to roles.id)
- district_id (foreign key to districts.id)
- status
- created_at
- updated_at

Table: user_divisions 	
- id
- user_id (foreign key to users.id)
- role_id (foreign key to roles.id)
- division_id (foreign key to divisions.id)
- created_at
- updated_at

Table: villages 	
- id
- name
- tehsil_id (foreign key to tehsils.id)
- created_at
- updated_at

Instructions:
- Only generate SELECT queries. Do not use INSERT, UPDATE, DELETE, or DROP.
- Use proper JOINs to respect foreign key relationships.
- Always add spaces around keywords like AS, ON, AND, OR, THAN, GROUP, BY.
- Include spaces around operators (=, >, <, >=, <=).
- Return valid SQL only, no explanations or commentary.
- Generate queries according to the user request below.

Formatting rules:
- Always put one space after SQL keywords: SELECT, FROM, JOIN, ON, AS, AND, OR, THEN, GROUP, BY, WHERE, HAVING.
- Always put spaces around operators: =, >, <, >=, <=, !=.
- Always put spaces after commas.
- Do not combine table names and aliases without space.
- Return only SQL, do not include explanations or commentary.
";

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

        // Add space after AS (unless already present)
        $text = preg_replace('/\bAS(\S)/i', 'AS $1', $text);

        $text = preg_replace('/\bON(\S)/i', 'AS $1', $text);

        // Add space after THEN (unless already present)
        $text = preg_replace('/\bTHEN(\S)/i', 'THEN $1', $text);

        // Add space after table aliases in JOIN / FROM (e.g., ONps -> ON ps)
        $text = preg_replace('/(FROM|JOIN|ON)(\S)/i', '$1 $2', $text);

        // Ensure spaces around operators
        $text = preg_replace('/([=><!]+)(\S)/', '$1 $2', $text);
        $text = preg_replace('/(\S)([=><!]+)/', '$1 $2', $text);

        // Ensure spaces after commas
        $text = preg_replace('/,(\S)/', ', $1', $text);

        // Stream response to browser
        foreach (str_split($text, 6) as $chunk) {
            echo $chunk;
            flush();
            usleep(30000);
        }

        // Format SQL
        // $formatted_sql = SqlFormatter::format($text);

        // // Optionally, return plain text (no HTML)
        // $formatted_sql = strip_tags($formatted_sql);

        // echo $formatted_sql;
        // flush();
        // usleep(30000);

    }, 200, [
        'Content-Type' => 'text/plain',
        'Cache-Control' => 'no-cache',
        'X-Accel-Buffering' => 'no',
    ]);
}




}
