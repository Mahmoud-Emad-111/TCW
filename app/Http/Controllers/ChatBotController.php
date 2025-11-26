<?php
 namespace App\Http\Controllers;
 use Illuminate\Http\Request;
 use OpenAI\Laravel\Facades\OpenAI;

 class ChatBotController extends Controller
 {
     public function index()
    {
        $history = session('chatbot_history', []);
        return view('pages.chatbot', ['history' => $history]);
    }

 public function ask(Request $request)
    {
        $request->validate(['prompt' => 'required|string|max:1000']);
        $userPrompt = $request->input('prompt');
        
        try {
            // Laravel's OpenAI package should automatically use the .env key.
            // No need for config() helper here if the package is configured correctly.

            $result = OpenAI::chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a helpful assistant for the TCW learning platform.'],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ]);

            $botResponse = $result->choices[0]->message->content;
            
            return response()->json(['success' => true, 'response' => $botResponse]);

        } catch (\Exception $e) {
            // Return the actual error message to the browser's console for debugging
            return response()->json([
                'success' => false, 
                'error' => 'API Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    
 }