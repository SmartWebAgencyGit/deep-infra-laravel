<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SmartWebAgency\LaravelDeepInfra\Facades\DeepInfra;

class AIController extends Controller
{
    /**
     * Generate AI response
     */
    public function generateResponse(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        try {
            $response = DeepInfra::chat(
                config('deepinfra.default_model'),
                [
                    ['role' => 'system', 'content' => 'You are a helpful assistant.'],
                    ['role' => 'user', 'content' => $request->input('message')],
                ],
                config('deepinfra.defaults')
            );

            return response()->json([
                'success' => true,
                'message' => $response['choices'][0]['message']['content'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate response',
            ], 500);
        }
    }

    /**
     * Stream AI response
     */
    public function streamResponse(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        return response()->stream(function () use ($request) {
            DeepInfra::streamChat(
                config('deepinfra.default_model'),
                [
                    ['role' => 'user', 'content' => $request->input('message')],
                ],
                function ($chunk) {
                    if (isset($chunk['choices'][0]['delta']['content'])) {
                        echo "data: " . json_encode([
                            'content' => $chunk['choices'][0]['delta']['content']
                        ]) . "\n\n";
                        ob_flush();
                        flush();
                    }
                }
            );
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    /**
     * Semantic search using embeddings
     */
    public function semanticSearch(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:500',
        ]);

        // Your documents (in production, these would come from a database)
        $documents = [
            'Laravel is a PHP web framework',
            'DeepInfra provides AI model inference',
            'Smart Web Agency builds custom web applications',
        ];

        try {
            // Generate embeddings
            $queryEmbedding = DeepInfra::embeddings(
                config('deepinfra.default_embedding_model'),
                $request->input('query')
            );

            $docEmbeddings = DeepInfra::embeddings(
                config('deepinfra.default_embedding_model'),
                $documents
            );

            // Calculate similarity and return results
            // (Simplified - in production use a proper vector database)
            return response()->json([
                'success' => true,
                'results' => $documents,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Search failed',
            ], 500);
        }
    }
}
