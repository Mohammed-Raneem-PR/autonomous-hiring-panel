<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnalysisController extends Controller
{
    public function analyze(Request $request)
    {
        // Get Inputs (convert to lowercase for easier matching)
        $transcript = strtolower($request->input('transcript', ''));
        $jobDescription = strtolower($request->input('job_description', ''));

        $score = 0;
        $debate = [];

        /*
        |--------------------------------------------------------------------------
        | Resume Agent 🧠
        |--------------------------------------------------------------------------
        */
        $resumeMessage = "No resume uploaded.";

        if ($request->hasFile('resume')) {
            $resumeName = $request->file('resume')->getClientOriginalName();
            $resumeMessage = "Resume uploaded successfully: " . $resumeName;
            $score += 15; // Resume submission weight
        }

        $debate['Resume Agent 🧠'] = $resumeMessage;

        /*
        |--------------------------------------------------------------------------
        | Transcript Agent 🎤 (React Check)
        |--------------------------------------------------------------------------
        */
        if (
            (str_contains($transcript, 'useeffect') || str_contains($transcript, 'lifecycle')) &&
            !str_contains($transcript, 'not') &&
            !str_contains($transcript, 'never') &&
            !str_contains($transcript, "don't")
        ) {
            $score += 25;
            $debate['Transcript Agent 🎤'] = "Strong React conceptual clarity detected.";
        } else {
            $debate['Transcript Agent 🎤'] = "Weak or unclear React fundamentals detected.";
        }

        /*
        |--------------------------------------------------------------------------
        | JD Agent 📌 (Docker Check)
        |--------------------------------------------------------------------------
        */
        if (
            str_contains($transcript, 'docker') &&
            !str_contains($transcript, 'not') &&
            !str_contains($transcript, 'never')
        ) {
            $score += 25;
            $debate['JD Agent 📌'] = "Docker requirement satisfied.";
        } else {
            $debate['JD Agent 📌'] = "Docker skill missing (mandatory requirement).";
        }

        /*
        |--------------------------------------------------------------------------
        | Database Knowledge Check
        |--------------------------------------------------------------------------
        */
        if (
            (str_contains($transcript, 'normalization') || str_contains($transcript, 'normal form')) &&
            !str_contains($transcript, 'not') &&
            !str_contains($transcript, 'never')
        ) {
            $score += 20;
        }

        /*
        |--------------------------------------------------------------------------
        | Explanation Depth Check
        |--------------------------------------------------------------------------
        */
        if (strlen($transcript) > 250) {
            $score += 15;
        }

        /*
        |--------------------------------------------------------------------------
        | Final Decision Agent ⚖️
        |--------------------------------------------------------------------------
        */
        $confidence = min($score, 100); // Cap at 100%

        $decision = $confidence >= 60 ? "HIRE" : "NO-HIRE";

        $debate['Decision Agent ⚖️'] = $decision === "HIRE"
            ? "Candidate satisfies majority of required skills."
            : "Skill gap detected based on evaluation.";

        return view('welcome', compact('decision', 'confidence', 'debate'));
    }
}